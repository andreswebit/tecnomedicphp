<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
portal_require_role(['admin']);

$base   = BASE_URL;
$turnos = get_turnos();
$total       = count($turnos);
$confirmados = 0;
$pendientes  = 0;
foreach ($turnos as $t) {
    if ($t['estado'] === 'Confirmado') $confirmados++;
    if ($t['estado'] === 'Pendiente')  $pendientes++;
}

$portal_titulo = 'Turnos · Panel Admin';
$portal_activo = 'turnos';
require __DIR__ . '/../includes/portal_header.php';
?>
<!-- Topbar -->
<div class="topbar" style="align-items:right;gap:2px;">
    <div style="display:flex;align-items:center;gap:12px;">
        <button class="hamburger-btn" onclick="toggleSidebar()">
            <span></span><span></span><span></span>
        </button>
        <div class="page-title">Gestión de <span>Turnos</span></div>
        <div class="chip">Camara Hiperbarica</div>
    </div>

    <div class="view-toggle">
        <button class="toggle-btn active" id="btnTable" onclick="switchView('table')">📋 Lista</button>
        <button class="toggle-btn" id="btnCal" onclick="switchView('calendar')">📅 Calendario</button>
    </div>
    <button class="btn-print" onclick="printSheet()">🖨 Imprimir</button>
</div>
</div>
<!-- Estadísticas -->
<div class="stats">
    <div class="stat-card blue">
        <div class="stat-label">Total Turnos</div>
        <div class="stat-value" style="text-align: end;"><?= $total ?></div>
        <div class="stat-sub">registrados</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Confirmados</div>
        <div class="stat-value" style="text-align: end;"><?= $confirmados ?></div>
        <div class="stat-sub">listos</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Pendientes</div>
        <div class="stat-value" style="text-align: end;"><?= $pendientes ?></div>
        <div class="stat-sub">por confirmar</div>
    </div>
</div>

<!-- Vista tabla -->
<div id="tableView" class="active">
    <div class="table-card">
        <div class="table-header">
            <div class="table-title">Lista de turnos</div>
            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <div class="search-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" placeholder="Buscar paciente…">
                </div>
                <button class="btn-refresh" id="btnRefrescar" onclick="refrescarTurnos()" title="Refrescar tabla">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z" />
                        <path
                            d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z" />
                    </svg>
                    Refrescar
                </button>
                <a href="<?= b('/turnos.php') ?>" class="btn-action btn-save"
                    style="padding:7px 14px;text-decoration:none;">
                    Nuevo turno
                </a>
            </div>
        </div>
        <div class="table-wrap">
            <table id="turnosTable">
                <thead>
                    <tr>
                        <th class="sortable" data-col="0">Paciente<span class="sort-icon"></span></th>
                        <th class="sortable" data-col="1">DNI<span class="sort-icon"></span></th>
                        <th class="sortable" data-col="2">Teléfono<span class="sort-icon"></span></th>
                        <th class="sortable" data-col="3">Email<span class="sort-icon"></span></th>
                        <th class="sortable" data-col="4">Fecha<span class="sort-icon"></span></th>
                        <th class="sortable" data-col="5">Hora<span class="sort-icon"></span></th>
                        <th class="estado-col">Estado</th>
                        <th class="actions-col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($turnos as $t): ?>
                    <tr>
                        <!-- Paciente -->
                        <td class="paciente-cell">
                            <div class="pac-nombre">
                                <?= htmlspecialchars($t['nombre'] . ' ' . $t['apellido']) ?>
                            </div>
                            <?php if (!empty($t['obra_social'])): ?>
                            <div class="pac-os">🏥 <?= htmlspecialchars($t['obra_social']) ?></div>
                            <?php endif; ?>
                            <?php
                            $areasNombres = [
                                'audiologia' => 'Audiología', 'hiperbarica' => 'Hiperbárica',
                                'nutricion' => 'Nutrición', 'ortopedia' => 'Ortopedia',
                                'equipamiento' => 'Equipamiento',
                            ];
                            ?>
                            <div class="pac-os">🩺
                                <?= htmlspecialchars($areasNombres[$t['area']] ?? $t['area'] ?? '-') ?></div>
                        </td>

                        <!-- DNI -->
                        <td class="dni-cell"><?= !empty($t['dni']) ? htmlspecialchars($t['dni']) : '—' ?></td>

                        <td class="phone-cell"><?= htmlspecialchars($t['telefono']) ?></td>
                        <td class="email-cell"><?= htmlspecialchars($t['email']) ?></td>
                        <td class="date-cell"><?= htmlspecialchars($t['fecha']) ?></td>
                        <td class="date-cell"><?= htmlspecialchars($t['hora']) ?></td>

                        <!-- Estado -->
                        <td class="estado-col">
                            <select name="estado" class="select-estado" id="estado-<?= $t['id'] ?>"
                                title="Cambiá el estado y presioná Guardar">
                                <option <?= $t['estado'] === 'Pendiente'  ? 'selected' : '' ?>>Pendiente
                                </option>
                                <option <?= $t['estado'] === 'Confirmado' ? 'selected' : '' ?>>Confirmado
                                </option>
                                <option <?= $t['estado'] === 'Cancelado'  ? 'selected' : '' ?>>Cancelado
                                </option>
                            </select>
                        </td>

                        <!-- Acciones -->
                        <td class="actions-col">
                            <div class="btn-actions">

                                <!-- Guardar estado -->
                                <form action="<?= $base ?>/admin/actualizar.php" method="post" style="flex:1;"
                                    id="form-estado-<?= $t['id'] ?>" onsubmit="return mostrarNotificando(this)">
                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                    <input type="hidden" name="estado" id="hidden-estado-<?= $t['id'] ?>"
                                        value="<?= htmlspecialchars($t['estado']) ?>">
                                    <button type="submit" class="btn-action btn-save" style="width:100%;"
                                        data-tooltip="Guardar y notificar "
                                        onclick="mostrarIndicadorNotificando(); document.getElementById('hidden-estado-<?= $t['id'] ?>').value=document.getElementById('estado-<?= $t['id'] ?>').value">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-floppy2-fill" viewBox="0 0 16 16">
                                            <path d="M12 2h-2v3h2z" />
                                            <path
                                                d="M1.5 0A1.5 1.5 0 0 0 0 1.5v13A1.5 1.5 0 0 0 1.5 16h13a1.5 1.5 0 0 0 1.5-1.5V2.914a1.5 1.5 0 0 0-.44-1.06L14.147.439A1.5 1.5 0 0 0 13.086 0zM4 6a1 1 0 0 1-1-1V1h10v4a1 1 0 0 1-1 1zM3 9h10a1 1 0 0 1 1 1v5H2v-5a1 1 0 0 1 1-1" />
                                        </svg>
                                    </button>
                                </form>

                                <!-- Editar -->
                                <button class="btn-action btn-mod" data-tooltip="Editar " onclick="openEdit(
                                        <?= $t['id'] ?>,
                                        '<?= htmlspecialchars($t['nombre'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['apellido'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['dni'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['obra_social'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['telefono'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['email'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['fecha'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['hora'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['estado'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['area'] ?? 'hiperbarica', ENT_QUOTES) ?>'
                                    )">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
                                    </svg>
                                </button>

                                <!-- Imprimir -->
                                <button class="btn-action btn-print-turn" data-tooltip="Imprimir" onclick="printTurn(
                                        '<?= htmlspecialchars($t['nombre'] . ' ' . $t['apellido'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['telefono'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['email'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['fecha'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['hora'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['estado'], ENT_QUOTES) ?>'
                                    )">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-printer-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1" />
                                        <path
                                            d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1" />
                                    </svg>
                                </button>

                                <!-- WhatsApp -->
                                <button type="button" class="btn-action btn-whatsapp-turn"
                                    data-tooltip="Preparar WhatsApp" onclick="whatsappTurn(
                                        '<?= htmlspecialchars($t['nombre'] . ' ' . $t['apellido'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['telefono'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['fecha'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['hora'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($t['estado'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($areasNombres[$t['area']] ?? $t['area'] ?? '-', ENT_QUOTES) ?>'
                                    )">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        viewBox="0 0 16 16" aria-hidden="true">
                                        <path
                                            d="M13.601 2.326A7.85 7.85 0 0 0 8.007.005a7.94 7.94 0 0 0-6.89 11.88L.04 15.95l4.16-1.09a7.93 7.93 0 0 0 3.8.97h.003A7.94 7.94 0 0 0 13.601 2.326ZM8.004 14.53a6.6 6.6 0 0 1-3.37-.92l-.24-.14-2.47.65.66-2.4-.16-.25a6.6 6.6 0 1 1 5.58 3.06Zm3.62-4.94c-.2-.1-1.18-.58-1.36-.65-.18-.07-.31-.1-.44.1-.13.2-.5.65-.61.78-.11.13-.23.15-.43.05-.2-.1-.83-.31-1.58-1-.58-.52-.97-1.17-1.08-1.37-.11-.2-.01-.31.08-.41.09-.09.2-.23.3-.35.1-.12.13-.2.2-.33.07-.13.03-.25-.02-.35-.05-.1-.44-1.07-.6-1.47-.16-.39-.32-.34-.44-.35h-.37c-.13 0-.35.05-.53.25-.18.2-.69.67-.69 1.64s.71 1.9.81 2.03c.1.13 1.4 2.14 3.4 3 .48.21.85.34 1.14.43.48.15.92.13 1.26.08.39-.06 1.18-.48 1.35-.94.17-.46.17-.86.12-.94-.05-.08-.18-.13-.38-.23Z" />
                                    </svg>
                                </button>

                                <!-- Eliminar -->
                                <form action="<?= $base ?>/admin/eliminar.php" method="post" style="flex:1;"
                                    onsubmit="return tmConfirmSubmit(this,'¿Eliminar este turno?\nEsta acción no se puede deshacer.')">
                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                    <button type="submit" class="btn-action btn-del" data-tooltip="Eliminar"
                                        style="width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                            <path
                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                            <path
                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($turnos)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <div>No hay turnos registrados aún.</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Vista calendario -->
<div id="calendarView">
    <div class="calendar-card">
        <div class="cal-header">
            <div class="cal-nav">
                <button class="cal-nav-btn" onclick="changeMonth(-1)">‹</button>
                <div class="cal-month-label" id="calMonthLabel"></div>
                <button class="cal-nav-btn" onclick="changeMonth(1)">›</button>
            </div>
            <div class="cal-legend">
                <div class="legend-item">
                    <div class="legend-dot confirmed"></div>Confirmado
                </div>
                <div class="legend-item">
                    <div class="legend-dot pending"></div>Pendiente
                </div>
            </div>
        </div>
        <div class="cal-grid">
            <div class="cal-weekdays">
                <div class="cal-weekday">Dom</div>
                <div class="cal-weekday">Lun</div>
                <div class="cal-weekday">Mar</div>
                <div class="cal-weekday">Mié</div>
                <div class="cal-weekday">Jue</div>
                <div class="cal-weekday">Vie</div>
                <div class="cal-weekday">Sáb</div>
            </div>
            <div class="cal-days" id="calDays"></div>
        </div>
    </div>
</div>

</div><!-- /.main -->
</div><!-- /.wrapper -->

<!-- Ticket impresión individual -->
<div id="turnTicket">
    <img src="<?= $base ?>/static/img/tecno-logo.jpeg" style="height:44px;width:auto;margin-bottom:6px;display:block;"
        alt="TECNOMEDIC">
    <div class="ticket-sub">Centro de Salud · Cámara Hiperbárica</div>
    <div class="ticket-title">Comprobante de Turno</div>
    <div class="ticket-grid">
        <div class="ticket-field"><label>Paciente</label><span id="tk-nombre"></span></div>
        <div class="ticket-field"><label>Teléfono</label><span id="tk-telefono"></span></div>
        <div class="ticket-field"><label>Fecha</label><span id="tk-fecha"></span></div>
        <div class="ticket-field"><label>Hora</label><span id="tk-hora"></span></div>
        <div class="ticket-field"><label>Email</label><span id="tk-email"></span></div>
        <div class="ticket-field"><label>Estado</label><span id="tk-estado"></span></div>
    </div>
    <div class="ticket-note">Presentar este comprobante · TECNOMEDIC · (3794) 34-9278</div>
</div>

<!-- Modal edición -->
<div class="edit-modal-overlay" id="editModal" onclick="closeEditBg(event)">
    <div class="edit-modal">
        <div class="edit-modal-header">
            <div class="edit-modal-title"> <span>Modificar</span> turno</div>
            <button class="edit-modal-close" onclick="closeEdit()"
                style="background:none;border:none;font-size:24px;cursor:pointer;color:#888;padding:1px;"><svg
                    height="26" width="26" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve">
                    <circle style="fill:#FF6643;" cx="256" cy="256" r="256" />
                    <path style="fill:#FF6643;" d="M256,0v512c141.385,0,256-114.615,256-256S397.385,0,256,0z" />
                    <polygon style="fill:#ffffff;" points="365.904,184.885 327.115,146.096 256,217.211 184.885,146.096 146.096,184.885 217.211,256 
	146.096,327.115 184.885,365.904 256,294.789 327.115,365.904 365.904,327.115 294.789,256 " />
                    <polygon style="fill:#ffffff;" points="365.904,184.885 327.115,146.096 256,217.211 256,294.789 327.115,365.904 365.904,327.115 
	294.789,256 " />
                </svg>
            </button>
        </div>
        <form action="<?= $base ?>/admin/modificar.php" method="post">
            <input type="hidden" name="id" id="edit-row">
            <div class="edit-grid">
                <div class="edit-group">
                    <div class="edit-label">Nombre</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="text" name="nombre" id="edit-nombre" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">Apellido</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="text" name="apellido" id="edit-apellido" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">DNI <span style="font-size:10px;color:var(--muted)">(opcional)</span>
                    </div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="text" name="dni" id="edit-dni">
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">Especialidad</div>
                    <select class="edit-input" name="area" id="edit-area" required
                        style="padding:7px 10px 7px 35px;cursor:pointer;background:var(--green-soft);color:#fff; font-weight:400; letter-spacing: 1px">
                        <option value="audiologia">Audiología</option>
                        <option value="hiperbarica">Medicina Hiperbárica</option>
                        <option value="nutricion">Nutrición</option>
                        <option value="ortopedia">Ortopedia y Rehabilitación</option>
                        <option value="equipamiento">Equipamiento Médico y Quirúrgico</option>
                    </select>
                </div>
                <div class="edit-group">
                    <div class="edit-label">Obra social</div>
                    <select class="edit-input" name="obra_social" id="edit-os"
                        style="padding:7px 10px 7px 35px;cursor:pointer;background:var(--green-soft);color:#fff; font-weight:400; letter-spacing: 1px">
                        <option value="">-- Seleccioná --</option>
                        <option value="Particular">Particular</option>
                        <option value="PAMI">PAMI</option>
                        <option value="IOSCOR">IOSCOR</option>
                        <option value="OSDE">OSDE</option>
                        <option value="Swiss Medical">Swiss Medical</option>
                        <option value="Galeno">Galeno</option>
                        <option value="Medifé">Medifé</option>
                        <option value="OSECAC">OSECAC</option>
                        <option value="OSPAT">OSPAT</option>
                        <option value="IOMA">IOMA</option>
                        <option value="Otra">Otra</option>
                    </select>
                </div>
                <div class="edit-group">
                    <div class="edit-label"> Teléfono</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="tel" name="telefono" id="edit-telefono" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label"> Email</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="email" name="email" id="edit-email" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">Fecha</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="date" name="fecha" id="edit-fecha" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">Hora</div>
                    <div class="edit-input-wrap">
                        <select class="edit-input" name="hora" id="edit-hora" required>
                            <option value="">Elegí una fecha primero</option>
                        </select>
                    </div>
                </div>
                <div class="edit-group full">
                    <div class="edit-label">Estado</div>
                    <select class="select-estado" name="estado" id="edit-estado">
                        <option value="Pendiente">Pendiente</option>
                        <option value="Confirmado">Confirmado</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </div>
            </div>
            <div class="edit-footer">
                <button type="button" class="btn btn-outline" onclick="closeEdit()">Cancelar</button>
                <button type="submit" class="btn-edit-save">💾 &nbsp;Guardar </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal crear turno -->
<div class="edit-modal-overlay" id="createTurnModal" onclick="closeTurnCreateBg(event)">
    <div class="edit-modal">
        <div class="edit-modal-header">
            <div class="edit-modal-title">➕ <span>Nuevo</span> turno</div>
            <button class="edit-modal-close" onclick="closeTurnCreate()">❌</button>
        </div>
        <form action="<?= $base ?>/admin/actualizar.php" method="post">
            <input type="hidden" name="accion" value="crear_turno">
            <div class="edit-grid">
                <div class="edit-group">
                    <div class="edit-label">👤 Nombre</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="text" name="nombre" id="create-nombre" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label"> 👤 Apellido</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="text" name="apellido" id="create-apellido" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">🪪 DNI <span style="font-size:10px;color:var(--muted)">(opcional)</span>
                    </div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="text" name="dni" id="create-dni">
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">🩺 Especialidad</div>
                    <select class="edit-input" name="area" id="create-area" required
                        style="padding:12px 14px;cursor:pointer;background:var(--green-dk);color:#fff; font-weight:600; letter-spacing: 1px">
                        <option value="audiologia">Audiología</option>
                        <option value="hiperbarica">Medicina Hiperbárica</option>
                        <option value="nutricion">Nutrición</option>
                        <option value="ortopedia">Ortopedia y Rehabilitación</option>
                        <option value="equipamiento">Equipamiento Médico y Quirúrgico</option>
                    </select>
                </div>
                <div class="edit-group">
                    <div class="edit-label">Obra social</div>
                    <select class="edit-input" name="obra_social" id="create-os"
                        style="padding:12px 14px;cursor:pointer;background:var(--green-dk);color:#fff; font-weight:600; letter-spacing: 1px">
                        <option value="">-- Seleccioná --</option>
                        <option value="Particular">Particular</option>
                        <option value="PAMI">PAMI</option>
                        <option value="IOSCOR">IOSCOR</option>
                        <option value="OSDE">OSDE</option>
                        <option value="Swiss Medical">Swiss Medical</option>
                        <option value="Galeno">Galeno</option>
                        <option value="Medifé">Medifé</option>
                        <option value="OSECAC">OSECAC</option>
                        <option value="OSPAT">OSPAT</option>
                        <option value="IOMA">IOMA</option>
                        <option value="Otra">Otra</option>
                    </select>
                </div>
                <div class="edit-group">
                    <div class="edit-label"> 📱 Teléfono</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="tel" name="telefono" id="create-telefono" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">✉ Email</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="email" name="email" id="create-email" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label"> 📅 Fecha</div>
                    <div class="edit-input-wrap">
                        <input class="edit-input" type="date" name="fecha" id="create-fecha" required>
                    </div>
                </div>
                <div class="edit-group">
                    <div class="edit-label">🕐 Hora</div>
                    <div class="edit-input-wrap">
                        <select class="edit-input" name="hora" id="create-hora" required>
                            <option value="">Elegí una fecha primero</option>
                        </select>
                    </div>
                </div>
                <div class="edit-group full">
                    <div class="edit-label">Estado</div>
                    <select class="select-estado" name="estado" id="create-estado">
                        <option value="Pendiente">Pendiente</option>
                        <option value="Confirmado">Confirmado</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </div>
            </div>
            <div class="edit-footer">
                <button type="button" class="btn btn-outline" onclick="closeTurnCreate()">Cancelar</button>
                <button type="submit" class="btn-edit-save">💾 &nbsp;Crear turno </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal calendario -->
<div class="modal-overlay" id="modal" onclick="closeModalBg(event)">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title" id="modalTitle"></div>
            <button class="modal-close" onclick="document.getElementById('modal').classList.remove('open')">✕</button>
        </div>
        <div id="modalBody"></div>
    </div>
</div>

<!-- Estado de notificación mientras se procesa la petición -->
<div id="notificando-overlay" role="status" aria-live="polite" aria-hidden="true"
    style="display:none;position:fixed;inset:0;align-items:center;justify-content:center;background:rgba(13,27,42,.42);z-index:2147483647;">
    <div class="notificando-card">
        <div class="notificando-spinner" aria-hidden="true"></div>
        <div>Notificando...</div>
        <div class="notificando-progress"><span></span></div>
    </div>
</div>

<!-- Toast guardado -->
<div id="toast-ok">✅ &nbsp;Guardado exitosamente</div>
<!-- Toast error -->
<div id="toast-error"
    style="display:none;position:fixed;bottom:24px;right:24px;background:#c94f4f;color:#fff;padding:14px 22px;border-radius:10px;font-weight:600;z-index:9999;box-shadow:0 4px 16px rgba(0,0,0,.2);">
</div>

<script>
// ── Datos para el calendario ──────────────────────────────────
var TURNOS = <?= json_encode(array_map(function($t) {
    return [
        'nombre'   => $t['nombre'] . ' ' . $t['apellido'],
        'telefono' => $t['telefono'],
        'email'    => $t['email'],
        'fecha'    => $t['fecha'],
        'hora'     => $t['hora'],
        'estado'   => $t['estado'],
    ];
}, $turnos), JSON_UNESCAPED_UNICODE) ?>;

// ── Vista toggle tabla / calendario ──────────────────────────
function switchView(v) {
    document.getElementById('tableView').classList.toggle('active', v === 'table');
    document.getElementById('calendarView').classList.toggle('active', v === 'calendar');
    document.getElementById('btnTable').classList.toggle('active', v === 'table');
    document.getElementById('btnCal').classList.toggle('active', v === 'calendar');
    if (v === 'calendar') renderCalendar();
}


// ── Búsqueda ──────────────────────────────────────────────────
document.getElementById('searchInput').addEventListener('input', function() {
    var q = this.value.toLowerCase();
    document.querySelectorAll('#turnosTable tbody tr').forEach(function(r) {
        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});

// ── Ordenamiento de columnas ──────────────────────────────────
var sortState = {
    col: -1,
    dir: 'asc'
};

document.querySelectorAll('th.sortable').forEach(function(th) {
    th.addEventListener('click', function() {
        var col = parseInt(th.dataset.col);
        var dir = (sortState.col === col && sortState.dir === 'asc') ? 'desc' : 'asc';
        sortState = {
            col: col,
            dir: dir
        };
        document.querySelectorAll('th.sortable').forEach(function(h) {
            h.classList.remove('asc', 'desc');
        });
        th.classList.add(dir);
        sortTable(col, dir);
    });
});

function sortTable(col, dir) {
    var tbody = document.querySelector('#turnosTable tbody');
    var rows = Array.from(tbody.querySelectorAll('tr'));
    rows.sort(function(a, b) {
        var aVal = getCellText(a, col);
        var bVal = getCellText(b, col);
        if (/^\d{2}\/\d{2}\/\d{4}$/.test(aVal)) {
            var ap = aVal.split('/'),
                bp = bVal.split('/');
            aVal = ap[2] + ap[1] + ap[0];
            bVal = bp[2] + bp[1] + bp[0];
        }
        if (aVal < bVal) return dir === 'asc' ? -1 : 1;
        if (aVal > bVal) return dir === 'asc' ? 1 : -1;
        return 0;
    });
    rows.forEach(function(r) {
        tbody.appendChild(r);
    });
}

function getCellText(row, col) {
    var cells = row.querySelectorAll('td');
    if (!cells[col]) return '';
    return cells[col].textContent.trim().toLowerCase();
}

// ── Animación de filas ────────────────────────────────────────
document.querySelectorAll('tbody tr').forEach(function(r, i) {
    r.style.opacity = '0';
    r.style.transform = 'translateX(-10px)';
    r.style.transition = 'opacity .35s ease, transform .35s ease';
    setTimeout(function() {
        r.style.opacity = '1';
        r.style.transform = 'translateX(0)';
    }, 80 + i * 40);
});

// ── Modal edición ─────────────────────────────────────────────
var editHoraActual = '';

function cargarHorariosEdit(fechaISO) {
    var sel = document.getElementById('edit-hora');
    var area = document.getElementById('edit-area').value;
    if (!fechaISO) {
        sel.innerHTML = '<option value="">Elegí una fecha primero</option>';
        return;
    }
    sel.innerHTML = '<option value="">Cargando horarios…</option>';
    fetch('<?= $base ?>/api/horarios.php?fecha=' + fechaISO + '&area=' + encodeURIComponent(area))
        .then(function(r) {
            return r.json();
        })
        .then(function(data) {
            sel.innerHTML = '';
            if (!data.slots) {
                sel.innerHTML = '<option value="">No se pudieron cargar los horarios</option>';
                return;
            }
            data.slots.forEach(function(s) {
                var esElActual = s.hora === editHoraActual;
                var opt = document.createElement('option');
                opt.value = s.hora;
                if (esElActual) {
                    opt.textContent = s.hora + ' (horario actual de este turno)';
                } else if (s.disponible) {
                    opt.textContent = s.hora + ' — ' + s.libres + ' lugar(es) libre(s)';
                } else {
                    opt.textContent = s.hora + ' — sin lugar';
                    opt.disabled = true;
                }
                if (esElActual) opt.selected = true;
                sel.appendChild(opt);
            });
        })
        .catch(function() {
            sel.innerHTML = '<option value="">Error al cargar horarios</option>';
        });
}

document.getElementById('edit-fecha').addEventListener('change', function() {
    cargarHorariosEdit(this.value);
});

document.getElementById('edit-area').addEventListener('change', function() {
    var fechaActual = document.getElementById('edit-fecha').value;
    if (fechaActual) cargarHorariosEdit(fechaActual);
});

function openEdit(id, nombre, apellido, dni, obraSocial, telefono, email, fecha, hora, estado, area) {
    document.getElementById('edit-row').value = id;
    document.getElementById('edit-nombre').value = nombre;
    document.getElementById('edit-apellido').value = apellido;
    document.getElementById('edit-dni').value = dni;
    document.getElementById('edit-telefono').value = telefono;
    document.getElementById('edit-email').value = email;
    document.getElementById('edit-estado').value = estado;
    document.getElementById('edit-area').value = area || 'hiperbarica';
    editHoraActual = hora;

    var osSelect = document.getElementById('edit-os');
    var found = false;
    for (var i = 0; i < osSelect.options.length; i++) {
        if (osSelect.options[i].value === obraSocial) {
            osSelect.value = obraSocial;
            found = true;
            break;
        }
    }
    if (!found && obraSocial) osSelect.value = 'Otra';
    if (!obraSocial) osSelect.value = '';

    if (fecha && fecha.includes('/')) {
        var p = fecha.split('/');
        if (p.length === 3)
            fecha = p[2] + '-' + p[1].padStart(2, '0') + '-' + p[0].padStart(2, '0');
    }
    document.getElementById('edit-fecha').value = fecha;
    cargarHorariosEdit(fecha);

    document.getElementById('editModal').classList.add('open');
}

function closeEdit() {
    document.getElementById('editModal').classList.remove('open');
}

function closeEditBg(e) {
    if (e.target === document.getElementById('editModal')) closeEdit();
}

// ── Crear nuevo turno desde admin ───────────────────────────
function openTurnCreateModal() {
    document.getElementById('createTurnModal').classList.add('open');
    var fechaInput = document.getElementById('create-fecha');
    if (!fechaInput.value) {
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate()).padStart(2, '0');
        fechaInput.value = yyyy + '-' + mm + '-' + dd;
    }
    cargarHorariosCreate(fechaInput.value);
}

function closeTurnCreate() {
    document.getElementById('createTurnModal').classList.remove('open');
}

function closeTurnCreateBg(e) {
    if (e.target === document.getElementById('createTurnModal')) closeTurnCreate();
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeTurnCreate();
});

document.getElementById('create-fecha').addEventListener('change', function() {
    cargarHorariosCreate(this.value);
});

document.getElementById('create-area').addEventListener('change', function() {
    var fechaActual = document.getElementById('create-fecha').value;
    if (fechaActual) cargarHorariosCreate(fechaActual);
});

function cargarHorariosCreate(fecha) {
    if (!fecha) return;
    var area = document.getElementById('create-area').value;
    var select = document.getElementById('create-hora');
    select.innerHTML = '<option value="">Cargando horarios…</option>';
    fetch('<?= $base ?>/api/horarios.php?fecha=' + encodeURIComponent(fecha) + '&area=' + encodeURIComponent(area))
        .then(function(r) {
            return r.json();
        })
        .then(function(data) {
            select.innerHTML = '<option value="">-- Seleccioná --</option>';
            if (data.horarios && data.horarios.length) {
                data.horarios.forEach(function(h) {
                    var opt = document.createElement('option');
                    opt.value = h;
                    opt.textContent = h;
                    select.appendChild(opt);
                });
            } else {
                select.innerHTML = '<option value="">No hay horarios disponibles</option>';
            }
        })
        .catch(function() {
            select.innerHTML = '<option value="">Error al cargar horarios</option>';
        });
}

// ── Imprimir turno individual ─────────────────────────────────
function printTurn(nombre, telefono, email, fecha, hora, estado) {
    var base = '<?= $base ?>';
    var html =
        '<!DOCTYPE html><html><head><meta charset="utf-8">' +
        '<style>' +
        '@page { margin: 20mm; }' +
        'body { font-family: "Montserrat", sans-serif; color: #000; background: #fff; margin: 0; padding: 0; }' +
        '.ticket-logo { display: flex; align-items: center; justify-content: center; margin-bottom: 6px; }' +
        '.ticket-logo img { height: 44px; width: auto; display: block; }' +
        '.ticket-sub { font-size: 12px; color: #555; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 28px; padding-bottom: 16px; border-bottom: 2px solid #98c544; }' +
        '.ticket-title { font-size: 14px; color: #555; margin-bottom: 20px; letter-spacing: 0.1em; text-transform: uppercase; }' +
        '.ticket-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }' +
        '.ticket-field label { display: block; font-size: 10px; color: #888; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 4px; }' +
        '.ticket-field span { font-size: 16px; font-weight: 500; color: #0d1b2a; }' +
        '.ticket-note { font-size: 12px; color: #555; border-top: 1px solid #ddd; padding-top: 16px; text-align: center; }' +
        '</style></head><body>' +
        '<div class="ticket-logo"><img src="' + base + '/static/img/tecno-logo.jpeg" alt="TECNOMEDIC"></div>' +
        '<div class="ticket-sub">Centro de Salud · Cámara Hiperbárica</div>' +
        '<div class="ticket-title">Comprobante de Turno</div>' +
        '<div class="ticket-grid">' +
        '<div class="ticket-field"><label>Paciente</label><span>' + nombre + '</span></div>' +
        '<div class="ticket-field"><label>Teléfono</label><span>' + telefono + '</span></div>' +
        '<div class="ticket-field"><label>Fecha</label><span>' + fecha + '</span></div>' +
        '<div class="ticket-field"><label>Hora</label><span>' + hora + '</span></div>' +
        '<div class="ticket-field"><label>Email</label><span>' + email + '</span></div>' +
        '<div class="ticket-field"><label>Estado</label><span>' + estado + '</span></div>' +
        '</div>' +
        '<div class="ticket-note">Presentar este comprobante · TECNOMEDIC · (3794) 34-9278</div>' +
        '</body></html>';

    var iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = '0';
    document.body.appendChild(iframe);

    var doc = iframe.contentWindow.document;
    doc.open();
    doc.write(html);
    doc.close();

    setTimeout(function() {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
        setTimeout(function() {
            document.body.removeChild(iframe);
        }, 1000);
    }, 500);
}

// ── Preparar comprobante para WhatsApp ──────────────────────────
function whatsappTurn(nombre, telefono, fecha, hora, estado, especialidad) {
    var numero = String(telefono || '').replace(/[^0-9]/g, '');
    if (!numero) {
        alert('Este turno no tiene un teléfono válido.');
        return;
    }

    // wa.me requiere el número en formato internacional, sin + ni espacios.
    if (numero.indexOf('54') !== 0) {
        numero = numero.replace(/^0+/, '');
        numero = '549' + numero;
    }

    var mensaje = 'Hola ' + nombre + ' 👋\n\n' +
        '🏥 *TECNOMEDIC*\n' +
        '📋 Comprobante de turno\n\n' +
        '📅 Fecha: ' + fecha + '\n' +
        '🕐 Hora: ' + hora + '\n' +
        '🩺 Especialidad: ' + especialidad + '\n' +
        '✅ Estado: ' + estado + '\n\n' +
        'Te enviamos el comprobante del turno. ¡Te esperamos!';

    // Copiamos el texto como respaldo: se puede pegar en WhatsApp si el
    // navegador no conserva el texto del enlace wa.me.
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(mensaje).catch(function() {});
    }

    // Se abre WhatsApp en una pestaña nueva; la imagen se descarga para
    // adjuntarla manualmente en esa conversación.
    window.open('https://wa.me/' + numero + '?text=' + encodeURIComponent(mensaje), '_blank', 'noopener');
    descargarComprobanteTurno(nombre, telefono, fecha, hora, estado, especialidad);
}

function descargarComprobanteTurno(nombre, telefono, fecha, hora, estado, especialidad) {
    var canvas = document.createElement('canvas');
    var ctx = canvas.getContext('2d');
    var ancho = 900;
    var alto = 760;
    canvas.width = ancho;
    canvas.height = alto;

    // Fondo y tarjeta con el estilo visual del comprobante.
    ctx.fillStyle = '#eef5e5';
    ctx.fillRect(0, 0, ancho, alto);
    ctx.fillStyle = '#ffffff';
    ctx.roundRect(55, 45, ancho - 110, alto - 90, 22);
    ctx.fill();
    ctx.fillStyle = '#98c544';
    ctx.fillRect(55, 45, ancho - 110, 12);

    var logo = new Image();
    logo.onload = function() {
        var logoAlto = 82;
        var logoAncho = logo.width * logoAlto / logo.height;
        ctx.drawImage(logo, (ancho - logoAncho) / 2, 82, logoAncho, logoAlto);
        dibujarDatosComprobante(ctx, canvas, nombre, telefono, fecha, hora, estado, especialidad);
    };
    logo.onerror = function() {
        ctx.fillStyle = '#0d1b2a';
        ctx.font = '700 34px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('TECNOMEDIC', ancho / 2, 135);
        dibujarDatosComprobante(ctx, canvas, nombre, telefono, fecha, hora, estado, especialidad);
    };
    logo.src = '<?= $base ?>/static/img/tecno-logo.jpeg';
}

function dibujarDatosComprobante(ctx, canvas, nombre, telefono, fecha, hora, estado, especialidad) {
    var x = 110;
    ctx.textAlign = 'left';
    ctx.fillStyle = '#64748b';
    ctx.font = '500 18px Arial';
    ctx.fillText('COMPROBANTE DE TURNO', x, 205);
    ctx.fillStyle = '#98c544';
    ctx.fillRect(x, 220, canvas.width - 220, 3);

    var datos = [
        ['PACIENTE', nombre],
        ['TELÉFONO', telefono],
        ['FECHA', fecha],
        ['HORA', hora],
        ['ESPECIALIDAD', especialidad],
        ['ESTADO', estado]
    ];
    datos.forEach(function(dato, i) {
        var columna = i % 2;
        var fila = Math.floor(i / 2);
        var px = x + columna * 350;
        var py = 275 + fila * 88;
        ctx.fillStyle = '#94a3b8';
        ctx.font = '700 13px Arial';
        ctx.fillText(dato[0], px, py);
        ctx.fillStyle = '#0d1b2a';
        ctx.font = '500 21px Arial';
        ctx.fillText(String(dato[1] || '-'), px, py + 30);
    });

    ctx.fillStyle = '#64748b';
    ctx.font = '16px Arial';
    ctx.textAlign = 'center';
    ctx.fillText('Presentar este comprobante · TECNOMEDIC · (3794) 34-9278', canvas.width / 2, 680);

    var enlace = document.createElement('a');
    enlace.download = 'comprobante-turno-' + nombre.replace(/[^a-z0-9]+/gi, '-').toLowerCase() + '.png';
    enlace.href = canvas.toDataURL('image/png');
    enlace.click();
}

function printSheet() {
    document.getElementById('tableView').classList.add('active');
    window.print();
}

// ── Calendario ────────────────────────────────────────────────
var MES = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];
var calDate = new Date();

function parseFecha(f) {
    if (!f) return null;
    if (f.includes('/')) {
        var p = f.split('/');
        return p.length === 3 ? new Date(+p[2], +p[1] - 1, +p[0]) : null;
    }
    if (f.includes('-')) {
        var p = f.split('-');
        return p[0].length === 4 ?
            new Date(+p[0], +p[1] - 1, +p[2]) :
            new Date(+p[2], +p[1] - 1, +p[0]);
    }
    return null;
}

function renderCalendar() {
    var yr = calDate.getFullYear(),
        mo = calDate.getMonth();
    document.getElementById('calMonthLabel').textContent = MES[mo] + ' ' + yr;
    var today = new Date();
    var firstDay = new Date(yr, mo, 1).getDay();
    var daysInM = new Date(yr, mo + 1, 0).getDate();
    var map = {};
    TURNOS.forEach(function(t) {
        var d = parseFecha(t.fecha);
        if (!d || d.getFullYear() !== yr || d.getMonth() !== mo) return;
        var k = d.getDate();
        if (!map[k]) map[k] = [];
        map[k].push(t);
    });
    var html = '';
    for (var i = 0; i < firstDay; i++) html += '<div class="cal-day empty"></div>';
    for (var day = 1; day <= daysInM; day++) {
        var turns = map[day] || [];
        var isToday = today.getFullYear() === yr && today.getMonth() === mo && today.getDate() === day;
        var cls = 'cal-day' + (isToday ? ' today' : '') + (turns.length ? ' has-turns' : '');
        var chips = '';
        turns.slice(0, 3).forEach(function(t) {
            var s = t.estado === 'Confirmado' ? 'confirmed' : 'pending';
            chips += '<span class="cal-turn-chip ' + s + '">' + t.hora + ' ' + t.nombre.split(' ')[0] +
                '</span>';
        });
        if (turns.length > 3) chips += '<div class="cal-more">+' + (turns.length - 3) + ' más</div>';
        var oc = turns.length ? 'onclick="openDay(' + day + ',' + mo + ',' + yr + ')"' : '';
        html += '<div class="' + cls + '" ' + oc + '><div class="cal-day-num">' + day + '</div>' + chips + '</div>';
    }
    document.getElementById('calDays').innerHTML = html;
}

function changeMonth(d) {
    calDate.setMonth(calDate.getMonth() + d);
    renderCalendar();
}

function openDay(day, mo, yr) {
    var turns = TURNOS.filter(function(t) {
        var d = parseFecha(t.fecha);
        return d && d.getDate() === day && d.getMonth() === mo && d.getFullYear() === yr;
    });
    document.getElementById('modalTitle').textContent = day + ' de ' + MES[mo] + ' ' + yr;
    var html = '';
    if (!turns.length) html = '<p style="color:var(--muted);font-size:13px;">Sin turnos este día.</p>';
    turns.forEach(function(t) {
        var s = t.estado === 'Confirmado' ? 'confirmed' : 'pending';
        var ico = t.estado === 'Confirmado' ? '✅' : '⏳';
        html += '<div class="modal-turn">' +
            '<div class="modal-turn-name">' + ico + ' ' + t.nombre + '</div>' +
            '<div class="modal-turn-meta">' +
            '<span>🕐 ' + t.hora + '</span>' +
            '<span>📱 ' + t.telefono + '</span>' +
            '<span class="badge ' + s + '" style="font-size:11px;padding:2px 8px;">' + t.estado +
            '</span>' +
            '</div></div>';
    });
    document.getElementById('modalBody').innerHTML = html;
    document.getElementById('modal').classList.add('open');
}

function closeModalBg(e) {
    if (e.target === document.getElementById('modal'))
        document.getElementById('modal').classList.remove('open');
}

function colorearSelect(sel) {
    sel.classList.remove('estado-pendiente', 'estado-confirmado', 'estado-cancelado');
    var v = sel.value;
    if (v === 'Pendiente') sel.classList.add('estado-pendiente');
    if (v === 'Confirmado') sel.classList.add('estado-confirmado');
    if (v === 'Cancelado') sel.classList.add('estado-cancelado');
}
document.querySelectorAll('.select-estado').forEach(function(sel) {
    colorearSelect(sel);
    sel.addEventListener('change', function() {
        colorearSelect(this);
    });
});

// ── Notificación de estado ────────────────────────────────────
// function mostrarNotificando(formulario) {
//     if (formulario.dataset.enviando === '1') return false;

//     var boton = formulario.querySelector('button[type="submit"]');
//     var estado = document.getElementById('estado-' + formulario.id.replace('form-estado-', ''));
//     var oculto = formulario.querySelector('input[name="estado"]');
//     if (estado && oculto) oculto.value = estado.value;

//     // El botón queda bloqueado hasta que termina la petición y el panel vuelve
//     // con guardado=1. Esto evita notificaciones duplicadas por doble clic.
//     formulario.dataset.enviando = '1';
//     if (boton) {
//         boton.disabled = true;
//         boton.setAttribute('aria-busy', 'true');
//     }

//     // Igual que toastEnviando() del webmail: se inserta antes del fetch para
//     // que el navegador muestre una respuesta visual inmediata.
//     var indicador = document.createElement('div');
//     indicador.className = 'notificando-toast';
//     indicador.setAttribute('role', 'status');
//     indicador.setAttribute('aria-live', 'polite');
//     indicador.innerHTML = '<span class="notificando-label">Notificando...</span>' +
//         '<span class="notificando-progress"><i></i></span>';
//     document.body.appendChild(indicador);

//     var inicio = Date.now();
//     var datos = new FormData(formulario);
//     var destino = formulario.getAttribute('action');

//     // Dos requestAnimationFrame garantizan que el toast se pinte antes del fetch.
//     requestAnimationFrame(function() {
//         requestAnimationFrame(function() {
//             fetch(destino, {
//                 method: 'POST',
//                 body: datos,
//                 credentials: 'same-origin',
//                 redirect: 'follow'
//             }).then(function(respuesta) {
//                 if (!respuesta.ok) throw new Error('HTTP ' + respuesta.status);
//                 var restante = Math.max(0, 700 - (Date.now() - inicio));
//                 return new Promise(function(resolve) {
//                     setTimeout(function() {
//                         resolve(respuesta.url || destino);
//                     }, restante);
//                 });
//             }).then(function(urlFinal) {
//                 window.location.assign(urlFinal);
//             }).catch(function(error) {
//                 console.error('Error al guardar y notificar:', error);
//                 if (indicador.parentNode) indicador.parentNode.removeChild(indicador);
//                 formulario.dataset.enviando = '0';
//                 if (boton) {
//                     boton.disabled = false;
//                     boton.removeAttribute('aria-busy');
//                 }
//                 var errorToast = document.getElementById('toast-error');
//                 errorToast.textContent =
//                     '⚠️ No se pudo guardar ni notificar. Intentá nuevamente.';
//                 errorToast.style.display = 'block';
//                 setTimeout(function() {
//                     errorToast.style.display = 'none';
//                 }, 4000);
//             });
//         });
//     });

//     return false;

//     // var inicio = Date.now();
//     // var datos = new FormData(formulario);
//     // var destino = formulario.getAttribute('action');

//     // // Se usa fetch como en sendCompose(): así el toast puede pintarse mientras
//     // // el servidor guarda el turno y envía email/WhatsApp.
//     // fetch(destino, {
//     //     method: 'POST',
//     //     body: datos,
//     //     credentials: 'same-origin',
//     //     redirect: 'follow'
//     // }).then(function(respuesta) {
//     //     if (!respuesta.ok) throw new Error('HTTP ' + respuesta.status);
//     //     var restante = Math.max(0, 700 - (Date.now() - inicio));
//     //     return new Promise(function(resolve) {
//     //         window.setTimeout(function() {
//     //             resolve(respuesta.url || destino);
//     //         }, restante);
//     //     });
//     // }).then(function(urlFinal) {
//     //     // El backend redirige a index.php?guardado=1; navegamos a esa URL para
//     //     // que se muestre el toast de confirmación en el centro.
//     //     window.location.assign(urlFinal);
//     // }).catch(function(error) {
//     //     console.error('Error al guardar y notificar:', error);
//     //     if (indicador.parentNode) indicador.parentNode.removeChild(indicador);
//     //     formulario.dataset.enviando = '0';
//     //     if (boton) {
//     //         boton.disabled = false;
//     //         boton.removeAttribute('aria-busy');
//     //     }
//     //     var errorToast = document.getElementById('toast-error');
//     //     errorToast.textContent = '⚠️ No se pudo guardar ni notificar. Intentá nuevamente.';
//     //     errorToast.style.display = 'block';
//     //     window.setTimeout(function() {
//     //         errorToast.style.display = 'none';
//     //     }, 4000);
//     // });

//     // // Es fundamental devolver false: si se devuelve la Promise, el navegador
//     // // ejecuta además el envío normal del formulario y cancela el flujo visual.
//     // return false;
// }

function mostrarIndicadorNotificando() {
    var indicador = document.getElementById('notificando-overlay');
    if (!indicador) return;
    indicador.setAttribute('aria-hidden', 'false');
    indicador.style.display = 'flex';
    indicador.classList.add('show');
    document.body.classList.add('notificando-activo');
}

function mostrarNotificando(formulario) {
    if (!formulario || formulario.dataset.enviando === '1') return false;
    formulario.dataset.enviando = '1';

    var boton = formulario.querySelector('button[type="submit"]');
    var selector = document.getElementById('estado-' + formulario.id.replace('form-estado-', ''));
    var oculto = formulario.querySelector('input[name="estado"]');
    if (selector && oculto) oculto.value = selector.value;

    var datos = new FormData(formulario);
    var destino = formulario.getAttribute('action');
    if (boton) {
        boton.disabled = true;
        boton.setAttribute('aria-busy', 'true');
    }

    // El indicador ya se mostró en el click del botón; lo recuperamos para
    // mantenerlo visible durante el envío.
    var toast = document.getElementById('notificando-overlay');
    if (!toast) return false;
    mostrarIndicadorNotificando();

    // Devolver false cancela el envío tradicional. La operación asíncrona se
    // ejecuta en una IIFE para conservar el mismo flujo que sendCompose().
    (async function() {
        try {
            // Le damos al navegador una oportunidad real de pintar el toast
            // antes de que empiece la petición y pueda bloquear la pantalla.
            await new Promise(function(resolve) {
                requestAnimationFrame(function() {
                    requestAnimationFrame(resolve);
                });
            });

            var inicio = Date.now();
            var respuesta = await fetch(destino, {
                method: 'POST',
                body: datos,
                credentials: 'same-origin',
                redirect: 'follow'
            });
            if (!respuesta.ok) throw new Error('HTTP ' + respuesta.status);

            // Mantenerlo visible al menos dos segundos evita que una respuesta
            // rápida lo reemplace directamente por "Guardado exitosamente".
            var restante = Math.max(0, 2000 - (Date.now() - inicio));
            if (restante) {
                await new Promise(function(resolve) { setTimeout(resolve, restante); });
            }

            window.location.assign(respuesta.url || destino);
        } catch (error) {
            console.error('Error al guardar y notificar:', error);
            toast.classList.remove('show');
            toast.setAttribute('aria-hidden', 'true');
            toast.style.display = 'none';
            document.body.classList.remove('notificando-activo');
            formulario.dataset.enviando = '0';
            if (boton) {
                boton.disabled = false;
                boton.removeAttribute('aria-busy');
            }
            var errorToast = document.getElementById('toast-error');
            errorToast.textContent = '⚠️ No se pudo guardar ni notificar. Intentá nuevamente.';
            errorToast.style.display = 'block';
            setTimeout(function() { errorToast.style.display = 'none'; }, 4000);
        }
    }());

    return false;
}
// ── Refrescar tabla de turnos ────────────────────────────────
function refrescarTurnos() {
    var btn = document.getElementById('btnRefrescar');
    if (btn) {
        btn.classList.add('spinning');
        btn.disabled = true;
    }
    window.location.reload();
}

(function() {
    if (new URLSearchParams(window.location.search).get('guardado') === '1') {
        var t = document.getElementById('toast-ok');
        t.classList.add('show');
        setTimeout(function() {
            t.classList.remove('show');
        }, 3000);
        history.replaceState({}, '', window.location.pathname);
    }
    var err = new URLSearchParams(window.location.search).get('error');
    if (err) {
        var mensajes = {
            'sin_lugar': '⚠️ No se pudo modificar: ese horario ya no tiene lugares disponibles.',
            'horario_invalido': '⚠️ No se pudo modificar: horario inválido.',
            'fecha_invalida': '⚠️ No se pudo modificar: la fecha ingresada no es válida.'
        };
        var te = document.getElementById('toast-error');
        te.textContent = mensajes[err] || '⚠️ No se pudo guardar el cambio.';
        te.style.display = 'block';
        setTimeout(function() {
            te.style.display = 'none';
        }, 4000);
        history.replaceState({}, '', window.location.pathname);
    }
})


();
</script>

<?php require __DIR__ . '/../includes/portal_footer.php'; ?>