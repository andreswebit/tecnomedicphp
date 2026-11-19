<?php
// includes/loader.php
// Pantalla de carga TecnoMedic. Se incluye justo despues de <body>.
// Usa $base si existe (BASE_URL del sitio).
$tm_base = isset($base) ? $base : (defined('BASE_URL') ? BASE_URL : '');
$tm_logo = $tm_base . '/static/img/tecno-logoSF.png';
$tm_bg   = $tm_base . '/static/img/loader-bg.jpg';
?>
<style>
#tmLoader {
    --ld-navy: #0b2545;
    --ld-teal: #13a89e;
    --ld-green: #7ac943;
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 34px;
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

/* Escenario: palabras que se unen y forman el logo */
#tmLoader .tm-stage {
    position: relative;
    width: 170px;
    height: 170px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Palabras */
#tmLoader .tm-words {
    position: absolute;
    left: 50%;
    top: 50%;
    display: flex;
    white-space: nowrap;
    font-family: 'Poppins', sans-serif;
    font-weight: 800;
    font-size: clamp(80px, 7vw, 40px);
    letter-spacing: .06em;
    line-height: 1;
    transform: translate(-50%, -50%);
    z-index: 3;
}
#tmLoader .tm-words-inner {
    display: flex;
    animation: tmWordsOut .55s ease-in 2s forwards;
}
#tmLoader .tm-w {
    display: inline-block;
    opacity: 0;
}
#tmLoader .tm-w-tecno {
    color: #fff;
    animation: tmFlyTop 1.4s cubic-bezier(.22, 1, .36, 1) .2s forwards;
}
#tmLoader .tm-w-medic {
    color: var(--ld-teal);
    animation: tmFlyBottom 1.4s cubic-bezier(.22, 1, .36, 1) .2s forwards;
}

/* Posicion de salida: cambia los valores del 0% */
@keyframes tmFlyTop {
    0%   { transform: translate(-60vw, -55vh) rotate(-14deg); opacity: 0; }
    40%  { opacity: 1; }
    100% { transform: translate(0, 0) rotate(0); opacity: 1; }
}
@keyframes tmFlyBottom {
    0%   { transform: translate(-60vw, 55vh) rotate(14deg); opacity: 0; }
    40%  { opacity: 1; }
    100% { transform: translate(0, 0) rotate(0); opacity: 1; }
}
@keyframes tmWordsOut {
    0%   { transform: scale(1); opacity: 1; filter: blur(0); }
    100% { transform: scale(.4); opacity: 0; filter: blur(5px); }
}

/* Anillos de presion */
#tmLoader .tm-ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 2px solid var(--ld-teal);
    opacity: 0;
    animation: tmRing 2.6s ease-out 2.3s infinite;
}
#tmLoader .tm-ring:nth-child(2) { animation-delay: 3.15s; border-color: var(--ld-green); }
#tmLoader .tm-ring:nth-child(3) { animation-delay: 4s; }

@keyframes tmRing {
    0%   { transform: scale(.7); opacity: .9; }
    100% { transform: scale(1.9); opacity: 0; }
}

#tmLoader .tm-orbit {
    position: absolute;
    inset: -8px;
    border-radius: 50%;
    border: 3px solid transparent;
    border-top-color: var(--ld-green);
    border-right-color: var(--ld-teal);
    opacity: 0;
    animation: tmFade .5s ease 2.3s forwards, tmSpin 1.4s linear infinite;
}
@keyframes tmSpin {
    to { transform: rotate(360deg); }
}
@keyframes tmFade {
    to { opacity: 1; }
}

/* Logo (aparece cuando las palabras se unen) */
#tmLoader .tm-logo-wrap {
    position: relative;
    width: 128px;
    height: 128px;
    border-radius: 50%;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 6px rgba(255, 255, 255, .08), 0 18px 40px rgba(0, 0, 0, .35);
    animation:
        tmLogoIn .75s cubic-bezier(.34, 1.56, .64, 1) 2.15s both,
        tmBreath 2.2s ease-in-out 2.9s infinite;
}
#tmLoader .tm-logo-wrap img {
    width: 78%;
    height: auto;
    display: block;
}
@keyframes tmLogoIn {
    0%   { transform: scale(.2); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
@keyframes tmBreath {
    0%, 100% { transform: scale(1); }
    50%      { transform: scale(1.08); }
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
    #tmLoader .tm-ring,
    #tmLoader .tm-logo-wrap { animation: none; }
    #tmLoader .tm-orbit { animation: none; opacity: 1; }
    #tmLoader .tm-words { display: none; }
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
        <div class="tm-orbit"></div>

        <div class="tm-words" aria-hidden="true">
            <div class="tm-words-inner">
                <span class="tm-w tm-w-tecno">TECNO</span>
                <span class="tm-w tm-w-medic">Medic</span>
            </div>
        </div>

        <div class="tm-logo-wrap">
            <img src="<?= htmlspecialchars($tm_logo) ?>" alt="TECNOMEDIC" />
        </div>
    </div>

    <div class="tm-text">
        <div class="tm-phrase" id="tmPhrase"></div>
    </div>

    <div class="tm-bar"><i id="tmBar"></i></div>
</div>

<script>
(function () {
    var ONCE = false;          // true: solo se muestra una vez por sesion del navegador
    var MIN_MS = 5200;        // tiempo minimo en pantalla (deja terminar la animacion)
    var MAX_MS = 8000;        // tiempo maximo, por si algun recurso tarda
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
    var progress = 6;
    bar.style.width = progress + '%';
    var progTimer = setInterval(function () {
        progress += (92 - progress) * 0.06;
        bar.style.width = progress.toFixed(1) + '%';
    }, 200);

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
