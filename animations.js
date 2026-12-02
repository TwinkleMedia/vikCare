/* ===== VIKcare home page animations =====
   Finds the elements in each section and animates them as they scroll into view.
   You do NOT need to add classes to your HTML: everything is picked by the selectors below. */
(function () {
  if (!('IntersectionObserver' in window)) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var html = document.documentElement;
  html.classList.add('js-anim');

  /* ---------- Reveal observer ---------- */
  var io = new IntersectionObserver(function (entries) {
    // Elements that appear together are staggered one after another
    var visible = entries.filter(function (e) { return e.isIntersecting; });
    visible.sort(function (a, b) {
      var A = a.boundingClientRect, B = b.boundingClientRect;
      return (Math.round(A.top / 40) - Math.round(B.top / 40)) || (A.left - B.left);
    });
    visible.forEach(function (entry, i) {
      var el = entry.target;
      io.unobserve(el);
      var isLine = el.classList.contains('rv-line');
      var d = el.dataset.d ? parseInt(el.dataset.d, 10) : (isLine ? 300 : Math.min(i, 5) * 90);
      el.style.setProperty('--d', d + 'ms');
      requestAnimationFrame(function () { el.classList.add('in'); });

      // After the animation, hand control back to the element's own hover styles
      setTimeout(function () {
        el.classList.remove('rv', 'rv-up', 'rv-left', 'rv-right', 'rv-zoom', 'rv-line', 'in');
        el.style.removeProperty('--d');
      }, d + 1000);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

  function tag(selector, type, delay) {
    document.querySelectorAll(selector).forEach(function (el, i) {
      if (el.dataset.rv) return;
      el.dataset.rv = '1';
      el.classList.add('rv', 'rv-' + type);
      if (typeof delay === 'number') el.dataset.d = String(delay + i * 130);
      io.observe(el);
    });
  }

  /* ---------- Hero (plays on page load, one piece after another) ---------- */
  tag('section.isolate > .mx-auto > div > *', 'up', 150);
  var heroImg = document.querySelector('section.isolate img');
  if (heroImg) heroImg.classList.add('hero-zoom');

  /* ---------- Section headings (title block + drawing underline) ---------- */
  document.querySelectorAll('h2[id$="-heading"]').forEach(function (h) {
    var box = h.parentElement;
    var centered = box.classList.contains('text-center');
    if (centered && !box.dataset.rv) {
      box.dataset.rv = '1';
      box.classList.add('rv', 'rv-up');
      io.observe(box);
    }
    var line = h.nextElementSibling;
    if (line && line.classList.contains('h-0.5') && !line.dataset.rv) {
      line.dataset.rv = '1';
      line.classList.add('rv-line');
      line.style.setProperty('--o', centered ? 'center' : 'left');
      io.observe(line);
    }
  });

  /* ---------- About ---------- */
  tag('#about .grid > div:nth-child(1)', 'left');
  tag('#about .grid > div:nth-child(2)', 'right');
  var badge = document.querySelector('#about .bg-brand-navy.absolute');
  if (badge) badge.classList.add('vk-float');
  var illus = document.querySelector('#about .absolute.shadow-lg');
  if (illus) illus.classList.add('vk-float-slow');

  /* ---------- Why choose us ---------- */
  tag('#why-us article', 'up');

  /* ---------- Our impact ---------- */
  tag('#impact .flex.flex-col.items-center', 'zoom');

  /* ---------- Programs ---------- */
  tag('#programs article', 'up');
  tag('#programs .bg-brand-navy', 'up');

  /* ---------- Learning pathways ---------- */
  tag('#pathways ol > li', 'zoom');

  /* ---------- Gallery ---------- */
  tag('#gallery ul > li', 'zoom');

  /* ---------- Testimonials ---------- */
  tag('#testimonials [data-track]', 'up');
  var controls = document.querySelector('#testimonials [data-prev]');
  if (controls && controls.parentElement) {
    controls.parentElement.dataset.rv = '1';
    controls.parentElement.classList.add('rv', 'rv-up');
    io.observe(controls.parentElement);
  }

  /* ---------- Admission form ---------- */
  tag('#admission .shadow-xl > div:nth-child(1)', 'left');
  tag('#admission .shadow-xl > div:nth-child(2)', 'right');

  /* ---------- Scroll progress bar ---------- */
  var bar = document.createElement('div');
  bar.id = 'vk-progress';
  bar.setAttribute('aria-hidden', 'true');
  document.body.appendChild(bar);
  var ticking = false;
  function updateBar() {
    var max = document.documentElement.scrollHeight - window.innerHeight;
    bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, window.scrollY / max) : 0) + ')';
    ticking = false;
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(updateBar); }
  }, { passive: true });
  updateBar();
})();