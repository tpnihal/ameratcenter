(function () {
  var d = document, WA = '971552425852';
  var wa = function (t) { return 'https://wa.me/' + WA + '?text=' + encodeURIComponent(t); };

  // Header shadow on scroll
  var head = d.querySelector('.site-head');
  var onScroll = function () { if (head) head.classList.toggle('scrolled', window.scrollY > 10); };
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  // Mobile menu
  var mnav = d.getElementById('mnav'), openBtn = d.querySelector('.menu-btn'), closeBtn = d.querySelector('.mnav-close');
  var setMenu = function (open) {
    if (!mnav) return;
    mnav.classList.toggle('open', open);
    mnav.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    d.documentElement.style.overflow = open ? 'hidden' : '';
    if (open && closeBtn) closeBtn.focus();
  };
  if (openBtn) openBtn.addEventListener('click', function () { setMenu(true); });
  if (closeBtn) closeBtn.addEventListener('click', function () { setMenu(false); if (openBtn) openBtn.focus(); });
  if (mnav) mnav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
  d.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });

  // Services dropdown: click toggle for touch / keyboard
  d.querySelectorAll('.dd>button').forEach(function (b) {
    b.addEventListener('click', function () {
      var p = b.parentElement, o = !p.classList.contains('open');
      p.classList.toggle('open', o); b.setAttribute('aria-expanded', o ? 'true' : 'false');
    });
  });
  d.addEventListener('click', function (e) {
    d.querySelectorAll('.dd.open').forEach(function (p) { if (!p.contains(e.target)) { p.classList.remove('open'); p.querySelector('button').setAttribute('aria-expanded', 'false'); } });
  });

  // WhatsApp links with prefilled text
  d.querySelectorAll('[data-wa]').forEach(function (a) { a.href = wa(a.getAttribute('data-wa')); a.target = '_blank'; a.rel = 'noopener'; });

  // Analytics: count WhatsApp and phone clicks as leads
  d.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]'); if (!a || typeof window.gtag !== 'function') return;
    var h = a.getAttribute('href') || '';
    if (h.indexOf('wa.me') > -1) window.gtag('event', 'generate_lead', { method: 'whatsapp', page_path: location.pathname });
    else if (h.indexOf('tel:') === 0) window.gtag('event', 'generate_lead', { method: 'phone', page_path: location.pathname });
  });

  // Request form -> WhatsApp
  d.querySelectorAll('form.req').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var n = (f.querySelector('[name=name]') || {}).value || '', s = (f.querySelector('[name=svc]') || {}).value || '', m = (f.querySelector('[name=msg]') || {}).value || '';
      var t = 'Hi, my name is ' + n.trim() + '. I need help with: ' + s + (m.trim() ? '. ' + m.trim() : '');
      if (typeof window.gtag === 'function') window.gtag('event', 'generate_lead', { method: 'form', page_path: location.pathname });
      window.open(wa(t), '_blank', 'noopener');
      var note = f.querySelector('.note'); if (note) note.textContent = 'WhatsApp should open with your message. If it didn’t, message us on +971 55 242 5852.';
    });
  });

  // Scroll reveal
  var els = d.querySelectorAll('.rv');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    els.forEach(function (el) { io.observe(el); });
  } else { els.forEach(function (el) { el.classList.add('in'); }); }
})();
