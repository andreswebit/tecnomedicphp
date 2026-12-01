<?php
// Libreta unificada. La tabla se asegura para que funcione en instalaciones existentes.
function libreta_asegurar(): void {
    static $ok = false;
    if ($ok) return;
    db()->query("CREATE TABLE IF NOT EXISTS tm_libreta (
        id INT AUTO_INCREMENT PRIMARY KEY, clave VARCHAR(220) NOT NULL UNIQUE,
        nombre VARCHAR(150) NOT NULL DEFAULT '', apellido VARCHAR(150) NOT NULL DEFAULT '',
        dni VARCHAR(20) NOT NULL DEFAULT '', email VARCHAR(180) NOT NULL DEFAULT '',
        telefono VARCHAR(40) NOT NULL DEFAULT '', rol VARCHAR(40) NOT NULL DEFAULT 'Contacto',
        origenes VARCHAR(500) NOT NULL DEFAULT '', referencias TEXT NULL,
        eliminado TINYINT(1) NOT NULL DEFAULT 0,
        actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_libreta_dni (dni), INDEX idx_libreta_email (email), INDEX idx_libreta_telefono (telefono)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    db()->query("CREATE TABLE IF NOT EXISTS tm_libreta_exclusiones (
        id INT AUTO_INCREMENT PRIMARY KEY, origen VARCHAR(30) NOT NULL, origen_id BIGINT NOT NULL,
        creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY uq_libreta_exclusion (origen, origen_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $ok = true;
}
function libreta_clave(array $d): string {
    $dni = preg_replace('/\D/', '', (string)($d['dni'] ?? ''));
    if ($dni !== '') return 'dni:' . $dni;
    $email = strtolower(trim((string)($d['email'] ?? '')));
    if ($email !== '') return 'mail:' . $email;
    $tel = preg_replace('/\D+/', '', (string)($d['telefono'] ?? ''));
    return $tel !== '' ? 'tel:' . $tel : 'ref:' . ($d['origen'] ?? 'contacto') . ':' . ($d['origen_id'] ?? uniqid());
}
function libreta_excluido(string $origen, $origenId): bool {
    libreta_asegurar();
    $st = db()->prepare("SELECT 1 FROM tm_libreta_exclusiones WHERE origen=? AND origen_id=? LIMIT 1");
    $id = (int)$origenId;
    $st->bind_param('si', $origen, $id); $st->execute();
    return (bool)$st->get_result()->fetch_row();
}
function libreta_guardar(array $d): int {
    libreta_asegurar();
    if (!empty($d['origen_id']) && libreta_excluido((string)($d['origen'] ?? ''), $d['origen_id'])) return 0;
    $clave = libreta_clave($d);
    $nombre = trim((string)($d['nombre'] ?? '')); $apellido = trim((string)($d['apellido'] ?? ''));
    $dni = preg_replace('/\D/', '', (string)($d['dni'] ?? ''));
    $email = trim((string)($d['email'] ?? '')); $telefono = trim((string)($d['telefono'] ?? ''));
    $rol = trim((string)($d['rol'] ?? 'Contacto')) ?: 'Contacto';
    $origen = trim((string)($d['origen'] ?? ''));
    $ref = (string)($d['origen'] ?? '') . ':' . (string)($d['origen_id'] ?? '');
    $st = db()->prepare("INSERT INTO tm_libreta (clave,nombre,apellido,dni,email,telefono,rol,origenes,referencias,eliminado) VALUES (?,?,?,?,?,?,?,?,?,0)
        ON DUPLICATE KEY UPDATE nombre=IF(VALUES(nombre)<>'',VALUES(nombre),nombre), apellido=IF(VALUES(apellido)<>'',VALUES(apellido),apellido), dni=IF(VALUES(dni)<>'',VALUES(dni),dni), email=IF(VALUES(email)<>'',VALUES(email),email), telefono=IF(VALUES(telefono)<>'',VALUES(telefono),telefono), rol=IF(VALUES(rol)<>'Contacto',VALUES(rol),rol), origenes=TRIM(BOTH ' · ' FROM CONCAT_WS(' · ',origenes,VALUES(origenes))), referencias=TRIM(BOTH ' · ' FROM CONCAT_WS(' · ',referencias,VALUES(referencias))), eliminado=0");
    $st->bind_param('sssssssss', $clave, $nombre, $apellido, $dni, $email, $telefono, $rol, $origen, $ref); $st->execute();
    $q = db()->prepare("SELECT id FROM tm_libreta WHERE clave=?"); $q->bind_param('s', $clave); $q->execute(); return (int)($q->get_result()->fetch_assoc()['id'] ?? 0);
}
function libreta_reconstruir(): void {
    libreta_asegurar();
    $fuentes = [
        ["SELECT id,dni,nombre,apellido,telefono,email,rol FROM tm_usuarios",'Registro'],
        ["SELECT dni,nombre,apellido,telefono,email FROM tm_personas",'Padrón'],
        ["SELECT id,dni,nombre,apellido,telefono,email FROM tm_turnos",'Turno'],
        ["SELECT id,nombre,email,telefono FROM tm_contactos",'Formulario'],
        ["SELECT id,remitente_nombre AS nombre,remitente_email AS email FROM tm_emails WHERE folder='INBOX'",'Email'],
        ["SELECT id,nombre_contacto AS nombre,telefono FROM tm_wa_chats",'WhatsApp'],
    ];
    foreach ($fuentes as [$sql,$origen]) { try { $r=db()->query($sql); while($d=$r->fetch_assoc()) { if (in_array($origen,['Formulario','Email','WhatsApp'],true)) { $p=preg_split('/\s+/',trim((string)($d['nombre']??''))); $d['apellido']=count($p)>1?array_pop($p):''; $d['nombre']=implode(' ',$p); } $d['origen']=$origen; $d['origen_id']=$d['id']??$d['dni']??''; libreta_guardar($d); } } catch(Throwable $e) {} }
}
function libreta_eliminar(int $id): void {
    libreta_asegurar();
    $q = db()->prepare("SELECT referencias FROM tm_libreta WHERE id=? AND eliminado=0");
    $q->bind_param('i', $id); $q->execute();
    $fila = $q->get_result()->fetch_assoc();
    if (!$fila) return;
    foreach (array_filter(array_map('trim', explode('·', (string)($fila['referencias'] ?? '')))) as $ref) {
        [$origen, $origenId] = array_pad(explode(':', $ref, 2), 2, '');
        $origenId = (int)$origenId;
        if ($origenId <= 0 || $origen === 'Formulario') continue;
        if ($origen === 'Registro') $tabla = 'tm_usuarios';
        elseif ($origen === 'Turno') $tabla = 'tm_turnos';
        elseif ($origen === 'Email') $tabla = 'tm_emails';
        elseif ($origen === 'WhatsApp') $tabla = 'tm_wa_chats';
        else continue;
        $st = db()->prepare("DELETE FROM {$tabla} WHERE id=?"); $st->bind_param('i', $origenId); $st->execute();
    }
    $st = db()->prepare("DELETE FROM tm_libreta WHERE id=?"); $st->bind_param('i', $id); $st->execute();
}
function libreta_actualizar(int $id, array $d): void {
    libreta_asegurar();
    $st = db()->prepare("UPDATE tm_libreta SET nombre=?, apellido=?, dni=?, email=?, telefono=?, rol=? WHERE id=?");
    $nombre=(string)($d['nombre']??''); $apellido=(string)($d['apellido']??''); $dni=preg_replace('/\D/','',(string)($d['dni']??'')); $email=(string)($d['email']??''); $telefono=(string)($d['telefono']??''); $rol=(string)($d['rol']??'Contacto');
    $st->bind_param('ssssssi',$nombre,$apellido,$dni,$email,$telefono,$rol,$id); $st->execute();
}
function libreta_listar(): array {
    libreta_reconstruir();
    $r = db()->query("SELECT * FROM tm_libreta WHERE eliminado=0 ORDER BY nombre ASC, apellido ASC");
    if (!$r) return [];
    $filas = [];
    while ($d = $r->fetch_assoc()) {
        $d['key'] = $d['clave'];
        $d['origenes'] = array_values(array_filter(array_map('trim', explode('·', (string)$d['origenes']))));
        $d['refs'] = array_values(array_filter(array_map('trim', explode('·', (string)($d['referencias'] ?? '')))));
        $d['usuario_id'] = 0;
        foreach ($d['refs'] as $ref) {
            if (strpos($ref, 'Registro:') === 0) $d['usuario_id'] = (int)substr($ref, 9);
        }
        $d['edit_tipo'] = 'libreta';
        $d['edit_id'] = (int)$d['id'];
        $filas[] = $d;
    }
    return $filas;
}
