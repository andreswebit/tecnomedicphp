<?php
require_once __DIR__ . '/../includes/whatsapp.php';

$ok = enviar_whatsapp('5493794776048', 'Prueba de TecnoMedic, si te llega esto el envio anda');

echo $ok ? 'ENVIO OK' : 'ENVIO FALLO - Mira bot/debug.log';