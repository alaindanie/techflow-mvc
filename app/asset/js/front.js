// Front helpers: smooth anchors and back button behaviour
(function(){
  // Smooth anchor scrolling
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // Back button behaviour
  (function () {
    const backBtn = document.getElementById('backBtn');
    if (!backBtn) return;
    backBtn.addEventListener('click', function (e) {
      e.preventDefault();
      if (window.history.length > 1) { window.history.back(); return; }
      if (document.referrer && document.referrer !== '') { window.location.href = document.referrer; return; }
      window.location.href = '/techflow-mvc/';
    });
  })();
})();
