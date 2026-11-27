/* ============================================================
   TELES DIBUJADAS — lógica para cambiar de video (canal)
   Compartido por index.html, historia.html y cooperativa.html

   Cada tele tiene:
   - Un contenedor con clase .tv-handdrawn y un id único
   - Un <iframe> dentro de .tv-screen
   - Botones .tv-channel-btn con data-video="ID_DEL_VIDEO_YT"
   ============================================================ */

(function () {
  function initTV(tvEl) {
    var iframe = tvEl.querySelector('.tv-screen iframe');
    var buttons = tvEl.querySelectorAll('.tv-channel-btn');
    if (!iframe || buttons.length === 0) return;

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var videoId = btn.getAttribute('data-video');
        if (!videoId) return;

        // Cambiar el src del iframe (autoplay al cambiar)
        iframe.src =
          'https://www.youtube.com/embed/' +
          videoId +
          '?autoplay=1&rel=0&modestbranding=1';

        // Marcar el botón activo
        buttons.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
      });
    });
  }

  // Inicializar todas las teles de la página
  function initAllTVs() {
    document.querySelectorAll('.tv-handdrawn').forEach(initTV);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllTVs);
  } else {
    initAllTVs();
  }
})();
