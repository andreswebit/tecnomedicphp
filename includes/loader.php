<?php
// includes/loader.php
// Pantalla de carga TecnoMedic. Se incluye justo despues de <body>.
// Sin librerias externas: el logo se parte en 15 piezas (5 x 3) con CSS.
// Usa $base si existe (BASE_URL del sitio).
$tm_base = isset($base) ? $base : (defined('BASE_URL') ? BASE_URL : '');
$tm_logo = $tm_base . '/static/img/logos/' . str_replace(' ', '%20', 'Logotipo - foto perfil - sin fondo.png');
$tm_bg   = $tm_base . '/static/img/loader-bg.jpg';
?>
<style>
#tmLoader {
    --ld-navy: #0b2545;
    --ld-teal: #0e7a66;
    --ld-green: #68a62f;
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 40px;
    background: var(--ld-navy) url('<?= htmlspecialchars($tm_bg) ?>') center / cover no-repeat;
    overflow: hidden;
    transition: opacity .6s ease, visibility .6s ease;
}
#tmLoader.tm-hide {
    opacity: 0;
    visibility: hidden;
}
html.tm-lock {
    overflow: hidden;
}

/* Capa oscura sobre la imagen de fondo */
#tmLoader::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(11, 37, 69, .72);
    z-index: 0;
}
#tmLoader > * {
    position: relative;
    z-index: 1;
}
#tmLoader > .tm-bubbles {
    position: absolute;
    inset: 0;
}

/* Burbujas de oxigeno */
#tmLoader .tm-bubbles span {
    position: absolute;
    bottom: -40px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 1.5px solid rgba(255, 255, 255, .35);
    background: rgba(255, 255, 255, .08);
    animation: tmRise 7s linear infinite;
}
#tmLoader .tm-bubbles span:nth-child(1)  { left: 6%;  animation-delay: 0s;   width: 10px; height: 10px; }
#tmLoader .tm-bubbles span:nth-child(2)  { left: 15%; animation-delay: 2s;   width: 18px; height: 18px; }
#tmLoader .tm-bubbles span:nth-child(3)  { left: 24%; animation-delay: 4.5s; }
#tmLoader .tm-bubbles span:nth-child(4)  { left: 33%; animation-delay: 1s;   width: 8px;  height: 8px; }
#tmLoader .tm-bubbles span:nth-child(5)  { left: 42%; animation-delay: 3.2s; width: 20px; height: 20px; }
#tmLoader .tm-bubbles span:nth-child(6)  { left: 52%; animation-delay: 5.5s; }
#tmLoader .tm-bubbles span:nth-child(7)  { left: 61%; animation-delay: .6s;  width: 12px; height: 12px; }
#tmLoader .tm-bubbles span:nth-child(8)  { left: 70%; animation-delay: 2.8s; width: 22px; height: 22px; }
#tmLoader .tm-bubbles span:nth-child(9)  { left: 79%; animation-delay: 4s;   width: 9px;  height: 9px; }
#tmLoader .tm-bubbles span:nth-child(10) { left: 88%; animation-delay: 1.6s; }
#tmLoader .tm-bubbles span:nth-child(11) { left: 94%; animation-delay: 5s;   width: 16px; height: 16px; }
#tmLoader .tm-bubbles span:nth-child(12) { left: 48%; animation-delay: 6.2s; width: 11px; height: 11px; }

@keyframes tmRise {
    0%   { transform: translateY(0) scale(.6); opacity: 0; }
    15%  { opacity: 1; }
    100% { transform: translateY(-110vh) scale(1.2); opacity: 0; }
}

/* Escenario */
#tmLoader .tm-stage {
    position: relative;
}

/* Tarjeta donde se arma el logo. El tamano lo define el script. */
#tmLoader .tm-card {
    position: relative;
    width: 320px;
    height: 160px;
    border-radius: 0;
    transition: border-radius .4s ease, box-shadow .6s ease;
}
#tmLoader.tm-assembled .tm-card {
    background: #fff;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 0 0 6px rgba(255, 255, 255, .08), 0 18px 40px rgba(0, 0, 0, .4);
    animation: tmBreath 2.4s ease-in-out infinite;
}
@keyframes tmBreath {
    0%, 100% { transform: scale(1); }
    50%      { transform: scale(1.04); }
}

/* Las 15 piezas del logo */
#tmLoader .tm-piece {
    position: absolute;
    background-color: #fff;
    background-repeat: no-repeat;
    will-change: transform, opacity;
    animation: tmPieceIn var(--fly, 1.5s) cubic-bezier(.22, 1, .36, 1) var(--d, 0s) both;
}

/* Cada pieza sale desde afuera (--sx, --sy) y converge al centro */
@keyframes tmPieceIn {
    0% {
        transform: translate(var(--sx), var(--sy)) rotate(var(--sr)) scale(.5);
        opacity: 0;
        box-shadow: 0 10px 26px rgba(0, 0, 0, .5);
    }
    12% {
        opacity: 1;
    }
    85% {
        box-shadow: 0 10px 26px rgba(0, 0, 0, .5);
    }
    100% {
        transform: translate(0, 0) rotate(0deg) scale(1);
        opacity: 1;
        box-shadow: 0 0 0 rgba(0, 0, 0, 0);
    }
}

/* Brillo que cruza la tarjeta cuando el logo esta completo */
#tmLoader .tm-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(105deg, transparent 40%, rgba(14, 122, 102, .16) 50%, transparent 60%);
    transform: translateX(-120%);
    pointer-events: none;
    opacity: 0;
}
#tmLoader.tm-assembled .tm-card::after {
    opacity: 1;
    animation: tmShine 2.6s ease-in-out .3s infinite;
}
@keyframes tmShine {
    0%   { transform: translateX(-120%); }
    60%, 100% { transform: translateX(120%); }
}

/* Anillos de presion: arrancan cuando el logo esta completo */
#tmLoader .tm-ring {
    position: absolute;
    inset: 0;
    border-radius: 22px;
    border: 2px solid var(--ld-teal);
    opacity: 0;
    pointer-events: none;
}
#tmLoader.tm-assembled .tm-ring {
    animation: tmRing 2.6s ease-out infinite;
}
#tmLoader.tm-assembled .tm-ring:nth-child(2) { animation-delay: .85s; border-color: var(--ld-green); }
#tmLoader.tm-assembled .tm-ring:nth-child(3) { animation-delay: 1.7s; }

@keyframes tmRing {
    0%   { transform: scale(1); opacity: .9; }
    100% { transform: scale(1.4); opacity: 0; }
}

/* Texto de respaldo si la imagen del logo no carga */
#tmLoader .tm-fallback-text {
    display: none;
    position: absolute;
    inset: 0;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
    font-weight: 900;
    font-size: 34px;
    letter-spacing: .08em;
    color: var(--ld-navy);
}
#tmLoader.tm-nologo .tm-card {
    background: #fff;
    border-radius: 22px;
}
#tmLoader.tm-nologo .tm-fallback-text {
    display: flex;
}

/* Frase escrita a maquina */
#tmLoader .tm-text {
    text-align: center;
    padding: 0 24px;
}
#tmLoader .tm-phrase {
    font-family: 'Courier New', Courier, monospace;
    font-weight: 700;
    font-size: clamp(16px, 3vw, 24px);
    letter-spacing: .02em;
    color: #fff;
    min-height: 1.4em;
}
#tmLoader .tm-phrase::after {
    content: '';
    display: inline-block;
    width: 2px;
    height: 1.1em;
    margin-left: 4px;
    vertical-align: -0.15em;
    background: var(--ld-green);
    animation: tmCaret .7s steps(1) infinite;
}
@keyframes tmCaret {
    50% { opacity: 0; }
}

/* Barra de progreso */
#tmLoader .tm-bar {
    width: min(260px, 70vw);
    height: 4px;
    border-radius: 4px;
    background: rgba(255, 255, 255, .15);
    overflow: hidden;
}
#tmLoader .tm-bar i {
    display: block;
    height: 100%;
    width: 0%;
    border-radius: 4px;
    background: linear-gradient(90deg, var(--ld-teal), var(--ld-green));
    transition: width .35s ease;
}

@media (prefers-reduced-motion: reduce) {
    #tmLoader .tm-bubbles span,
    #tmLoader .tm-piece,
    #tmLoader .tm-ring,
    #tmLoader .tm-card,
    #tmLoader .tm-card::after { animation: none !important; }
}
</style>

<div id="tmLoader" role="status" aria-live="polite" aria-label="Cargando">
    <div class="tm-bubbles" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span><span></span>
    </div>

    <div class="tm-stage">
        <div class="tm-ring"></div>
        <div class="tm-ring"></div>
        <div class="tm-ring"></div>
        <div class="tm-card" id="tmCard">
            <div class="tm-fallback-text">TECNOMEDIC</div>
        </div>
    </div>

    <div class="tm-text">
        <div class="tm-phrase" id="tmPhrase"></div>
    </div>

    <div class="tm-bar"><i id="tmBar"></i></div>
</div>

<script>
(function () {
    var ONCE = false;         // true: solo se muestra una vez por sesion del navegador
    var MIN_MS = 5200;        // tiempo minimo en pantalla (deja terminar la animacion)
    var MAX_MS = 8000;        // tiempo maximo, por si algun recurso tarda
    var LOGO_SRC = <?= json_encode($tm_logo, JSON_UNESCAPED_SLASHES) ?>;

    var COLS = 18;             // columnas de piezas
    var ROWS = 14;             // filas de piezas (5 x 3 = 15 piezas)
    var CARD_MAX_W = 360;     // ancho maximo de la tarjeta en pixeles
    var PAD = 0.12;           // margen blanco alrededor del logo
    var FLY_MS = 1700;        // duracion del vuelo de cada pieza
    var STAGGER_MS = 800;     // diferencia maxima de salida entre piezas

    var loader = document.getElementById('tmLoader');
    var root = document.documentElement;

    try {
        if (ONCE && sessionStorage.getItem('tmLoaderSeen')) {
            loader.remove();
            return;
        }
    } catch (e) {}

    root.classList.add('tm-lock');

    /* Frases escritas a maquina */
    var phrases = ['Innovacion , tecnologia y compromiso al servicio de tu Salud'];
    var phraseEl = document.getElementById('tmPhrase');
    var pi = 0, ci = 0, erasing = false, typeTimer;

    function type() {
        var txt = phrases[pi];
        if (!erasing) {
            ci++;
            phraseEl.textContent = txt.slice(0, ci);
            if (ci === txt.length) {
                erasing = true;
                typeTimer = setTimeout(type, 800);   // pausa antes de borrar
                return;
            }
            typeTimer = setTimeout(type, 45);         // velocidad de escritura
        } else {
            ci--;
            phraseEl.textContent = txt.slice(0, ci);
            if (ci === 0) {
                erasing = false;
                pi = (pi + 1) % phrases.length;
                typeTimer = setTimeout(type, 3500);
                return;
            }
            typeTimer = setTimeout(type, 10);         // velocidad de borrado
        }
    }
    typeTimer = setTimeout(type, 400);

    /* Progreso simulado hasta que cargue la pagina */
    var bar = document.getElementById('tmBar');
    var progress = 7;
    bar.style.width = progress + '%';
    var progTimer = setInterval(function () {
        progress += (92 - progress) * 0.06;
        bar.style.width = progress.toFixed(1) + '%';
    }, 200);

    /* ---------- Logo en  piezas ---------- */
    function loadImage(src) {
        return new Promise(function (res, rej) {
            var im = new Image();
            im.onload = function () { res(im); };
            im.onerror = rej;
            im.src = src;
        });
    }

    /* Busca el recuadro que ocupa el dibujo del logo, sin los margenes vacios */
    function measureLogo(img) {
        var nw = img.naturalWidth, nh = img.naturalHeight;
        var full = { x: 0, y: 0, w: nw, h: nh };
        try {
            var S = Math.min(1, 600 / nw);
            var cw = Math.max(1, Math.round(nw * S));
            var ch = Math.max(1, Math.round(nh * S));
            var c = document.createElement('canvas');
            c.width = cw; c.height = ch;
            var cx = c.getContext('2d', { willReadFrequently: true });
            cx.drawImage(img, 0, 0, cw, ch);
            var d = cx.getImageData(0, 0, cw, ch).data;
            var minX = cw, minY = ch, maxX = -1, maxY = -1, x, y, i;
            for (y = 0; y < ch; y++) {
                for (x = 0; x < cw; x++) {
                    i = (y * cw + x) * 4;
                    if (d[i + 3] > 110 && !(d[i] > 228 && d[i + 1] > 228 && d[i + 2] > 228)) {
                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;
                    }
                }
            }
            if (maxX < 0) return full;
            return {
                x: minX / S,
                y: minY / S,
                w: (maxX - minX + 1) / S,
                h: (maxY - minY + 1) / S
            };
        } catch (e) {
            return full;
        }
    }

    function buildPieces(img) {
        var card = document.getElementById('tmCard');
        var b = measureLogo(img);
        var padPx = b.w * PAD;
        var rx = b.x - padPx, ry = b.y - padPx;
        var rw = b.w + padPx * 2, rh = b.h + padPx * 2;

        var tileW = Math.round(Math.min(CARD_MAX_W, window.innerWidth * 0.84) / COLS);
        var cardW = tileW * COLS;
        var tileH = Math.round(cardW * rh / rw / ROWS);
        var cardH = tileH * ROWS;
        card.style.width = cardW + 'px';
        card.style.height = cardH + 'px';

        var sX = cardW / rw, sY = cardH / rh;
        var bgW = img.naturalWidth * sX, bgH = img.naturalHeight * sY;
        var bgX = -rx * sX, bgY = -ry * sY;
        var dist = Math.max(window.innerWidth, window.innerHeight);
        var maxDelay = 0;

        for (var r = 0; r < ROWS; r++) {
            for (var c = 0; c < COLS; c++) {
                var p = document.createElement('div');
                p.className = 'tm-piece';
                p.style.left = (c * tileW) + 'px';
                p.style.top = (r * tileH) + 'px';
                p.style.width = tileW + 'px';
                p.style.height = tileH + 'px';
                p.style.backgroundImage = 'url("' + img.src + '")';
                p.style.backgroundSize = bgW + 'px ' + bgH + 'px';
                p.style.backgroundPosition = (bgX - c * tileW) + 'px ' + (bgY - r * tileH) + 'px';

                /* Direccion de salida: hacia afuera desde la posicion de la pieza, con variacion */
                var ang = Math.atan2(r - (ROWS - 1) / 2, c - (COLS - 1) / 2) + (Math.random() - 0.5) * 1.3;
                var far = dist * (0.7 + Math.random() * 0.3);
                var delay = Math.round(Math.random() * STAGGER_MS);
                if (delay > maxDelay) maxDelay = delay;

                p.style.setProperty('--sx', Math.round(Math.cos(ang) * far) + 'px');
                p.style.setProperty('--sy', Math.round(Math.sin(ang) * far) + 'px');
                p.style.setProperty('--sr', Math.round((Math.random() - 0.5) * 160) + 'deg');
                p.style.setProperty('--d', delay + 'ms');
                p.style.setProperty('--fly', FLY_MS + 'ms');
                card.appendChild(p);
            }
        }

        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        setTimeout(function () {
            loader.classList.add('tm-assembled');
        }, reduce ? 0 : maxDelay + FLY_MS);
    }

    loadImage(LOGO_SRC).then(buildPieces).catch(function (err) {
        if (window.console) console.error('Loader: no se pudo cargar el logo', LOGO_SRC, err);
        loader.classList.add('tm-nologo');
        loader.classList.add('tm-assembled');
    });

    /* ---------- Cierre del loader ---------- */
    var start = Date.now();
    var done = false;

    function finish() {
        if (done) return;
        done = true;
        clearInterval(progTimer);
        clearTimeout(typeTimer);
        bar.style.width = '100%';
        setTimeout(function () {
            loader.classList.add('tm-hide');
            root.classList.remove('tm-lock');
            try { sessionStorage.setItem('tmLoaderSeen', '1'); } catch (e) {}
            setTimeout(function () { loader.remove(); }, 700);
        }, 350);
    }

    function onReady() {
        var wait = Math.max(0, MIN_MS - (Date.now() - start));
        setTimeout(finish, wait);
    }

    if (document.readyState === 'complete') {
        onReady();
    } else {
        window.addEventListener('load', onReady);
    }
    setTimeout(finish, MAX_MS);
})();
</script>
