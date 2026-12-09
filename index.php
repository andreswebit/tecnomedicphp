<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/includes/db.php';
// require_once __DIR__ . '/tienda/ortopedia.php';
require_once __DIR__ . '/includes/db_config.php';

// $categorias_tienda = get_categorias();
$base = BASE_URL;

// Config general (tm_config)
$site_logo_path = @config_get('site_logo_path') ?: '';

$logo_nav_src = $site_logo_path
    ? ($base . $site_logo_path)
    : ($base . '/static/img/tecno-logoSF.png');

$logo_footer_src = $site_logo_path
    ? ($base . $site_logo_path)
    : ($base . '/static/img/logos/Logotipo - foto perfil - sin fondo.png');

$contact_telefono = @config_get('contact_telefono') ?: '(3794) 34-9278';
$contact_direccion = @config_get('contact_direccion') ?: 'C. Pellegrini 799, Corrientes';
$contact_horarios = @config_get('contact_horarios') ?: 'Lun–Vie 8:00–18:00 · Sáb 9:00–13:00';

$contact_whatsapp_number = @config_get('contact_whatsapp_number') ?: '5493794349278';
$wa_url = 'https://wa.me/' . preg_replace('/[^0-9]/', '', (string)$contact_whatsapp_number);

$social_instagram_url = @config_get('social_instagram_url') ?: '<?= htmlspecialchars($social_instagram_url) ?>';
$social_facebook_url = @config_get('social_facebook_url') ?: '<?= htmlspecialchars($social_facebook_url) ?>';

// tel: heurística simple (asume +54 si no viene con 54)
$tel_digits = preg_replace('/[^0-9]/', '', (string)$contact_telefono);
$tel_plus = (strpos((string)$tel_digits, '54') === 0) ? ('+' . $tel_digits) : ('+54' . $tel_digits);
$tel_href = 'tel:' . $tel_plus;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="<?= b('/static/img/favicon.ico') ?>" type="image/x-icon" />
    <title>TECNOMEDIC | Centro Médico Hiperbárico – Corrientes</title>
    <meta name="description"
        content="Centro especializado en oxigenoterapia hiperbárica, tratamiento de heridas complejas, nutrición deportiva y productos ortopédicos en Corrientes, Argentina." />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter+Tight:wght@400;500;600;700&family=Poppins:wght@600;700;800;900&family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="<?= $base ?>/static/home.css" />
    <link rel="stylesheet" href="<?= $base ?>/static/areas.css" />
    <link rel="stylesheet" href="<?= $base ?>/static/tienda.css" />
</head>

<body class="home-v2">
    <?php include __DIR__ . '/includes/loader.php'; ?>
    <!-- NAVBAR -->
    <nav class="navbar" id="navbar">
        <div class="nb-brand">
            <a href="<?= $base ?>/">
                <img class="nb-logo" src="<?= htmlspecialchars($logo_nav_src) ?>" alt="TECNOMEDIC"
                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex';" />

            </a>
        </div>

        <div class="nb-links">
            <a href="#areas">Áreas</a>
            <a href="<?= $base ?>/tienda/ortopedia.php">Tienda</a>
            <a href="#equipo">Nosotros</a>
            <a href="<?= $base ?>/contacto.php">Contacto</a>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <a href="<?= $base ?>/login.php" class="btn btn-dark"
                style="border-radius:8px;padding:7px 10px;font-size:11px;">
                <i class="fa-regular fa-user"></i> Mi Portal
            </a>
            <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
        </div>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <button class="mobile-close" id="mobileClose"><i class="fa-solid fa-xmark"></i></button>
        <span class="mobile-close-hint"><span></span>Cerrar</span>
        <a href="#areas" onclick="closeMobile()">Áreas</a>
        <a href="<?= $base ?>/tienda/" onclick="closeMobile()">Tienda</a>
        <a href="#equipo" onclick="closeMobile()">Nosotros</a>
        <a href="<?= $base ?>/contacto.php" onclick="closeMobile()">Contacto</a>
        <a href="<?= $base ?>/login.php" class="btn btn-green" style="font-size:17px;margin-top:8px;">
            <i class="fa-regular fa-user"></i> Mi Portal
        </a>
        <a href="<?= $base ?>/turnos.php" class="btn btn-green" style="font-size:17px;margin-top:8px;">
            <i class="fa-regular fa-calendar-check"></i> Reservar Turno
        </a>
        <div class="mobile-swipe-hint"><span></span>
            <p>Tocá afuera para cerrar</p>
        </div>
    </div>

    <!-- HERO -->
    <section id="inicio">
        <?php
require_once __DIR__ . '/includes/db_config.php';

$hero_video_path = @config_get('hero_video_path') ?: '';
$hero_video_src = '';

$hero_video_local_ok = false;
if ($hero_video_path) {
    $local = __DIR__ . '/' . ltrim($hero_video_path, '/');
    $hero_video_local_ok = is_file($local) && is_readable($local);
}

if ($hero_video_local_ok) {
    $hero_video_src = $base . $hero_video_path;
} else {
    // Fallback local fijo
    $hero_video_src = $base . '/static/video/sede.mp4';
}
?>
        <div class="hero-yt-bg">
            <video autoplay muted loop playsinline preload="auto" src="<?= htmlspecialchars($hero_video_src) ?>"
                style="border: none; pointer-events: none;"></video>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>
        <div class="container">
            <div class="hero-content">
                <!-- <div class="hero-badge"><i class="fa-solid fa-circle-check"></i> Innovación tecnológica aplicada</div> -->
                <h1 class="hero-title">Experiencia y<br><span class="accent">Compromiso</span><br>al Servicio de la
                    Salud</h1>
                <p class="hero-desc">En TecnoMedic trabajamos para acercar soluciones orientadas a mejorar la calidad de
                    vida de las personas integrando servicios profesionales, equipamiento médico e insumos
                    especializados para la salud.</p>

                <div class="hero-btns">
                    <a href="<?= $base ?>/turnos.php" class="btn btn-green"><i class="fa-regular fa-calendar-check"></i>
                        Reservar turno</a>
                    <a href="#areas" class="btn btn-outline">Conocer nuestras áreas <i
                            class="fa-solid fa-grid-2"></i></a>
                </div>
                <!-- <div class="hero-stats">
                    <div>
                        <div class="stat-num">+5000</div>
                        <div class="stat-lbl">Pacientes tratados</div>
                    </div>
                    <div>
                        <div class="stat-num">+25</div>
                        <div class="stat-lbl">Años de experiencia</div>
                    </div>
                    <div>
                        <div class="stat-num">Equipamiento</div>
                        <div class="stat-lbl">De última generación<i class="ion-volume-high"></i></div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>

    <!-- CIFRAS -->
    <section class="stats-band" aria-label="TecnoMedic en cifras">
        <div class="container stats-band-inner">
            <div>
                <div class="stat-num">+5000</div>
                <div class="stat-lbl">Pacientes tratados</div>
            </div>
            <div>
                <div class="stat-num">+25</div>
                <div class="stat-lbl">Años de experiencia</div>
            </div>
            <div>
                <div class="stat-num">Equipamiento</div>
                <div class="stat-lbl">De última generación</div>
            </div>
        </div>
    </section>

    <!-- STRIP -->
    <section class="strip-section">

        <div class="strip" aria-hidden="true">
            <div class="strip-inner">
                <span>Oxigenoterapia Hiperbárica</span><i class="fa-solid fa-diamond"></i>
                <span>Tratamiento Pie Diabético</span><i class="fa-solid fa-diamond"></i>
                <span>Nutrición Deportiva</span><i class="fa-solid fa-diamond"></i>
                <span>Cuidado de Heridas</span><i class="fa-solid fa-diamond"></i>
                <span>Audífonos Digitales</span><i class="fa-solid fa-diamond"></i>
                <span>Sillas de Ruedas</span><i class="fa-solid fa-diamond"></i>
                <span>Revitalair 430</span><i class="fa-solid fa-diamond"></i>
                <span>Oxigenoterapia Hiperbárica</span><i class="fa-solid fa-diamond"></i>
                <span>Tratamiento Pie Diabético</span><i class="fa-solid fa-diamond"></i>
                <span>Nutrición Deportiva</span><i class="fa-solid fa-diamond"></i>
                <span>Cuidado de Heridas</span><i class="fa-solid fa-diamond"></i>
                <span>Audífonos Digitales</span><i class="fa-solid fa-diamond"></i>
                <span>Revitalair 430</span><i class="fa-solid fa-diamond"></i>
            </div>
        </div>
    </section>

    <?php
require_once __DIR__ . '/includes/db_novedades.php';
require_once __DIR__ . '/includes/db_testimonios.php';
require_once __DIR__ . '/includes/db_portal.php';
$novedades_carousel = [];
try {
    $novedades_carousel = novedades_listar('tarjeta', true);
    $novedades_carousel = array_slice($novedades_carousel, 0, 8); // Máximo 8 slides (los puntos del carrusel se generan solos)
} catch (Throwable $e) { /* BD sin tablas todavía → fallback hardcoded */ }
?>
    <!-- NOVEDADES CAROUSEL -->
    <section id="novedades">
        <div class="ncar-progress">
            <div class="ncar-bar" id="ncarBar"></div>
        </div>
        <div class="ncar-wrap">
            <div class="ncar-track" id="ncarTrack">

                <?php if (empty($novedades_carousel)): ?>
                <!-- Fallback if no novedades in DB -->
                <div class="ncar-slide">
                    <div class="ncar-text">
                        <span class="ncar-tag"><i class="fa-brands fa-facebook"></i>&nbsp; Reel TECNOMEDIC</span>
                        <h2 class="ncar-title">OXIGENOTERAPIA<br>HIPERBÁRICA</h2>
                        <p class="ncar-excerpt">La Cámara Hiperbárica Revitalair 430 es la tecnología más avanzada para
                            el tratamiento integral de heridas, pie diabético y recuperación deportiva.<br><br>Es un
                            tratamiento no invasivo en el que la persona respira oxígeno al 100% dentro de una cámara
                            presurizada.</p>
                        <ul class="ncar-list">
                            <li><i class="fa-solid fa-circle-check"></i> Tecnología FDA aprobada — Revitalair 430</li>
                            <li><i class="fa-solid fa-circle-check"></i> Sesiones de 60 a 90 min, sin dolor</li>
                            <li><i class="fa-solid fa-circle-check"></i> Resultados visibles desde las primeras sesiones
                            </li>
                        </ul>
                        <a href="<?= $base ?>/turnos.php" class="btn btn-green" style="width:fit-content;"><i
                                class="fa-regular fa-calendar-check"></i> Contactar</a>
                    </div>
                    <div class="ncar-visual">
                        <video controls autoplay muted loop src="<?= $base ?>/static/video/sede.mp4"
                            title="Cámara Hiperbárica"></video>
                        <div class="ncar-badge">
                            <div class="ncar-badge-logo"><img
                                    src="<?= $base ?>/static/img/logos/Logotipo - foto perfil - sin fondo.png"
                                    alt="Logo" /></div>
                            <div>
                                <div class="ncar-badge-name">Tecnomedic Salud</div>
                                <div class="ncar-badge-sub">Centro Hiperbárico · Corrientes</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ncar-slide">
                    <div class="ncar-text">
                        <span class="ncar-tag"><i class="fa-solid fa-star-of-life"></i>&nbsp; Tratamiento</span>
                        <h2 class="ncar-title">PIE<br>DIABÉTICO</h2>
                        <p class="ncar-excerpt">Las complicaciones del pie diabético son una de las principales causas
                            de hospitalización en personas con diabetes. En TECNOMEDIC abordamos el tratamiento integral
                            con oxigenoterapia hiperbárica, curación avanzada y seguimiento médico continuo.</p>
                        <ul class="ncar-list">
                            <li><i class="fa-solid fa-circle-check"></i> Evaluación especializada de heridas y escaras
                            </li>
                            <li><i class="fa-solid fa-circle-check"></i> OHB para acelerar la cicatrización</li>
                            <li><i class="fa-solid fa-circle-check"></i> Equipo médico multidisciplinario</li>
                        </ul>
                        <a href="<?= $base ?>/turnos.php" class="btn btn-bg" style="width:fit-content;"><i
                                class="fa-regular fa-calendar"></i> Contactar</a>
                    </div>
                    <div class="ncar-visual">
                        <video controls autoplay muted loop src="<?= $base ?>/static/video/PieDiabetico.mp4"></video>
                        <div class="ncar-badge">
                            <div class="ncar-badge-logo"><img
                                    src="<?= $base ?>/static/img/logos/Logotipo - foto perfil - sin fondo.png"
                                    alt="Logo" /></div>
                            <div>
                                <div class="ncar-badge-name">Tecnomedic Salud</div>
                                <div class="ncar-badge-sub">Centro Hiperbárico · Corrientes</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ncar-slide">
                    <div class="ncar-text">
                        <span class="ncar-tag"><i class="fa-brands fa-youtube" style="color:#ff0000;"></i>&nbsp; Video
                            educativo</span>
                        <h2 class="ncar-title">CICATRIZACIÓN<br>DE HERIDAS</h2>
                        <p class="ncar-excerpt">El oxígeno hiperbárico genera beneficios fisiológicos comprobados:
                            estimula la formación de vasos sanguíneos, la síntesis de colágeno y actúa sobre bacterias
                            resistentes.</p>
                        <ul class="ncar-list">
                            <li><i class="fa-solid fa-circle-check"></i> Escaras y úlceras por presión</li>
                            <li><i class="fa-solid fa-circle-check"></i> Heridas post-quirúrgicas y quemaduras</li>
                            <li><i class="fa-solid fa-circle-check"></i> Osteomielitis crónica</li>
                        </ul>
                        <a href="<?= $base ?>/turnos.php" class="btn btn-bg" style="width:fit-content;"><i
                                class="fa-regular fa-calendar"></i> Contactar</a>
                    </div>
                    <div class="ncar-visual">
                        <video controls autoplay muted loop src="<?= $base ?>/static/video/Heridas.mp4"></video>
                        <div class="ncar-badge">
                            <div class="ncar-badge-logo"><img
                                    src="<?= $base ?>/static/img/logos/Logotipo - foto perfil - sin fondo.png"
                                    alt="Logo" /></div>
                            <div>
                                <div class="ncar-badge-name">Tecnomedic Salud</div>
                                <div class="ncar-badge-sub">Centro Hiperbárico · Corrientes</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ncar-slide">
                    <div class="ncar-text">
                        <span class="ncar-tag"><i class="fa-solid fa-dumbbell"></i>&nbsp; Deporte</span>
                        <h2 class="ncar-title">RECUPERACIÓN<br>DEPORTIVA</h2>
                        <p class="ncar-excerpt">La oxigenoterapia hiperbárica es el aliado de los deportistas de alto
                            rendimiento. Reduce la inflamación, acelera la recuperación muscular y permite volver a la
                            actividad física hasta 3 semanas antes.</p>
                        <ul class="ncar-list">
                            <li><i class="fa-solid fa-circle-check"></i> Reducción de inflamación y dolor post-esfuerzo
                            </li>
                            <li><i class="fa-solid fa-circle-check"></i> Recuperación acelerada de desgarros y esguinces
                            </li>
                            <li><i class="fa-solid fa-circle-check"></i> Mejora del rendimiento y energía celular</li>
                        </ul>
                        <a href="<?= htmlspecialchars($wa_url) ?>" target="_blank" class="btn btn-bg"
                            style="width:fit-content;"><i class="fa-brands fa-whatsapp"></i> Consultar</a>
                    </div>
                    <div class="ncar-visual">
                        <img src="https://plus.unsplash.com/premium_photo-1664304770925-6f9a1386d7b9&q=80&w=1073&auto=format&fit=crop"
                            alt="Recuperación deportiva" loading="lazy" />
                        <div class="ncar-badge">
                            <div class="ncar-badge-logo"><img
                                    src="<?= $base ?>/static/img/logos/Logotipo - foto perfil - sin fondo.png"
                                    alt="Logo" /></div>
                            <div>
                                <div class="ncar-badge-name">Tecnomedic Salud</div>
                                <div class="ncar-badge-sub">Centro Hiperbárico · Corrientes</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ncar-slide">
                    <div class="ncar-text">
                        <span class="ncar-tag"><i class="fa-brands fa-youtube" style="color:#ff0000;"></i>&nbsp;
                            Video</span>
                        <h2 class="ncar-title">ASÍ ES UNA<br>SESIÓN EN<br>CÁMARA</h2>
                        <p class="ncar-excerpt">Cada sesión dura entre 60 y 90 minutos. El paciente descansa dentro de
                            la cámara respirando oxígeno puro al 100% a presión controlada. Es un tratamiento
                            completamente seguro, no invasivo y sin dolor.</p>
                        <ul class="ncar-list">
                            <li><i class="fa-solid fa-circle-check"></i> Ambiente cómodo y climatizado</li>
                            <li><i class="fa-solid fa-circle-check"></i> Monitoreo continuo del paciente</li>
                            <li><i class="fa-solid fa-circle-check"></i> Puede leer, escuchar música o descansar</li>
                        </ul>
                        <a href="<?= $base ?>/turnos.php" class="btn btn-bg" style="width:fit-content;"><i
                                class="fa-regular fa-calendar-check"></i> Empezar tratamiento</a>
                    </div>
                    <div class="ncar-visual">
                        <video src="<?= $base ?>/static/video/sesiones.mp4" controls autoplay muted loop
                            style="min-height:480px;"></video>
                        <div class="ncar-badge">
                            <div class="ncar-badge-logo"><img
                                    src="<?= $base ?>/static/img/logos/Logotipo - foto perfil - sin fondo.png"
                                    alt="Logo" /></div>
                            <div>
                                <div class="ncar-badge-name">Tecnomedic Salud</div>
                                <div class="ncar-badge-sub">Centro Hiperbárico · Corrientes</div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <?php $slide_num = 0; foreach ($novedades_carousel as $n): ?>
                <?php
                        $video_url = $n['video_url'] ?? '';
                        $has_video = !empty($video_url) && (str_contains($video_url, 'youtube.com') || str_contains($video_url, 'vimeo.com') || str_contains($video_url, '.mp4'));
                        $has_image = !empty($n['imagen']) && is_file(__DIR__ . '/' . $n['imagen']);
                        $payload = novedad_payload_decode((string)($n['contenido'] ?? ''));
                        $ncar_extracto = novedad_extracto($payload);
                        $ncar_list = $payload['ncar_list'] ?? [];
                        ?>
                <!-- SLIDE <?= $slide_num + 1 ?> -->
                <div class="ncar-slide">
                    <div class="ncar-text">
                        <span class="ncar-tag"><i class="fa-solid fa-circle"></i>&nbsp;
                            <?= htmlspecialchars(($n['categoria'] ?? '') !== '' ? $n['categoria'] : 'Novedad') ?></span>
                        <h2 class="ncar-title"><?= htmlspecialchars($n['titulo']) ?></h2>
                        <?php if ($ncar_extracto !== ''): ?>
                        <p class="ncar-excerpt">
                            <?= nl2br(htmlspecialchars(mb_substr(strip_tags($ncar_extracto), 0, 240))) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($ncar_list)): ?>
                        <ul class="ncar-list">
                            <?php foreach ($ncar_list as $item): ?>
                            <li><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars((string)$item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php else: ?>
                        <?php if (!empty($n['video_url']) || !empty($n['imagen'])): ?>
                        <ul class="ncar-list">
                            <?php if (!empty($n['video_url'])): ?>
                            <li><i class="fa-solid fa-video"></i> Video incluido</li>
                            <?php endif; ?>
                            <?php if (!empty($n['imagen'])): ?>
                            <li><i class="fa-solid fa-image"></i> Imagen incluida</li>
                            <?php endif; ?>
                        </ul>
                        <?php endif; ?>
                        <?php endif; ?>
                        <a href="<?= $base ?>/turnos.php" class="btn btn-bg" style="width:fit-content;"><i
                                class="fa-regular fa-calendar-check"></i> Contactar</a>
                    </div>
                    <div class="ncar-visual">
                        <?php if ($has_video): ?>
                        <video controls autoplay muted loop src="<?= b('/' . $video_url) ?>"
                            title="<?= htmlspecialchars($n['titulo']) ?>"></video>
                        <?php elseif ($has_image): ?>
                        <img src="<?= b('/' . $n['imagen']) ?>" alt="<?= htmlspecialchars($n['titulo']) ?>"
                            loading="lazy" />
                        <?php else: ?>
                        <div style="background:#f8fafc;padding:20px;text-align:center;border-radius:8px;color:#64748b;">
                            <i class="fa-solid fa-file"></i><br>
                            Contenido multimedia
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($n['video_url']) || !empty($n['imagen'])): ?>
                        <div class="ncar-badge">
                            <div class="ncar-badge-logo"><img
                                    src="<?= $base ?>/static/img/logos/Logotipo - foto perfil - sin fondo.png"
                                    alt="Logo" /></div>
                            <div>
                                <div class="ncar-badge-name">Tecnomedic Salud</div>
                                <div class="ncar-badge-sub">Centro Hiperbárico · Corrientes</div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php $slide_num++; endforeach; ?>
                <?php endif; ?>

            </div>
        </div>
        <div class="ncar-controls">
            <button class="ncar-btn" id="ncarPrev"><i class="fa-solid fa-chevron-left"></i></button>
            <div class="ncar-dots" id="ncarDots"></div>
            <div class="ncar-counter" id="ncarCounter"></div>
            <button class="ncar-btn" id="ncarNext"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </section>

    <!-- NUESTRAS ÁREAS -->
    <section id="areas">
        <div class="container">
            <div class="section-label">Nuestras Áreas</div>
            <h2
                style="font-family:var(--font-display);font-weight:900;text-transform:uppercase;font-size:clamp(36px,5vw,54px);color:var(--navy);line-height:1.02;">
                SOLUCIONES INTEGRALES<br>PARA CADA NECESIDAD</h2>
            <div class="areas-grid">
                <!-- AUDIOLOGÍA -->
                <a class="area-card area-card--teal" href="<?= $base ?>/areas/audiologia.php">
                    <div class="ac-mark" aria-hidden="true"><img src="<?= $base ?>/static/img/areas/fondoareagris.png"
                            alt="" loading="lazy"></div>
                    <div class="ac-box">
                        <div class="ac-title"><i class="fa-solid fa-headphones" aria-hidden="true"></i> Audiología</div>
                        <p class="ac-desc">Diagnóstico, tratamiento y rehabilitación de la salud auditiva.</p>
                    </div>
                    <div class="ac-objs" aria-hidden="true">
                        <img src="<?= $base ?>/static/img/areas/audifono.png" alt="" loading="lazy">
                    </div>
                    <span class="ac-cta">Conocer más <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <!-- MEDICINA HIPERBÁRICA -->
                <a class="area-card area-card--navy" href="<?= $base ?>/areas/medicina-hiperbarica.php">
                    <div class="ac-mark" aria-hidden="true"><img src="<?= $base ?>/static/img/areas/fondoareagris.png"
                            alt="" loading="lazy"></div>
                    <div class="ac-box1">
                        <div class="ac-title"><i class="fa-solid fa-lungs" aria-hidden="true"></i> Medicina Hiperbárica
                        </div>
                        <p class="ac-desc">Oxigenoterapia hiperbárica con protocolos supervisados por profesionales.</p>
                    </div>
                    <div class="ac-objs" aria-hidden="true">
                        <img src="<?= $base ?>/static/img/areas/hiperbarica.png" alt="" loading="lazy">
                    </div>
                    <span class="ac-cta">Conocer más <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <!-- NUTRICIÓN -->
                <a class="area-card area-card--lima" href="<?= $base ?>/areas/nutricion.php">
                    <div class="ac-mark" aria-hidden="true"><img src="<?= $base ?>/static/img/areas/fondoareagris.png"
                            alt="" loading="lazy"></div>
                    <div class="ac-box2">
                        <div class="ac-title"><i class="fa-solid fa-apple-whole" aria-hidden="true"></i> Nutrición</div>
                        <p class="ac-desc">Nutrición clínica, funcional y deportiva con evaluación profesional.</p>
                    </div>
                    <div class="ac-objs" aria-hidden="true">
                        <img src="<?= $base ?>/static/img/areas/nutri2.png" alt="" loading="lazy">
                    </div>
                    <span class="ac-cta">Conocer más <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <!-- ORTOPEDIA Y REHABILITACIÓN -->
                <a class="area-card area-card--navy" href="<?= $base ?>/areas/ortopedia-rehabilitacion.php">
                    <div class="ac-mark" aria-hidden="true"><img src="<?= $base ?>/static/img/areas/fondoareagris.png"
                            alt="" loading="lazy"></div>
                    <div class="ac-box1">
                        <div class="ac-title"><i class="fa-solid fa-wheelchair" aria-hidden="true"></i> Ortopedia y
                            Rehabilitación</div>
                        <p class="ac-desc">Movilidad, recuperación funcional y soluciones adaptadas a cada necesidad.
                        </p>
                    </div>
                    <div class="ac-objs" aria-hidden="true">
                        <img src="<?= $base ?>/static/img/areas/silla.png" alt="" loading="lazy">
                    </div>
                    <span class="ac-cta">Conocer más <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <!-- EQUIPAMIENTO MÉDICO Y QUIRÚRGICO -->
                <a class="area-card area-card--lima" href="<?= $base ?>/areas/equipamiento-medico.php">
                    <div class="ac-mark" aria-hidden="true"><img src="<?= $base ?>/static/img/areas/fondoareagris.png"
                            alt="" loading="lazy"></div>
                    <div class="ac-box2">
                        <div class="ac-title"><i class="fa-solid fa-kit-medical" aria-hidden="true"></i> Equipamiento
                            Médico y Quirúrgico</div>
                        <p class="ac-desc">Equipamiento médico, quirúrgico y respiratorio para uso profesional y
                            domiciliario.</p>
                    </div>
                    <div class="ac-objs" aria-hidden="true">
                        <img src="<?= $base ?>/static/img/areas/insumos.png" alt="" loading="lazy">
                    </div>
                    <span class="ac-cta">Conocer más <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <!-- ALQUILER DE EQUIPAMIENTO -->
                <a class="area-card area-card--teal" href="<?= $base ?>/areas/alquiler-equipamiento.php">
                    <div class="ac-mark" aria-hidden="true"><img src="<?= $base ?>/static/img/areas/fondoareagris.png"
                            alt="" loading="lazy"></div>
                    <div class="ac-box">
                        <div class="ac-title"><i class="fa-solid fa-truck-medical" aria-hidden="true"></i> Alquiler de
                            Equipamiento</div>
                        <p class="ac-desc">Alquiler de equipamiento médico y tanques de oxígeno.</p>
                    </div>
                    <div class="ac-objs" aria-hidden="true">
                        <img src="<?= $base ?>/static/img/areas/oxigeno.png" alt="" loading="lazy">
                    </div>
                    <div class="ac-objs" aria-hidden="true">
                        <img src="<?= $base ?>/static/img/areas/camilla.png" alt="" loading="lazy">
                    </div>
                    <span class="ac-cta">Conocer más <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- CONVENIOS Y BENEFICIOS -->
    <section id="convenios" style="background:var(--area-navy);">
        <div class="container">
            <div class="section-label">Convenios y Beneficios</div>
            <h2
                style="font-family:var(--font-display);font-weight:900;text-transform:uppercase;font-size:clamp(30px,4vw,50px);color:var(--teal-dk);line-height:1.02;">
                TRABAJAMOS CON<br>TU OBRA SOCIAL</h2>
            <p style="text-align:justify;color:#64748b;max-width:600px;margin:16px auto 0;font-size:20px;">
                -> Tenemos convenio con las principales obras sociales y prepagas de la región para que accedas a
                nuestros
                servicios con mayor cobertura. Además contamos con descuentos especiales para pacientes particulares y
                deportistas.
            </p>
            <div class="convenios-grid">
                <?php foreach (['PAMI','IOSCOR','OSDE','ISSUNNE','Galeno','Medifé','OSECAC','OSPAT','OSSACRA'] as $convenio): ?>
                <div class="convenio-badge"><?= htmlspecialchars($convenio) ?></div>
                <?php endforeach; ?>
            </div>


            <!-- strip convenios -->
            <div class="strip strip-convenios-wrap" aria-hidden="true" style="margin-top:20px;">
                <div class="strip-convenios">
                    <span><img src="<?= $base ?>/static/img/convenios/SportClub.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/cardiologia.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/kenesiscap.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/arc.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/AU.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/cerkide.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>

                    <!-- Segunda copia para que la animación sea continua, como el strip principal. -->
                    <span><img src="<?= $base ?>/static/img/convenios/SportClub.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/cardiologia.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/kenesiscap.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/arc.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/AU.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                    <span><img src="<?= $base ?>/static/img/convenios/cerkide.png" alt=""></span><i
                        class="fa-solid fa-diamond"></i>
                </div>
            </div>


            <p style="text-align:center;color:var(--cream);font-size:18px;margin-top:20px;">
                ¿No ves tu obra social? <a href="<?= htmlspecialchars($wa_url) ?>" target="_blank"
                    style="color:var(--teal-dk);font-weight:600;">Consultanos por WhatsApp</a>, la mayoría cuenta con
                reintegro.
            </p>
        </div>
    </section>

    <!-- TESTIMONIOS -->
    <section id="testimonios" class="tm2-section" aria-labelledby="testimTitle">
        <div class="container">
            <div class="tm2-head">
                <div>
                    <div class="section-label">Lo que dicen nuestros pacientes</div>
                    <h2 class="sec-title" id="testimTitle">Testimonios <em>reales</em></h2>
                </div>
                <div class="nw-controls">
                    <button type="button" id="testimPrev" aria-label="Testimonio anterior"><i
                            class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                    <button type="button" id="testimNext" aria-label="Testimonio siguiente"><i
                            class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
                </div>
            </div>
            <?php
            $testimonios_home = [];
            try {
                $testimonios_home = array_filter(testimonios_listar(), fn($t) => $t['activo']);
                $testimonios_home = array_slice($testimonios_home, 0, 6); // Máximo 6 testimonios
            } catch (Throwable $e) { /* BD sin tablas todavía → fallback hardcoded */ }
            ?>
            <div class="tm2-track" id="testimTrack" tabindex="0" role="region" aria-label="Testimonios de pacientes">
                <?php
                $testimonio_media_url = static function (?string $ruta) use ($base): string {
                    $ruta = trim((string)$ruta);
                    if ($ruta === '') return '';
                    return preg_match('#^https?://#i', $ruta)
                        ? $ruta
                        : $base . '/' . ltrim($ruta, '/');
                };

                // Mezclar testimonios de la BD con los 4 hardcoded (fallback) si la BD está vacía
                $testim_default = [
                    [
                        'nombre'   => 'Susana',
                        'rol'      => 'Paciente de heridas complejas-pie diabético',
                        'texto'    => '"Mi herida no cerraba hace 2 años."',
                        'resultado'=> 'Con el asesoramiento adecuado y tratamiento, cicatrizó.',
                        'media_tipo' => 'imagen',
                        'media_url'  => 'https://plus.unsplash.com/premium_photo-1675808575868-8547c37c047c?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                    ],
                    [
                        'nombre'   => 'Luciano',
                        'rol'      => 'Paciente deportista',
                        'texto'    => '"Tenía dolores en la espalda, vine a recuperación muscular"',
                        'resultado'=> 'Con el tratamiento, sentí cambios en la segunda sesión.',
                        'media_tipo' => 'video',
                        'media_url'  => $base . '/static/video/deporte2.mp4',
                        'video_thumb'=> $base . '/static/video/deporte2.JPG',
                    ],
                    [
                        'nombre'   => 'Marilyn - Luciana - Alejandro',
                        'rol'      => 'Deportistas',
                        'texto'    => '"Me ayudaron en la recuperación y oxigenación"',
                        'resultado'=> 'La OHB aceleró la recuperación de mis atletas.',
                        'media_tipo' => 'video',
                        'media_url'  => $base . '/static/video/deporte1.mp4',
                        'video_thumb'=> $base . '/static/video/deporte1.JPG',
                    ],
                    [
                        'nombre'   => 'Marta',
                        'rol'      => 'Paciente hipoacúsica',
                        'texto'    => '"Ahora puedo escuchar a mis nietos jugar."',
                        'resultado'=> 'Volví a sentirme parte de la conversación.',
                        'media_tipo' => 'imagen',
                        'media_url'  => 'https://plus.unsplash.com/premium_photo-1726797723292-b2dc29e3dff2?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                    ],
                ];

                $testimonios_render = empty($testimonios_home) ? $testim_default : $testimonios_home;
                $i = 0;
                foreach ($testimonios_render as $t):
                    $i++;
                    $media_id = 'tmMedia' . $i;
                    $video_id = 'tmVideo' . $i;
                    $tipo = $t['media_tipo'] ?? 'imagen';
                ?>
                <div class="tm2-card">
                    <div class="testim-media" id="<?= $media_id ?>">
                        <?php if ($tipo === 'video'): ?>
                        <img class="tm-thumb"
                            src="<?= htmlspecialchars($testimonio_media_url($t['video_thumb'] ?? null)) ?>"
                            alt="<?= htmlspecialchars($t['nombre']) ?>" loading="lazy" />
                        <video class="tm-video" id="<?= $video_id ?>" controls playsinline preload="metadata">
                            <source src="<?= htmlspecialchars($testimonio_media_url($t['media_url'] ?? null)) ?>"
                                type="video/mp4" />
                        </video>
                        <div class="tm-play-btn" onclick="playTestimVideo('<?= $media_id ?>','<?= $video_id ?>')">
                            <div class="tm-play-icon"><i class="fa-solid fa-play"></i></div>
                        </div>
                        <div class="tm-video-badge"><i class="fa-solid fa-video"></i> Video</div>
                        <?php else: ?>
                        <img class="tm-thumb"
                            src="<?= htmlspecialchars($testimonio_media_url($t['media_url'] ?? null)) ?>"
                            alt="<?= htmlspecialchars($t['nombre']) ?>" loading="lazy" />
                        <?php endif; ?>
                    </div>
                    <div class="tm2-body">
                        <blockquote class="tm2-quote"><?= nl2br(htmlspecialchars($t['texto'])) ?></blockquote>
                        <?php if (!empty($t['resultado'])): ?>
                        <p class="tm2-result"><?= htmlspecialchars($t['resultado']) ?></p>
                        <?php endif; ?>
                        <div class="tm2-name"><?= htmlspecialchars($t['nombre']) ?></div>
                        <?php if (!empty($t['rol'])): ?>
                        <div class="tm2-role"><?= htmlspecialchars($t['rol']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="tm2-progress" aria-hidden="true"><span id="testimBar"></span></div>
        </div>
    </section>
    <!-- TURNOS CTA -->
    <section id="turnos">
        <div class="turnos-bg"></div>
        <div class="container">
            <div class="turnos-inner">
                <h2 class="turnos-title">AGENDA TU CONSULTA<br><span class="accent">HOY</span></h2>
                <p class="turnos-sub">Sistema de turnos online disponible 24/7 · Confirmación inmediata por WhatsApp</p>
                <div class="turnos-card">
                    <a href="<?= $base ?>/turnos.php" class="t-submit"
                        style="display:flex;align-items:center;justify-content:center;gap:10px;text-decoration:none;">
                        <i class="fa-regular fa-calendar-check"></i> RESERVAR TURNO AHORA &nbsp;→
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- EQUIPO -->
    <section id="equipo">
        <div class="container">
            <div class="equipo-header">
                <div class="section-label">Nuestro equipo médico</div>
                <h2 class="equipo-title">CONOCÉ A NUESTROS<br>ESPECIALISTAS</h2>
            </div>
            <div class="doctors-grid-wrap">
                <div class="doctors-grid">
                    <?php
                    $staff_home = [];
                    try { $staff_home = array_filter(staff_listar(), fn($s) => $s['activo']); } catch (Throwable $e) {}
                    if (empty($staff_home)):
                    ?>
                    <!-- Fallback: si no hay staff en BD, mostrar los hardcoded -->
                    <div class="doctor-card">
                        <div class="doctor-photo-wrap"><img src="<?= $base ?>/static/img/profesionales/dra unger.jpg"
                                alt="Dra. Carolina Unger" loading="lazy" />
                        </div>
                        <div class="doctor-name">Dra. Carolina Unger</div>
                        <div class="doctor-specialty">M.P 6637 · Médica Clínica-Diabetóloga</div>
                        <p class="doctor-desc">Especialista en cicatrización de heridas complejas, pie diabético y
                            escaras. Referente en oxigenoterapia hiperbárica y medicina regenerativa en Corrientes.
                            Miembro de AIACH y SAD</p>
                        <button class="doctor-plus" title="Ver más"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    <div class="doctor-card">
                        <div class="doctor-photo-wrap"><img src="<?= $base ?>/static/img/profesionales/dra repetto.JPG"
                                alt="Lic. Valentina Repetto" loading="lazy" /></div>
                        <div class="doctor-name">Lic. Valentina Repetto</div>
                        <div class="doctor-specialty">Fonoaudióloga</div>
                        <p class="doctor-desc">Especialista en fonoaudiología, estudios auditivos, selección y
                            acompañamiento en la adaptación a los audífonos digitales.</p>
                        <button class="doctor-plus" title="Ver más"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    <div class="doctor-card">
                        <div class="doctor-photo-wrap"><img src="<?= $base ?>/static/img/profesionales/dra repettoL.JPG"
                                alt="Lic. Luciana Repetto" loading="lazy" /></div>
                        <div class="doctor-name">Lic. Luciana Repetto</div>
                        <div class="doctor-specialty">Licenciada en Nutrición</div>
                        <p class="doctor-desc">Especialista en nutrición deportiva y clínica, planes personalizados de
                            nutrición, suplementación especializada y seguimiento continuo.</p>
                        <button class="doctor-plus" title="Ver más"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    <?php else: foreach ($staff_home as $s): ?>
                    <div class="doctor-card">
                        <div class="doctor-photo-wrap">
                            <?php if ($s['foto']): ?>
                            <img src="<?= b('/' . $s['foto']) ?>"
                                alt="<?= htmlspecialchars($s['apellido'] . ', ' . $s['nombre']) ?>" loading="lazy" />
                            <?php else: ?>
                            <div
                                style="background:#f8fafc;height:100%;display:flex;align-items:center;justify-content:center;color:#94a3b8;">
                                <i class="fa-solid fa-user-doctor" style="font-size:48px;"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="doctor-name"><?= htmlspecialchars($s['titulo'] ?? '') ?>
                            <?= htmlspecialchars($s['apellido'] . ', ' . $s['nombre']) ?></div>
                        <div class="doctor-specialty"><?= htmlspecialchars($s['especialidad'] ?? '-') ?></div>
                        <?php if (!empty($s['descripcion'])): ?>
                        <p class="doctor-desc">
                            <?= htmlspecialchars(substr($s['descripcion'], 0, 200)) ?><?= strlen($s['descripcion']) > 200 ? '...' : '' ?>
                        </p>
                        <?php endif; ?>
                        <?php if (!empty($s['instagram'])): ?>
                        <a href="https://instagram.com/<?= htmlspecialchars(ltrim($s['instagram'], '@')) ?>"
                            target="_blank" class="doctor-plus" title="Instagram"><i
                                class="fa-brands fa-instagram"></i></a>
                        <?php else: ?>
                        <button class="doctor-plus" title="Ver más"><i class="fa-solid fa-plus"></i></button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
            <div style="text-align:center;margin-top:44px;position:relative;z-index:1;">
                <a href="<?= htmlspecialchars($social_instagram_url) ?>" target="_blank" class="btn btn-dark"
                    style="display:inline-flex; background: linear-gradient(45deg,#f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);color:var(--cream);border-radius:12px;padding:14px 32px;font-size:15px;">
                    <i class="fa-brands fa-instagram"></i> Seguinos en Instagram
                </a>
            </div>
        </div>
    </section>

    <!-- TIENDA VIRTUAL (vidriera de destacados) -->

    <section id="tienda-virtual">
        <div class="container" style="margin-top: 0px;">
            <div class="section-label">Tienda Virtual</div>
            <h2
                style="font-family:var(--font-display);font-weight:900;text-transform:uppercase;font-size:clamp(30px,4vw,44px);color:var(--navy);line-height:1.02;">
                PRODUCTOS<br>DESTACADOS</h2>
            <div class="tienda-grid">
                <?php                 
                require_once __DIR__ . '/includes/tienda_ui/bootstrap.php';
                $ui = __DIR__ . '/includes/tienda_ui/';
                require $ui . 'destacados_home.php';
            ?>
            </div>
    </section>

    <!-- /////////////////////////////////////////////////////////////////// -->
    <!-- ARTÍCULOS / ÚLTIMAS NOTICIAS -->



    <section id="articulos" class="art-scroll">
        <div class="art-sticky">
            <div class="art-table" id="artTable"></div>
            <div class="container">
                <div class="art-header">
                    <div>
                        <div class="section-label">Publicaciones &amp; Novedades</div>
                        <h2
                            style="font-family:var(--font-display);font-weight:900;text-transform:uppercase;font-size:clamp(28px,4vw,44px);color:var(--navy);">
                            ÚLTIMAS NOTICIAS</h2>
                    </div>
                    <a href="<?= htmlspecialchars($social_instagram_url) ?>" target="_blank" class="btn btn-green"
                        style="padding:10px 20px;font-size:14px;">
                        <i class="fa-brands fa-instagram"></i> Ver en Instagram
                    </a>
                </div>
                <div class="art-carousel-controls" aria-label="Controles de últimas noticias">
                    <button type="button" id="artPrev" aria-label="Noticia anterior"><i
                            class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" id="artNext" aria-label="Noticia siguiente"><i
                            class="fa-solid fa-chevron-right"></i></button>
                </div>

                <?php
            // Noticias cargadas desde admin/novedades.php (tipo 'noticia', activas).
            // Si no hay ninguna, se muestran las tarjetas fijas de más abajo.
            $noticias_home = [];
            try {
                $noticias_home = array_slice(novedades_listar('noticia', true), 0, 6); // Máximo 6 noticias
            } catch (Throwable $e) { /* BD sin tablas todavía → fallback fijo */ }

            $meses_es = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
            $media_url = fn(string $ruta): string => preg_match('#^https?://#i', $ruta) ? $ruta : b('/' . $ruta);
            ?>
                <div class="art-grid art-orbit" id="artOrbit">

                    <?php if (!empty($noticias_home)): ?>
                    <?php foreach ($noticias_home as $nt): ?>
                    <?php
                    $nt_payload  = novedad_payload_decode((string)$nt['contenido'] ?? '');
                    $nt_extracto = novedad_extracto($nt_payload);
                    // temporal si no carga descomentar 
                    // $nt_img_raw  = (string)($nt['imagen'] ?? '');
                    // $nt_img_clean = ltrim(str_replace('\\', '/', $nt_img_raw), '/');
                    // $nt_disk_path = __DIR__ . '/' . $nt_img_clean;
                    // $nt_is_file   = ($nt_img_clean !== '' && is_file($nt_disk_path)) ? 'SI' : 'NO';
                    // echo "<!-- DEBUG NOTICIA id=" . ($nt['id'] ?? '') . " | raw=" . htmlspecialchars($nt_img_raw) . " | clean=" . htmlspecialchars($nt_img_clean) . " | disk=" . htmlspecialchars($nt_disk_path) . " | is_file=" . $nt_is_file . " -->\n"; 

                    $nt_tiene_img = !empty($nt['imagen']) && is_file(__DIR__ . '/' . ltrim((string) $nt['imagen'], '/'));
                    $nt_tiene_vid = !empty($nt['video_url']);
                    $nt_ts = strtotime((string)($nt['creado_en'] ?? '')) ?: time();
                    $nt_fecha = (int)date('j', $nt_ts) . ' ' . $meses_es[(int)date('n', $nt_ts) - 1] . ' ' . date('Y', $nt_ts);
                    $nt_wa = 'https://wa.me/5493794349278?text=' . rawurlencode('Consulta sobre ' . $nt['titulo']);
                ?>
                    <!-- ── NOTICIA (desde la base de datos) ── -->
                    <div class="art-card">
                        <div class="art-img art-media-916">
                            <?php if ($nt_tiene_vid): ?>
                            <video controls playsinline preload="metadata"
                                <?php if ($nt_tiene_img): ?>poster="<?= htmlspecialchars($media_url($nt['imagen'])) ?>"
                                <?php endif; ?> src="<?= htmlspecialchars($media_url($nt['video_url'])) ?>"
                                title="<?= htmlspecialchars($nt['titulo']) ?>"></video>
                            <?php elseif ($nt_tiene_img): ?>
                            <img src="<?= htmlspecialchars($media_url($nt['imagen'])) ?>"
                                alt="<?= htmlspecialchars($nt['titulo']) ?>" loading="lazy" />
                            <?php endif; ?>
                        </div>
                        <div class="art-body">
                            <?php if (($nt['categoria'] ?? '') !== ''): ?>
                            <span class="art-cat"><?= htmlspecialchars($nt['categoria']) ?></span>
                            <?php endif; ?>
                            <h3 class="art-title"><?= htmlspecialchars($nt['titulo']) ?></h3>
                            <?php if ($nt_extracto !== ''): ?>
                            <p class="art-excerpt"><?= nl2br(htmlspecialchars(strip_tags($nt_extracto))) ?></p>
                            <?php endif; ?>
                            <div class="art-foot">
                                <span class="art-date"><i class="fa-regular fa-calendar"></i>
                                    <?= htmlspecialchars($nt_fecha) ?></span>
                                <a href="<?= htmlspecialchars($nt_wa) ?>" target="_blank" class="art-more">
                                    Consultar <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>

                    <!-- ── DESTACADO: Beneficios Cámara Hiperbárica ── -->
                    <div class="art-card ">
                        <div class="art-img">
                            <img src="<?= $base ?>/static/img/notice/tec2.png" alt="Cámara Hiperbárica Revitalair"
                                loading="lazy" />
                        </div>
                        <div class="art-body">
                            <span class="art-cat">Cámara Hiperbárica</span>
                            <h3 class="art-title">Beneficios de la Cámara Hiperbárica</h3>
                            <p class="art-excerpt">
                                Oxigená tu cuerpo y mejorá tu vida. ¿Sabías que una sesión de cámara
                                hiperbárica puede mejorar tu salud y bienestar?<br><br>
                                La medicina hiperbárica está revolucionando la recuperación de lesiones
                                y la oxigenación celular. Sus beneficios incluyen:
                            </p>
                            <!-- Lista de beneficios — fiel al carrusel del PDF -->
                            <ul
                                style="margin:10px 0 16px;padding-left:0;list-style:none;display:flex;flex-direction:column;gap:6px;">
                                <li style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--g600);">
                                    <i class="fa-solid fa-circle-check" style="color:var(--green);"></i>
                                    Acelera la <strong>cicatrización</strong>
                                </li>
                                <li style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--g600);">
                                    <i class="fa-solid fa-circle-check" style="color:var(--green);"></i>
                                    Mejora la <strong>circulación sanguínea</strong>
                                </li>
                                <li style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--g600);">
                                    <i class="fa-solid fa-circle-check" style="color:var(--green);"></i>
                                    Reduce la <strong>inflamación</strong>
                                </li>
                                <li style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--g600);">
                                    <i class="fa-solid fa-circle-check" style="color:var(--green);"></i>
                                    Aumenta la <strong>energía y vitalidad</strong>
                                </li>
                            </ul>
                            <div class="art-foot">
                                <span class="art-date"><i class="fa-regular fa-calendar"></i> 17 Feb 2025</span>
                                <a href="https://wa.me/5493794349278?text=Quiero+info+sobre+la+cámara+hiperbárica"
                                    target="_blank" class="art-more">
                                    Consultar <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ── Cicatrices – más oxígeno ── -->
                    <div class=" art-card ">
                        <div class="art-img">
                            <img src="<?= $base ?>/static/img/notice/tec1.png" alt="Cicatrización hiperbárica"
                                loading="lazy" />
                        </div>
                        <div class="art-body">
                            <span class="art-cat">Heridas</span>
                            <h3 class="art-title">La herida que no cicatriza necesita más oxígeno</h3>
                            <p class="art-excerpt">
                                Si una herida tarda meses en sanar, es porque necesita oxígeno. Las heridas
                                crónicas son un problema serio en personas con diabetes o problemas
                                circulatorios. La cámara hiperbárica acelera la cicatrización reduciendo
                                infecciones y evitando complicaciones mayores.
                            </p>
                            <div class="art-foot">
                                <span class="art-date"><i class="fa-regular fa-calendar"></i> 20 Feb 2025</span>
                                <a href="https://wa.me/5493794349278?text=Consulta+sobre+cicatrización" target="_blank"
                                    class="art-more">
                                    Consultar <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ── Quemaduras graves ── -->
                    <div class=" art-card ">
                        <div class="art-img">
                            <img src="<?= $base ?>/static/img/notice/tec7.png" alt="Tratamiento de quemaduras"
                                loading="lazy" />
                        </div>
                        <div class="art-body">
                            <span class="art-cat">Tratamientos</span>
                            <h3 class="art-title">Con más oxígeno, las quemaduras graves sanan mejor</h3>
                            <p class="art-excerpt">
                                Las quemaduras afectan la piel y los tejidos internos, pero la oxigenoterapia
                                hiperbárica acelera su regeneración y previene infecciones. Si sufriste una
                                quemadura grave, consultanos sobre este tratamiento.
                            </p>
                            <div class="art-foot">
                                <span class="art-date"><i class="fa-regular fa-calendar"></i> 22 Feb 2025</span>
                                <a href="https://wa.me/5493794349278?text=Consulta+sobre+quemaduras" target="_blank"
                                    class="art-more">
                                    Consultar <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ── Pérdida de audición ── -->
                    <div class="art-card ">
                        <div class="testim-media" id="artMedia1">
                            <!-- Thumbnail: reemplazá src por un frame del video -->
                            <img class="tm-thumb" src="<?= $base ?>/static/img/notice/tec9.png"
                                alt="Audífonos digitales" alt="Video " loading="lazy" />
                            <!-- Video -->
                            <video class="tm-video" id="artVideo1" controls preload="none">
                                <source src="<?= $base ?>/static/video/Escuchar.mp4" type="video/mp4" />
                            </video>
                            <!-- Botón play -->
                            <div class="tm-play-btn" onclick="playTestimVideo('artMedia1','artVideo1')">
                                <div class="tm-play-icon"><i class="fa-solid fa-play"></i></div>
                            </div>
                            <div class="tm-video-badge">
                                <i class="fa-solid fa-video"></i> Video
                            </div>
                        </div>
                        <div class="art-body">
                            <span class="art-cat">Audiología</span>
                            <h3 class="art-title">Si escuchás pero no entendés, podés estar perdiendo audición</h3>
                            <p class="art-excerpt">
                                ¿Sentís que escuchás, pero no entendés bien? Este es un síntoma común de
                                pérdida auditiva y afecta la comunicación en el día a día. Consulta con
                                nuestros especialistas en audífonos digitales.
                            </p>
                            <div class="art-foot">
                                <span class="art-date"><i class="fa-regular fa-calendar"></i> 24 Feb 2025</span>
                                <a href="https://wa.me/5493794349278?text=Consulta+sobre+audífonos" target="_blank"
                                    class="art-more">
                                    Consultar <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>


                        <!--
                  ★ Las noticias se cargan desde Mi Portal > Multimedia > Novedades (sección Noticias).
                    Estas tarjetas fijas se muestran solo mientras no haya noticias activas en la base.
                -->


                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div><!-- /art-sticky -->
    </section>







    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="ftr-logo-row">
                        <img class="ftr-logo" src="<?= htmlspecialchars($logo_footer_src) ?>" alt="TECNOMEDIC" />
                        <div class="ftr-name">TECNOMEDIC</div>
                    </div>
                    <p class="ftr-desc">Tecnología avanzada para tu recuperación y bienestar integral en Corrientes,
                        Argentina.</p>
                    <div class="ftr-social">
                        <a href="<?= htmlspecialchars($social_instagram_url) ?>" target="_blank"><i
                                class="fa-brands fa-instagram"></i></a>
                        <a href="<?= htmlspecialchars($wa_url) ?>" target="_blank"><i
                                class="fa-brands fa-whatsapp"></i></a>
                        <a href="<?= htmlspecialchars($social_facebook_url) ?>" target="_blank"><i
                                class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
                <div>
                    <div class="ftr-col-ttl">Servicios</div>
                    <div class="ftr-links">
                        <a href="#servicios">Cámara Hiperbárica</a>
                        <a href="#servicios">Nutrición</a>
                        <a href="#servicios">Ortopedia</a>
                        <a href="#servicios">Tratamiento de Heridas</a>
                    </div>
                </div>
                <div>
                    <div class="ftr-col-ttl">Síguenos</div>
                    <div class="ftr-links">
                        <a href="<?= htmlspecialchars($social_instagram_url) ?>" target="_blank"><i
                                class="fa-brands fa-instagram"></i> Instagram</a>
                        <a href="<?= htmlspecialchars($wa_url) ?>" target="_blank"><i class="fa-brands fa-whatsapp"></i>
                            WhatsApp</a>
                    </div>
                    <div style="margin-top:22px;">
                        <div class="ftr-col-ttl">Turnos</div>
                        <div class="ftr-links">
                            <a href="<?= $base ?>/turnos.php">Reservar turno</a>
                            <a href="<?= $base ?>/admin/">Panel admin</a>
                        </div>
                    </div>
                </div>
                <div class="ftr-nl">
                    <div class="ftr-col-ttl">Contacto</div>
                    <div class="ftr-contact">
                        <a href="<?= htmlspecialchars($tel_href) ?>"><i class="fa-solid fa-phone"></i> (3794)
                            34-9278</a>
                        <a href="<?= htmlspecialchars($wa_url) ?>" target="_blank"><i class="fa-brands fa-whatsapp"></i>
                            WhatsApp directo</a>
                        <span><i class="fa-regular fa-clock" style="color:var(--green);"></i> Lun–Vie 8:00–18:00 · Sáb
                            9:00–13:00</span>
                        <span><i class="fa-solid fa-location-dot" style="color:var(--green);"></i> C. Pellegrini 799,
                            Corrientes</span>
                    </div>
                </div>
            </div>
            <div class="ftr-wm">CENTRO HIPERBÁRICO</div>
            <div class="ftr-bottom">
                <span>© <?= date('Y') ?> TECNOMEDIC · Centro Médico Hiperbárico. Todos los derechos reservados.</span>
                <span>Corrientes, Argentina</span>
            </div>
        </div>
    </footer>

    <a class="wa-float" href="<?= htmlspecialchars($wa_url) ?>?text=Hola!%20Quiero%20consultar%20sobre%20un%20turno"
        target="_blank" title="WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <button class="scroll-top" id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    <script>
    const nb = document.getElementById('navbar');
    const stb = document.getElementById('scrollTopBtn');
    window.addEventListener('scroll', () => {
        nb.classList.toggle('scrolled', scrollY > 40);
        stb.classList.toggle('visible', scrollY > 380);
    });
    const mMenu = document.getElementById('mobileMenu');

    document.getElementById('hamburger').onclick = () => {
        mMenu.classList.add('open');
        document.body.style.overflow = 'hidden';
    };
    document.getElementById('mobileClose').onclick = closeMobile;

    function closeMobile() {
        mMenu.classList.remove('open');
        document.body.style.overflow = '';
    }

    /* Cerrar con Escape */
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeMobile();
    });

    /* Cerrar tocando el fondo (fuera de los links/botones) */
    mMenu.addEventListener('click', e => {
        if (e.target === mMenu) closeMobile();
    });

    /* Cerrar con swipe-down en móvil */
    let _swipeY = 0;
    mMenu.addEventListener('touchstart', e => {
        _swipeY = e.touches[0].clientY;
    }, {
        passive: true
    });
    mMenu.addEventListener('touchend', e => {
        if (e.changedTouches[0].clientY - _swipeY > 60) closeMobile();
    }, {
        passive: true
    });
    document.getElementById('mobileClose').onclick = closeMobile;

    function closeMobile() {
        mMenu.classList.remove('open');
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeMobile();
    });
    mMenu.addEventListener('click', e => {
        if (e.target === mMenu) closeMobile();
    });
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const t = document.querySelector(a.getAttribute('href'));
            if (t) {
                e.preventDefault();
                t.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    (function() {
        const INTERVAL = 10000;
        const track = document.getElementById('ncarTrack');
        const slides = track ? Array.from(track.querySelectorAll('.ncar-slide')) : [];
        const TOTAL = slides.length;
        const dotsW = document.getElementById('ncarDots');
        const ctr = document.getElementById('ncarCounter');
        const bar = document.getElementById('ncarBar');
        let cur = 0,
            timer;

        if (!track || !dotsW || !ctr || !bar || TOTAL === 0) return;

        const dots = Array.from({
            length: TOTAL
        }, (_, i) => {
            const b = document.createElement('button');
            b.className = 'ncar-dot' + (i === 0 ? ' active' : '');
            b.onclick = () => goTo(i);
            dotsW.appendChild(b);
            return b;
        });

        function pad(n) {
            return String(n).padStart(2, '0');
        }

        function render() {
            track.style.transform = `translateX(-${cur * 100}%)`;
            dots.forEach((d, i) => d.classList.toggle('active', i === cur));
            ctr.textContent = `${pad(cur + 1)} / ${pad(TOTAL)}`;
            bar.style.transition = 'none';
            bar.style.width = '0%';
            requestAnimationFrame(() => requestAnimationFrame(() => {
                bar.style.transition = `width ${INTERVAL}ms linear`;
                bar.style.width = '100%';
            }));
        }

        function goTo(idx) {
            cur = (idx + TOTAL) % TOTAL;
            render();
            clearInterval(timer);
            timer = setInterval(() => goTo(cur + 1), INTERVAL);
        }
        document.getElementById('ncarNext').onclick = () => goTo(cur + 1);
        document.getElementById('ncarPrev').onclick = () => goTo(cur - 1);
        let tx = 0;
        track.addEventListener('touchstart', e => tx = e.touches[0].clientX, {
            passive: true
        });
        track.addEventListener('touchend', e => {
            const dx = e.changedTouches[0].clientX - tx;
            if (Math.abs(dx) > 42) goTo(dx < 0 ? cur + 1 : cur - 1);
        }, {
            passive: true
        });
        track.addEventListener('mouseenter', () => clearInterval(timer));
        track.addEventListener('mouseleave', () => {
            timer = setInterval(() => goTo(cur + 1), INTERVAL);
        });
        render();
        timer = setInterval(() => goTo(cur + 1), INTERVAL);
    })();

    // // TESTIMONIOS: reproducir video al hacer click en el thumbnail
    /* El carrusel de testimonios antiguo ya no está presente en esta página. */
    /* Testimonios: reproducir video al click del thumbnail */
    function playTestimVideo(mediaId, videoId) {
        const media = document.getElementById(mediaId);
        const video = document.getElementById(videoId);
        if (!media || !video) return;
        media.classList.add('playing');
        video.play().catch(() => {});
        // Si el usuario pausa el video, mostrar thumbnail de nuevo
        video.addEventListener('pause', function onPause() {
            media.classList.remove('playing');
            video.removeEventListener('pause', onPause);
        }, {
            once: true
        });
    }

    /* Carruseles circulares responsive (noticias y testimonios) */
    (function() {
        const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

        function circularCarousel(o) {
            const cards = Array.from(o.cards);
            const N = cards.length;
            if (!N || !o.orbit || !o.table) return;
            const controls = o.prev ? o.prev.parentElement : null;
            let turn = 0,
                cur = 0,
                timer, raf;
            let manualPause = false,
                videoPlaying = false;

            // ===== AJUSTES POR TAMAÑO DE PANTALLA =====
            // SIZE : alto de la tarjeta como fracción del alto disponible (más grande = tarjetas más grandes)
            // SEP  : separación entre tarjetas (1 = casi pegadas, 2 = muy separadas)
            // RHO  : radio de las tarjetas respecto a la mesa (1 = sobre el borde, menor = más adentro, mayor = más afuera)
            // K    : cuánto de la mesa baja del borde inferior (0 = se ve la mitad, 0.5 = se ve el 75%)
            // MAXW : ancho máximo de tarjeta como fracción del ancho de pantalla
            const CFG = {
                large: {
                    SIZE: 0.63,
                    SEP: 4.25,
                    RHO: 2.85,
                    K: 0.5,
                    MAXW: 0.30,
                    TABLE: 2.3
                }, // monitor 22"
                medium: {
                    SIZE: 0.75,
                    SEP: 4.25,
                    RHO: 1.75,
                    K: 0,
                    MAXW: 0.34,
                    TABLE: 2.3
                }, // notebook 13"
                small: {
                    SIZE: 0.60,
                    SEP: 4.15,
                    RHO: 1.75,
                    K: 0,
                    MAXW: 0.62,
                    TABLE: 1.3
                } // celular
            };

            function layout() {
                const vw = innerWidth;
                const aw = o.orbit.clientWidth;
                const ah = o.orbit.clientHeight;
                if (!aw || !ah) return;
                const P = vw >= 1700 ? CFG.large : (vw >= 700 ? CFG.medium : CFG.small);

                const availH = Math.max(200, ah - o.reserve());
                const ch = o.horizontal ?
                    Math.min(availH * 0.72, (aw * 0.34) * 16 / 9) :
                    Math.min(availH * P.SIZE, (aw * P.MAXW) * 16 / 9);
                const cw = ch * 9 / 16;

                // Modo horizontal: fila de tarjetas con alto natural (imagen y texto completos).
                // La sección crece según la tarjeta más alta y la mesa queda debajo, detrás.
                if (o.horizontal) {
                    const cx = aw / 2;
                    // Notebook (14"): imagen a la izquierda y texto a la derecha para que entre en pantalla
                    const wide = aw >= 1025 && innerHeight <= 900;
                    const mediaW = Math.round(Math.max(360, Math.min(600, innerHeight - 190)) * 9 / 16);
                    o.orbit.classList.toggle('is-wide', wide);
                    o.orbit.style.setProperty('--media-w', mediaW + 'px');
                    const w = wide ? mediaW + 340 :
                        aw < 700 ? Math.min(aw * 0.8, 340) : Math.min(380, Math.max(300, aw * 0.24));
                    const gap = Math.max(20, Math.min(34, aw * 0.018));
                    const stepX = wide ? w * 0.78 : w + gap;
                    const visible = Math.max(1, Math.floor((aw - w) / stepX / 2));

                    cards.forEach(c => c.style.width = w + 'px');
                    const maxH = Math.max(...cards.map(c => c.offsetHeight));
                    const header = o.orbit.parentElement.querySelector('.art-header');
                    const top = (header ? header.offsetTop + header.offsetHeight : 0) + 32;

                    // Mesa: círculo inclinado 10° respecto a la horizontal (ver home.css)
                    const tw = Math.min(aw * 0.96, 1500);
                    const tableH = tw * Math.sin(10 * Math.PI / 180); // alto visible de la elipse
                    const bottom = top + maxH;

                    o.orbit.style.height = (bottom + tableH * 0.75 + 40) + 'px';
                    o.table.style.left = cx + 'px';
                    o.table.style.top = (bottom + tableH * 0.2) + 'px';
                    o.table.style.width = o.table.style.height = tw + 'px';
                    o.table.style.setProperty(o.rotVar, (-cur * 360 / N) + 'deg');

                    cards.forEach((c, i) => {
                        let d = (i - cur) % N;
                        if (d > N / 2) d -= N;
                        if (d < -N / 2) d += N;
                        const ad = Math.abs(d);
                        const center = ad < 0.45;
                        const x = cx + d * stepX;
                        const s = center ? 1 : 0.88;
                        const shown = ad <= visible + 0.5;
                        const angleY = d * -18;
                        const depth = Math.max(-90, -ad * 55);
                        const y = top + c.offsetHeight / 2;

                        c.style.transform =
                            `translate(${x}px,${y}px) translate(-50%,-50%) rotateY(${angleY}deg) translateZ(${depth}px) scale(${s})`;
                        c.style.opacity = shown ? (center ? 1 : 0.45) : 0;
                        c.style.zIndex = center ? 30 : 20 - Math.round(ad);
                        c.style.pointerEvents = center ? 'auto' : 'none';
                        c.classList.toggle(o.centerClass, center);
                        c.classList.toggle(o.sideClass, !center && shown);

                        if (ad > 0.6) c.querySelectorAll('video').forEach(v => {
                            if (!v.paused) v.pause();
                        });
                    });
                    if (controls) controls.style.setProperty('--arrow-y', (top + Math.min(maxH / 2, 320)) + 'px');
                    return;
                }

                // La mesa se calcula para que la tarjeta central entre justo bajo el título
                const r = Math.max(140, (availH - ch / 2) / (Math.max(P.RHO, 1) + P.K));
                const rho = r * P.RHO;
                const cx = aw / 2;
                const cy = ah - P.K * r;

                const step = Math.asin(clamp(cw * P.SEP / rho, 0.2, 0.95));
                const reach = n => rho * Math.sin(Math.min(step * n, Math.PI / 2)) + cw * 0.4;
                const m = reach(2) <= aw / 2 ? 2 : 1;

                // La mesa y las tarjetas giran juntas con el mismo ángulo
                o.table.style.left = cx + 'px';
                o.table.style.top = cy + 'px';
                o.table.style.width = o.table.style.height = (2 * r * P.TABLE) + 'px';
                o.table.style.setProperty(o.rotVar, (-cur * step * 180 / Math.PI) + 'deg');

                cards.forEach((c, i) => {
                    let d = (i - cur) % N;
                    if (d > N / 2) d -= N;
                    if (d < -N / 2) d += N;
                    const ad = Math.abs(d);
                    const a = d * step;
                    const x = cx + rho * Math.sin(a);
                    const y = cy - rho * Math.cos(a);
                    const center = ad < 0.45;
                    const s = 1 - 0.14 * Math.min(ad, 2);

                    c.style.width = cw + 'px';
                    c.style.transform =
                        `translate(${x}px,${y}px) translate(-50%,-50%) rotate(${a * 180 / Math.PI}deg) scale(${s})`;
                    c.style.opacity = clamp((m + 0.5 - ad) / 0.7, 0, 1);
                    c.style.zIndex = 30 - Math.round(ad * 5);
                    c.style.pointerEvents = center ? 'auto' : 'none';
                    c.classList.toggle(o.centerClass, center);
                    c.classList.toggle(o.sideClass, !center && ad < m + 0.5);

                    // Un video que sale del centro se detiene
                    if (ad > 0.6) c.querySelectorAll('video').forEach(v => {
                        if (!v.paused) v.pause();
                    });
                });

                // Flechas en los bordes, a la altura de la tarjeta central
                if (controls) controls.style.setProperty('--arrow-y', (cy - rho) + 'px');
            }

            // Giro suave: el ángulo avanza poco a poco hasta el destino
            function animate() {
                cancelAnimationFrame(raf);
                const tick = () => {
                    const diff = turn - cur;
                    if (Math.abs(diff) < 0.001) {
                        cur = turn;
                        layout();
                        return;
                    }
                    cur += diff * 0.1;
                    layout();
                    raf = requestAnimationFrame(tick);
                };
                raf = requestAnimationFrame(tick);
            }

            // El giro automático corre solo si no hay pausa manual ni video reproduciéndose
            function schedule() {
                clearInterval(timer);
                timer = null;
                if (!manualPause && !videoPlaying) {
                    timer = setInterval(() => {
                        turn += 1;
                        animate();
                    }, 4500);
                }
            }

            function syncVideos() {
                videoPlaying = cards.some(c =>
                    Array.from(c.querySelectorAll('video')).some(v => !v.paused && !v.ended));
                schedule();
            }

            function go(delta) {
                turn += delta;
                animate();
                schedule();
            }

            // Video: al reproducir se detiene el giro, al pausar o terminar continúa
            ['play', 'pause', 'ended'].forEach(ev => o.orbit.addEventListener(ev, syncVideos, true));

            // Imagen: un clic detiene el giro, otro clic lo reanuda
            o.orbit.addEventListener('click', e => {
                const card = cards.find(c => c.contains(e.target));
                if (!card || !card.classList.contains(o.centerClass)) return;
                if (card.querySelector('video')) return; // los videos se manejan con sus propios controles
                if (e.target.closest('a, button')) return;
                if (!e.target.closest('img, .art-img, .testim-media')) return;
                manualPause = !manualPause;
                o.orbit.classList.toggle('is-paused', manualPause);
                schedule();
            });

            if (o.prev) o.prev.addEventListener('click', () => go(-1));
            if (o.next) o.next.addEventListener('click', () => go(1));
            addEventListener('resize', layout);
            addEventListener('load', layout);
            // Recalcula el alto cuando cargan las imágenes y videos de las tarjetas
            ['load', 'loadedmetadata'].forEach(ev => o.orbit.addEventListener(ev, layout, true));
            layout();
            schedule();
        }

        /* NOTICIAS */
        const artOrbit = document.getElementById('artOrbit');
        if (artOrbit) {
            circularCarousel({
                orbit: artOrbit,
                table: document.getElementById('artTable'),
                cards: artOrbit.querySelectorAll('.art-card'),
                prev: document.getElementById('artPrev'),
                next: document.getElementById('artNext'),
                rotVar: '--rot',
                centerClass: 'center',
                sideClass: 'side',
                horizontal: true,
                // En celular se reserva el alto del título; en pantallas grandes el título queda en la esquina
                reserve: () => {
                    if (artOrbit.clientWidth >= 700) return 30;
                    const h = document.querySelector('#articulos .art-header');
                    return h ? h.getBoundingClientRect().bottom - artOrbit.getBoundingClientRect().top +
                        14 : 16;
                }
            });
        }
    })();
    /* Testimonios: carrusel con una tarjeta central y dos laterales difuminadas. */
    (function() {
        const track = document.getElementById('testimTrack');
        if (!track) return;
        const cards = Array.from(track.querySelectorAll('.tm2-card'));
        const prev = document.getElementById('testimPrev');
        const next = document.getElementById('testimNext');
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let current = 0;
        let timer;
        let hoverTimer;
        let hoveredCenter = false;

        if (!cards.length) return;

        function setPosition(index, animate = true) {
            current = (index + cards.length) % cards.length;
            cards.forEach((card, i) => {
                const distance = (i - current + cards.length) % cards.length;
                card.classList.remove('tm2-center', 'tm2-side-left', 'tm2-side-right', 'tm2-hidden');
                if (distance === 0) card.classList.add('tm2-center');
                else if (distance === 1 || (cards.length === 2 && distance === cards.length - 1)) card
                    .classList.add('tm2-side-right');
                else if (distance === cards.length - 1) card.classList.add('tm2-side-left');
                else card.classList.add('tm2-hidden');
            });
        }

        function restart() {
            clearInterval(timer);
            if (!reduce && cards.length > 1 && !hoveredCenter) {
                timer = setInterval(() => setPosition(current + 1), 5500);
            }
        }

        track.addEventListener('pointerover', e => {
            const center = e.target.closest('.tm2-card.tm2-center');
            if (!center || !track.contains(center) || hoveredCenter) return;
            hoveredCenter = true;
            clearInterval(timer);
            clearTimeout(hoverTimer);
            hoverTimer = setTimeout(() => {
                hoveredCenter = false;
                setPosition(current + 1);
                restart();
            }, 8000);
        });

        track.addEventListener('pointerout', e => {
            const center = e.target.closest('.tm2-card.tm2-center');
            if (!center || center.contains(e.relatedTarget)) return;
            clearTimeout(hoverTimer);
            hoveredCenter = false;
            restart();
        });

        prev?.addEventListener('click', () => {
            setPosition(current - 1);
            restart();
        });
        next?.addEventListener('click', () => {
            setPosition(current + 1);
            restart();
        });

        track.addEventListener('play', e => {
            track.querySelectorAll('video').forEach(video => {
                if (video !== e.target) video.pause();
            });
            clearInterval(timer);
        }, true);
        track.addEventListener('pause', restart, true);
        track.addEventListener('ended', restart, true);

        addEventListener('resize', () => setPosition(current, false));
        setPosition(0, false);
        restart();
    })();
    </script>
</body>

</html>