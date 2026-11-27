/* ============================================================
   TELES DIBUJADAS — lógica para cambiar de video (canal)
   Compartido por index.html, historia.html y cooperativa.html

   Patrón "facade": cada tele muestra la miniatura del video
   (que SIEMPRE carga, sin restricciones de YouTube) con un botón ▶.
   Al hacer clic en la miniatura o en el botón ▶, se carga el iframe
   de YouTube con autoplay. Así se evita el error 153.

   Los botones de canal cambian el video (actualizan la miniatura).
   El link "Ver en YouTube" siempre queda como respaldo.
   ============================================================ */

(function () {
  // SVG del triángulo de play (reutilizado)
  var PLAY_SVG = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>';

  function thumbnailUrl(videoId) {
    // hqdefault siempre existe y carga rápido; formato 4:3 con barras
    // (lo recortamos con object-fit: cover en el CSS).
    return 'https://i.ytimg.com/vi/' + videoId + '/hqdefault.jpg';
  }

  function watchUrl(videoId) {
    return 'https://www.youtube.com/watch?v=' + videoId;
  }

  function embedUrl(videoId) {
    return (
      'https://www.youtube.com/embed/' +
      videoId +
      '?autoplay=1&rel=0&modestbranding=1'
    );
  }

  function buildFacade(videoId, label) {
    var facade = document.createElement('div');
    facade.className = 'tv-facade';
    facade.innerHTML =
      '<img src="' + thumbnailUrl(videoId) + '" alt="' + label + '" loading="lazy">' +
      '<button class="tv-play-btn" aria-label="Reproducir ' + label + '">' + PLAY_SVG + '</button>' +
      '<div class="tv-facade-label">' + label + '</div>';
    return facade;
  }

  function loadIframe(screenEl, videoId) {
    // Sacar la facade y poner el iframe
    var facade = screenEl.querySelector('.tv-facade');
    if (facade) facade.remove();
    // Si ya hay un iframe, lo sacamos (caso: cambio de canal tras reproducir)
    var oldIframe = screenEl.querySelector('iframe');
    if (oldIframe) oldIframe.remove();
    var iframe = document.createElement('iframe');
    iframe.src = embedUrl(videoId);
    iframe.title = videoId;
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
    iframe.setAttribute('allowfullscreen', '');
    screenEl.appendChild(iframe);
  }

  function showFacade(screenEl, videoId, label) {
    // Sacar iframe si existe y mostrar la facade
    var oldIframe = screenEl.querySelector('iframe');
    if (oldIframe) oldIframe.remove();
    var oldFacade = screenEl.querySelector('.tv-facade');
    if (oldFacade) oldFacade.remove();
    screenEl.appendChild(buildFacade(videoId, label));
  }

  function initTV(tvEl) {
    var screenEl = tvEl.querySelector('.tv-screen');
    var buttons = tvEl.querySelectorAll('.tv-channel-btn');
    var ytLink = tvEl.querySelector('.tv-yt-link');
    if (!screenEl || buttons.length === 0) return;

    // Estado actual: el primer botón activo
    var activeBtn = tvEl.querySelector('.tv-channel-btn.active') || buttons[0];
    if (!activeBtn.classList.contains('active')) {
      activeBtn.classList.add('active');
    }
    var currentVideo = activeBtn.getAttribute('data-video');
    var currentLabel = activeBtn.textContent.trim();

    // Mostrar la facade del video inicial
    showFacade(screenEl, currentVideo, currentLabel);

    // Actualizar el link "Ver en YouTube"
    if (ytLink) ytLink.setAttribute('href', watchUrl(currentVideo));

    // Click en la facade → cargar iframe
    screenEl.addEventListener('click', function () {
      loadIframe(screenEl, currentVideo);
    });

    // Click en un botón de canal → cambiar de video
    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var videoId = btn.getAttribute('data-video');
        var label = btn.textContent.trim();
        if (!videoId) return;

        currentVideo = videoId;
        currentLabel = label;

        // Mostrar la facade del nuevo video
        showFacade(screenEl, videoId, label);
        if (ytLink) ytLink.setAttribute('href', watchUrl(videoId));

        // Marcar el botón activo
        buttons.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
      });
    });
  }

  function initAllTVs() {
    document.querySelectorAll('.tv-handdrawn').forEach(initTV);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllTVs);
  } else {
    initAllTVs();
  }
})();
