<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db_libreta.php';
portal_require_role(['admin', 'profesional']);

/** Agenda unificada de personas: no duplica ni modifica turnos/mensajes al listar. */
function agenda_normalizar(string $valor): string {
    return preg_replace('/[^0-9a-z@.]+/i', '', strtolower(trim($valor)));
}
function agenda_nombre(string $nombre): array {
    $nombre = trim(preg_replace('/\s+/', ' ', $nombre));
    if ($nombre === '') return ['', ''];
    $partes = explode(' ', $nombre);
    if (count($partes) === 1) return [$partes[0], ''];
    $apellido = array_pop($partes);
    return [implode(' ', $partes), $apellido];
}
function agenda_filas(): array {
    $filas = [];
    $agregar = function(array $d, string $origen, string $ref = '') use (&$filas): void {
        $dni = preg_replace('/\D/', '', (string)($d['dni'] ?? ''));
        $email = trim((string)($d['email'] ?? ''));
        $telefono = trim((string)($d['telefono'] ?? ''));
        $emailKey = agenda_normalizar($email);
        $telKey = preg_replace('/\D+/', '', $telefono);
        $key = $dni !== '' ? 'dni:' . $dni : ($emailKey !== '' ? 'mail:' . $emailKey : ($telKey !== '' ? 'tel:' . $telKey : 'ref:' . $origen . ':' . $ref));
        if (!isset($filas[$key])) {
            $filas[$key] = [
                'key' => $key, 'nombre' => '', 'apellido' => '', 'dni' => $dni,
                'email' => '', 'telefono' => '', 'rol' => 'Contacto',
                'origenes' => [], 'refs' => [], 'usuario_id' => 0,
            ];
        }
        $f =& $filas[$key];
        if ($f['nombre'] === '' && !empty($d['nombre'])) $f['nombre'] = trim((string)$d['nombre']);
        if ($f['apellido'] === '' && !empty($d['apellido'])) $f['apellido'] = trim((string)$d['apellido']);
        if ($f['email'] === '' && $email !== '') $f['email'] = $email;
        if ($f['telefono'] === '' && $telefono !== '') $f['telefono'] = $telefono;
        if ($f['dni'] === '' && $dni !== '') $f['dni'] = $dni;
        if (!empty($d['usuario_id'])) { $f['usuario_id'] = (int)$d['usuario_id']; $f['rol'] = (string)($d['rol'] ?? 'Contacto'); }
        elseif ($f['rol'] === 'Contacto' && !empty($d['rol'])) $f['rol'] = (string)$d['rol'];
        if (!in_array($origen, $f['origenes'], true)) $f['origenes'][] = $origen;
        if ($ref !== '' && !in_array($origen . ':' . $ref, $f['refs'], true)) $f['refs'][] = $origen . ':' . $ref;
        unset($f);
    };

    $consultas = [
        ['sql' => "SELECT id, id AS usuario_id, dni, nombre, apellido, telefono, email, rol FROM tm_usuarios", 'origen' => 'Registro'],
        ['sql' => "SELECT dni, nombre, apellido, telefono, email FROM tm_personas", 'origen' => 'Padrón'],
        ['sql' => "SELECT id, nombre, email, telefono FROM tm_contactos", 'origen' => 'Formulario'],
        ['sql' => "SELECT id, dni, nombre, apellido, telefono, email FROM tm_turnos", 'origen' => 'Turno'],
        ['sql' => "SELECT id, remitente_nombre AS nombre, remitente_email AS email FROM tm_emails WHERE folder='INBOX'", 'origen' => 'Email'],
        ['sql' => "SELECT id, nombre_contacto AS nombre, telefono FROM tm_wa_chats", 'origen' => 'WhatsApp'],
    ];
    foreach ($consultas as $consulta) {
        try {
            $resultado = db()->query($consulta['sql']);
            if (!$resultado) continue;
            while ($d = $resultado->fetch_assoc()) {
                if ($consulta['origen'] === 'Formulario' || $consulta['origen'] === 'Email' || $consulta['origen'] === 'WhatsApp') {
                    [$d['nombre'], $d['apellido']] = agenda_nombre((string)($d['nombre'] ?? ''));
                }
                $agregar($d, $consulta['origen'], (string)($d['id'] ?? $d['dni'] ?? ''));
            }
        } catch (Throwable $e) {
            // Una instalación puede no tener todavía una tabla opcional de mensajería.
        }
    }
    $resultado = array_values($filas);
    usort($resultado, static function(array $a, array $b): int {
        return strcasecmp($a['nombre'] . ' ' . $a['apellido'], $b['nombre'] . ' ' . $b['apellido']);
    });
    return $resultado;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (portal_rol() !== 'admin') {
        http_response_code(403);
        exit('Acción no permitida para este rol.');
    }
    $accion = $_POST['accion'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($accion === 'eliminar_libreta' && $id > 0) {
        libreta_eliminar($id);
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?ok=eliminado'); exit;
    }
    if ($accion === 'editar_libreta' && $id > 0) {
        libreta_actualizar($id, $_POST);
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?ok=editado'); exit;
    }
    if ($accion === 'editar') {
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $dni = preg_replace('/\D/', '', (string)($_POST['dni'] ?? ''));
        $telefono = trim($_POST['telefono'] ?? '');
        $tipo = $_POST['tipo'] ?? '';
        if ($nombre === '') { header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?error=nombre'); exit; }

        if ($tipo === 'usuario' && $id > 0) {
            $st = db()->prepare("UPDATE tm_usuarios SET nombre=?, apellido=?, dni=?, email=?, telefono=? WHERE id=?");
            $st->bind_param('sssssi', $nombre, $apellido, $dni, $email, $telefono, $id);
            $st->execute();
        } elseif ($tipo === 'formulario' && $id > 0) {
            $nombreCompleto = trim($nombre . ' ' . $apellido);
            $st = db()->prepare("UPDATE tm_contactos SET nombre=?, email=?, telefono=? WHERE id=?");
            $st->bind_param('sssi', $nombreCompleto, $email, $telefono, $id);
        } elseif ($tipo === 'whatsapp' && $id > 0) {
            $st = db()->prepare("UPDATE tm_wa_chats SET nombre_contacto=?, telefono=? WHERE id=?");
            $st->bind_param('ssi', $nombre, $telefono, $id);
        } elseif ($dni !== '') {
            $st = db()->prepare("UPDATE tm_personas SET nombre=?, apellido=?, telefono=?, email=? WHERE dni=?");
            $st->bind_param('sssss', $nombre, $apellido, $telefono, $email, $dni);
            $st->execute();
        }
        if ($dni !== '') persona_upsert($dni, $nombre, $apellido, $telefono, $email);
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?ok=editado'); exit;
    }
    if ($accion === 'eliminar') {
        $tipo = $_POST['tipo'] ?? '';
        if ($tipo === 'formulario' && $id > 0) {
            $st = db()->prepare("DELETE FROM tm_contactos WHERE id=?"); $st->bind_param('i', $id); $st->execute();
        } elseif ($tipo === 'whatsapp' && $id > 0) {
            $st = db()->prepare("DELETE FROM tm_wa_chats WHERE id=?"); $st->bind_param('i', $id); $st->execute();
        } elseif ($tipo === 'usuario' && $id > 0) {
            // No se elimina la cuenta ni la historia clínica: solo se quita el registro del padrón.
            $st = db()->prepare("DELETE FROM tm_personas WHERE dni=(SELECT dni FROM tm_usuarios WHERE id=? LIMIT 1)"); $st->bind_param('i', $id); $st->execute();
        }
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?ok=eliminado'); exit;
    }
}

$contactos = libreta_listar();
$esAdmin = portal_rol() === 'admin';
$portal_titulo = 'Contactos · Mi Portal';
$portal_activo = 'contactos';
require __DIR__ . '/../includes/portal_header.php';
?>

<div class="stats" style="margin:28px 28px 0;">
    <div class="stat-card blue">
        <div class="stat-label">Contactos</div>
        <div class="stat-value" style="text-align:end"><?= count($contactos) ?></div>
        <div class="stat-sub">personas únicas</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Con teléfono</div>
        <div class="stat-value" style="text-align:end">
            <?= count(array_filter($contactos, fn($c) => $c['telefono'] !== '')) ?></div>
        <div class="stat-sub">disponibles para WhatsApp</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Orígenes</div>
        <div class="stat-value" style="text-align:end">
            <?= count(array_unique(array_merge(...array_map(fn($c) => $c['origenes'], $contactos ?: [[]])))) ?></div>
        <div class="stat-sub">turnos, formularios, email y más</div>
    </div>
</div>

<div style="padding:24px 28px 0;">
    <div class="topbar" style="margin-bottom:20px;">
        <div class="page-title">Agenda de <span>Contactos</span></div>
    </div>
</div>
<div class="table-card libreta-card" style="margin:0 10px 20px;">
    <div class="table-header">
        <div class="table-title">Personas registradas en el sistema</div>
        <div class="search-wrap"><span class="search-icon">🔍</span><input type="text" id="searchInput"
                placeholder="Buscar nombre, DNI, mail o teléfono…" style="width:260px;"></div>
    </div>
    <div class="table-wrap">
        <table id="mainTable">
            <thead>
                <tr>
                    <th class="sortable" data-col="0">Nombre y apellido<span class="sort-icon"></span></th>
                    <th class="sortable" data-col="1">DNI<span class="sort-icon"></span></th>
                    <th class="sortable" data-col="2">Mail<span class="sort-icon"></span></th>
                    <th class="sortable" data-col="3">Teléfono<span class="sort-icon"></span></th>
                    <th class="sortable" data-col="4">Rol<span class="sort-icon"></span></th>
                    <th class="actions-col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contactos as $c): ?>
                <?php $webId = 0; $waId = 0; foreach ($c['refs'] as $ref) { if (strpos($ref, 'Formulario:') === 0) $webId = (int)substr($ref, 11); if (strpos($ref, 'WhatsApp:') === 0) $waId = (int)substr($ref, 9); } $editTipo = $c['usuario_id'] ? 'usuario' : ($webId ? 'formulario' : ($waId ? 'whatsapp' : 'persona')); $editId = $c['usuario_id'] ?: ($webId ?: $waId); $c['edit_tipo'] = $editTipo; $c['edit_id'] = $editId; ?>
                <tr>
                    <td><strong><?= htmlspecialchars(trim($c['nombre'] . ' ' . $c['apellido']) ?: 'Sin nombre') ?></strong>
                    </td>
                    <td><?= htmlspecialchars($c['dni'] ?: '—') ?></td>
                    <td><?= htmlspecialchars($c['email'] ?: '—') ?></td>
                    <td><?= htmlspecialchars($c['telefono'] ?: '—') ?></td>
                    <td><span class="badge aprobado"><?= htmlspecialchars(ucfirst($c['rol'])) ?></span></td>
                    <td class="actions-col">
                        <div class="btn-actions">
                            <?php if ($esAdmin): ?><button class="btn-action btn-mod" data-tooltip="Editar"
                                onclick='editarContacto(<?= json_encode($c, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                    <path
                                        d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
                                </svg>
                            </button><?php endif; ?>
                            <button type="button" class="btn-action btn-whatsapp-turn" data-tooltip="WhatsApp"
                                style="<?= $c['telefono'] ? '' : 'opacity:.35;filter:grayscale(1);cursor:not-allowed;' ?>"
                                <?= $c['telefono'] ? "onclick='whatsappContacto(" . json_encode(trim($c['nombre'] . ' ' . $c['apellido']), JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT) . "," . json_encode($c['telefono'], JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT) . ")'" : 'disabled aria-disabled="true" title="Sin WhatsApp"' ?>>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    viewBox="0 0 16 16" aria-hidden="true">
                                    <path
                                        d="M13.601 2.326A7.85 7.85 0 0 0 8.007.005a7.94 7.94 0 0 0-6.89 11.88L.04 15.95l4.16-1.09a7.93 7.93 0 0 0 3.8.97h.003A7.94 7.94 0 0 0 13.601 2.326ZM8.004 14.53a6.6 6.6 0 0 1-3.37-.92l-.24-.14-2.47.65.66-2.4-.16-.25a6.6 6.6 0 1 1 5.58 3.06Zm3.62-4.94c-.2-.1-1.18-.58-1.36-.65-.18-.07-.31-.1-.44.1-.13.2-.5.65-.61.78-.11.13-.23.15-.43.05-.2-.1-.83-.31-1.58-1-.58-.52-.97-1.17-1.08-1.37-.11-.2-.01-.31.08-.41.09-.09.2-.23.3-.35.1-.12.13-.2.2-.33.07-.13.03-.25-.02-.35-.05-.1-.44-1.07-.6-1.47-.16-.39-.32-.34-.44-.35h-.37c-.13 0-.35.05-.53.25-.18.2-.69.67-.69 1.64s.71 1.9.81 2.03c.1.13 1.4 2.14 3.4 3 .48.21.85.34 1.14.43.48.15.92.13 1.26.08.39-.06 1.18-.48 1.35-.94.17-.46.17-.86.12-.94-.05-.08-.18-.13-.38-.23Z" />
                                </svg>
                            </button>
                            <?php if ($esAdmin): ?><form method="post"
                                onsubmit="return tmConfirmSubmit(this,'¿Eliminar este contacto de la libreta y sus fuentes? El formulario web quedará intacto.')">
                                <input type="hidden" name="accion" value="eliminar_libreta"><input type="hidden"
                                    name="id" value="<?= (int)$c['id'] ?>"><button class="btn-action btn-del"
                                    data-tooltip="Eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-trash" viewBox="0 0 16 16">
                                        <path
                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                        <path
                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                    </svg>
                                </button></form><?php endif; ?>
                            <?php if (false && $esAdmin && $webId): ?><form method="post"
                                onsubmit="return tmConfirmSubmit(this,'¿Eliminar este mensaje de formulario?')"><input
                                    type="hidden" name="accion" value="eliminar"><input type="hidden" name="tipo"
                                    value="formulario"><input type="hidden" name="id" value="<?= $webId ?>">
                                <button class="btn-action btn-del" data-tooltip="Eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-trash" viewBox="0 0 16 16">
                                        <path
                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                        <path
                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                    </svg>
                                </button>
                            </form>
                            <?php elseif (false && $esAdmin && $waId): ?><form method="post"
                                onsubmit="return tmConfirmSubmit(this,'¿Eliminar esta conversación de WhatsApp?')">
                                <input type="hidden" name="accion" value="eliminar"><input type="hidden" name="tipo"
                                    value="whatsapp"><input type="hidden" name="id" value="<?= $waId ?>">
                                <button class="btn-action btn-del" data-tooltip="Eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-trash" viewBox="0 0 16 16">
                                        <path
                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                        <path
                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                    </svg>
                                </button>
                            </form>
                            <?php elseif (false && $esAdmin && $c['usuario_id']): ?><form method="post"
                                onsubmit="return tmConfirmSubmit(this,'¿Quitar esta persona del padrón? La cuenta y sus turnos no se borrarán.')">
                                <input type="hidden" name="accion" value="eliminar"><input type="hidden" name="tipo"
                                    value="usuario"><input type="hidden" name="id" value="<?= $c['usuario_id'] ?>">
                                <button class="btn-action btn-del" data-tooltip="Eliminar del padrón">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-trash" viewBox="0 0 16 16">
                                        <path
                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                        <path
                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                    </svg>
                                </button>
                            </form><?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table><?php if (!$contactos): ?><div class="empty-state">
            <div class="empty-state-icon">👥</div>
            <div>No hay contactos registrados todavía.</div>
        </div><?php endif; ?>
    </div>
</div>

<div class="edit-modal-overlay" id="editModal">
    <div class="edit-modal">
        <div class="edit-modal-header">
            <div class="edit-modal-title">✏️ Editar contacto</div>
            <button class="edit-modal-close" onclick="closeModal()">✕</button>
        </div>
        <form method="post"><input type="hidden" name="accion" value="editar_libreta"><input type="hidden" name="id"
                id="edit-id"><input type="hidden" name="tipo" id="edit-tipo">
            <div class="edit-grid">
                <div class="edit-group">
                    <div class="edit-label">Nombre</div><input class="edit-input" name="nombre" id="edit-nombre"
                        required>
                </div>
                <div class="edit-group">
                    <div class="edit-label">Apellido</div><input class="edit-input" name="apellido" id="edit-apellido"
                        required>
                </div>
                <div class="edit-group">
                    <div class="edit-label">DNI</div><input class="edit-input" name="dni" id="edit-dni">
                </div>
                <div class="edit-group">
                    <div class="edit-label">Mail</div><input class="edit-input" type="email" name="email"
                        id="edit-email">
                </div>
                <div class="edit-group">
                    <div class="edit-label">Teléfono</div><input class="edit-input" name="telefono" id="edit-telefono">
                </div>
            </div>
            <div class="edit-footer"><button type="button" class="btn btn-outline"
                    onclick="closeModal()">Cancelar</button><button class="btn-edit-save">💾 Guardar</button></div>
        </form>
    </div>
</div>

<style>
.libreta-card {
    font-size: 11.5px;
}

.libreta-card .table-header {
    padding: 10px 12px;
    gap: 5px;
}

.libreta-card .table-title {
    font-size: 11.5px;
}

.libreta-card table {
    table-layout: fixed;
    width: 100%;
}

.libreta-card th,
.libreta-card td {
    padding: 7px 8px;
    font-size: 11.5px;
    line-height: 1.25;
    vertical-align: middle;
}

.libreta-card th:nth-child(1) {
    width: 19%;
}

.libreta-card th:nth-child(2) {
    width: 11%;
}

.libreta-card th:nth-child(3) {
    width: 22%;
}

.libreta-card th:nth-child(4) {
    width: 15%;
}

.libreta-card th:nth-child(5) {
    width: 11%;
}

.libreta-card th:nth-child(6) {
    width: 22%;
}

.libreta-card td:nth-child(1),
.libreta-card td:nth-child(3),
.libreta-card td:nth-child(4) {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.libreta-card .btn-actions {
    gap: 3px;
    flex-wrap: nowrap;
}

.libreta-card .btn-action {
    width: 30px;
    height: 30px;
    min-width: 30px;
    padding: 5px;
}

.libreta-card .btn-action svg {
    width: 14px;
    height: 14px;
}

@media (max-width: 900px) {
    .libreta-card {
        margin-left: 8px !important;
        margin-right: 8px !important;
    }

    .libreta-card .table-wrap {
        overflow-x: auto;
    }

    .libreta-card table {
        min-width: 760px;
    }
}
</style>

<script>
(function() {
    const s = document.getElementById('searchInput');
    s.addEventListener('input', () => {
        const q = s.value.toLowerCase();
        document.querySelectorAll('#mainTable tbody tr').forEach(r => r.style.display = r.textContent
            .toLowerCase().includes(q) ? '' : 'none');
    });

    const tabla = document.getElementById('mainTable');
    const estadoOrden = {
        columna: -1,
        direccion: 'asc'
    };
    tabla.querySelectorAll('th.sortable').forEach(th => {
        th.setAttribute('role', 'button');
        th.setAttribute('tabindex', '0');
        th.addEventListener('click', () => ordenarTabla(th));
        th.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                ordenarTabla(th);
            }
        });
    });

    function ordenarTabla(th) {
        const columna = Number(th.dataset.col);
        const direccion = estadoOrden.columna === columna && estadoOrden.direccion === 'asc' ? 'desc' : 'asc';
        estadoOrden.columna = columna;
        estadoOrden.direccion = direccion;
        tabla.querySelectorAll('th.sortable').forEach(h => h.classList.remove('asc', 'desc'));
        th.classList.add(direccion);

        const tbody = tabla.tBodies[0];
        const filas = Array.from(tbody.querySelectorAll('tr'));
        filas.sort((a, b) => {
            const aValor = textoCelda(a, columna);
            const bValor = textoCelda(b, columna);
            const aNumero = aValor.replace(/[^0-9,.-]/g, '').replace(',', '.');
            const bNumero = bValor.replace(/[^0-9,.-]/g, '').replace(',', '.');
            const ambosNumericos = aNumero !== '' && bNumero !== '' && !Number.isNaN(Number(aNumero)) && !
                Number.isNaN(Number(bNumero));
            let comparacion;
            if (ambosNumericos) {
                comparacion = Number(aNumero) - Number(bNumero);
            } else {
                comparacion = aValor.localeCompare(bValor, 'es', {
                    sensitivity: 'base',
                    numeric: true
                });
            }
            return direccion === 'asc' ? comparacion : -comparacion;
        });
        filas.forEach(fila => tbody.appendChild(fila));
    }

    function textoCelda(fila, columna) {
        const celda = fila.cells[columna];
        return celda ? celda.textContent.trim().toLocaleLowerCase('es-AR') : '';
    }
})();

function editarContacto(c) {
    ['id', 'nombre', 'apellido', 'dni', 'email', 'telefono'].forEach(k => {
        const e = document.getElementById('edit-' + k);
        if (e) e.value = k === 'id' ? (c.usuario_id || 0) : (c[k] || '');
    });
    document.getElementById('edit-tipo').value = c.edit_tipo || 'libreta';
    document.getElementById('edit-id').value = c.edit_id || c.usuario_id || 0;
    document.getElementById('editModal').classList.add('open');
}

function closeModal() {
    document.getElementById('editModal').classList.remove('open');
}

function whatsappContacto(nombre, telefono) {
    let n = String(telefono || '').replace(/\D/g, '');
    if (!n) {
        alert('Este contacto no tiene un teléfono válido.');
        return;
    }
    if (!n.startsWith('54')) {
        n = n.replace(/^0+/, '');
        n = '549' + n;
    }
    const m = 'Hola ' + (nombre || '') + ' 👋\n\nTe contactamos desde TECNOMEDIC. ¿En qué podemos ayudarte?';
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(m).catch(() => {});
    window.open('https://wa.me/' + n + '?text=' + encodeURIComponent(m), '_blank', 'noopener');
}
</script>
<?php require __DIR__ . '/../includes/portal_footer.php'; ?>