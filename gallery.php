<?php
/*
  ===== GALLERY (BENTO GRID) =====
  Edit the list below to change photos, titles and categories.
  The grid is designed for 8 photos. If you add more, the layout pattern repeats every 8 photos.
  Put your photos in the assets folder (for example ./assets/gallery-1.jpg).

  'pos' (optional) = which part of the photo stays visible when it is cropped to fit its tile.
  Format: 'x% y%'. Use a small y (like '50% 0%') to keep the TOP of the photo (faces),
  a big y (like '50% 100%') to keep the BOTTOM, and '50% 50%' for the center.
  If 'pos' is not set, '50% 30%' is used, which suits photos of people.

  Needs the Oswald font + the "display" font family in your <head> (same as the other sections).
*/
$gallery = [
  ['src' => './assets/g1.jpeg', 'title' => 'Story time circle',      'cat' => 'Preschool',  'pos' => '50% 40%'],
  ['src' => './assets/g2.jpg', 'title' => 'Sunny day on the slides','cat' => 'Playground', 'pos' => '50% 25%'],
  ['src' => './assets/g3.jpg', 'title' => 'Tiny hands, big art',    'cat' => 'Nursery',    'pos' => '50% 40%'],
  ['src' => './assets/g4.jpg', 'title' => 'Lunch with friends',     'cat' => 'Daycare',    'pos' => '50% 35%'],
  ['src' => './assets/g5.webp', 'title' => 'Learning letters',       'cat' => 'Preschool',  'pos' => '50% 55%'],
  ['src' => './assets/g6.png', 'title' => 'Annual day celebration', 'cat' => 'Events',     'pos' => '50% 0%'],
  ['src' => './assets/g6.jpg', 'title' => 'Garden exploration',     'cat' => 'Playground', 'pos' => '50% 70%'],
  ['src' => './assets/g8.jpg', 'title' => 'Nap time cuddles',       'cat' => 'Daycare',    'pos' => '50% 40%'],
];

// Bento tile sizes (tablet and desktop only = 4 columns). Pattern repeats every 8 tiles.
// On phones the gallery is a swipeable carousel instead.
$spans = [
  0 => 'md:col-span-2 md:row-span-2', // big square
  1 => '',                            // small
  2 => 'md:row-span-2',               // tall
  3 => '',                            // small
  4 => 'md:row-span-2',               // tall
  5 => 'md:col-span-2',               // wide
  6 => 'md:row-span-2',               // tall
  7 => 'md:col-span-2',               // wide
];

// Neutral background behind each photo (also the placeholder if a photo is missing)
$tints = ['bg-[#f4f4f6]', 'bg-[#ebebef]'];
?>
<section id="gallery" aria-labelledby="gallery-heading" class="relative overflow-hidden bg-white py-14 sm:py-16 lg:py-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="mx-auto max-w-2xl text-center">
      <h2 id="gallery-heading" class="font-display text-2xl font-normal uppercase tracking-[0.2em] text-brand-navy sm:text-3xl sm:tracking-[0.3em]">
        Our Gallery
      </h2>
      <div class="mx-auto mt-4 h-0.5 w-14 bg-brand-purple sm:w-16"></div>
      <p class="mt-6 text-lg font-bold text-brand-navy sm:text-xl">Little moments, big smiles</p>
      <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-brand-navy/75 sm:text-base">
        A peek into the happy days, creative play and joyful learning at VIKcare.
      </p>
    </div>

    <!-- ===== PHONES ONLY: swipeable carousel ===== -->
    <div class="mt-10 md:hidden" role="region" aria-roledescription="carousel" aria-label="Photo gallery">
      <ul data-track class="-mx-4 flex snap-x snap-mandatory scroll-pl-4 gap-3 overflow-x-auto scroll-smooth px-4 pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        <?php foreach ($gallery as $i => $g): ?>
        <li class="shrink-0 basis-[80%] snap-start">
          <button type="button" data-open="<?= $i ?>" aria-label="View photo: <?= htmlspecialchars($g['title']) ?>"
                  class="group relative block aspect-[4/5] w-full overflow-hidden shadow-md shadow-brand-navy/10 <?= $tints[$i % 2] ?> text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-purple/40">
            <img src="<?= htmlspecialchars($g['src']) ?>" alt="<?= htmlspecialchars($g['title']) ?>" loading="lazy"
                 onerror="this.style.display='none'"
                 style="object-position: <?= htmlspecialchars($g['pos'] ?? '50% 30%') ?>"
                 class="absolute inset-0 h-full w-full object-cover" />
            <span class="absolute inset-x-0 bottom-0 border-b-4 border-brand-purple bg-gradient-to-t from-brand-navy/85 via-brand-navy/40 to-transparent px-4 pb-4 pt-14">
              <span class="block font-display text-xs font-normal uppercase tracking-[0.2em] text-brand-green"><?= htmlspecialchars($g['cat']) ?></span>
              <span class="mt-1 block font-display text-lg font-normal uppercase tracking-[0.1em] text-white"><?= htmlspecialchars($g['title']) ?></span>
            </span>
          </button>
        </li>
        <?php endforeach; ?>
      </ul>

      <!-- Progress bar -->
      <div class="mt-5 h-0.5 w-full overflow-hidden bg-brand-navy/10" aria-hidden="true">
        <div data-progress class="h-full bg-brand-purple transition-[margin] duration-150" style="width:30%"></div>
      </div>
    </div>

    <!-- ===== TABLET + DESKTOP: bento grid ===== -->
    <ul class="mt-12 hidden auto-rows-[180px] grid-flow-dense gap-4 md:grid md:grid-cols-4 lg:auto-rows-[230px]">
      <?php foreach ($gallery as $i => $g): ?>
      <li class="<?= $spans[$i % 8] ?>">
        <button type="button" data-open="<?= $i ?>" aria-label="View photo: <?= htmlspecialchars($g['title']) ?>"
                class="group relative block h-full w-full overflow-hidden <?= $tints[$i % 2] ?> text-left shadow-sm transition duration-300 hover:shadow-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-purple/40">
          <img src="<?= htmlspecialchars($g['src']) ?>" alt="<?= htmlspecialchars($g['title']) ?>" loading="lazy"
               onerror="this.style.display='none'"
               style="object-position: <?= htmlspecialchars($g['pos'] ?? '50% 30%') ?>"
               class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" />

          <!-- Title (desktop hover) -->
          <span class="pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-2 border-b-4 border-brand-purple bg-gradient-to-t from-brand-navy/85 to-transparent px-5 pt-14 opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100 group-focus-visible:translate-y-0 group-focus-visible:opacity-100 lg:block">
            <span class="block pb-12 font-display text-base font-normal uppercase tracking-[0.1em] text-white"><?= htmlspecialchars($g['title']) ?></span>
          </span>

          <!-- Category label (sits above the overlay) -->
          <span class="absolute bottom-3 left-3 bg-white px-3 py-1 font-display text-[11px] font-normal uppercase tracking-[0.18em] text-brand-navy">
            <?= htmlspecialchars($g['cat']) ?>
          </span>
        </button>
      </li>
      <?php endforeach; ?>
    </ul>

    <!-- View all -->
    <div class="mt-10 text-center sm:mt-12">
      <a href="#" class="inline-flex w-full items-center justify-center border-2 border-brand-navy px-8 py-3.5 font-display text-sm font-medium uppercase tracking-[0.2em] text-brand-navy transition hover:bg-brand-navy hover:text-white sm:w-auto">
        View Full Gallery
      </a>
    </div>
  </div>

  <!-- Photo viewer (opens when a photo is clicked) -->
  <div data-lb class="fixed inset-0 z-[100] hidden items-center justify-center bg-brand-navy/95 p-4" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button type="button" data-lb-close aria-label="Close viewer"
            class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center bg-white/10 text-white transition hover:bg-white hover:text-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40">
      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>

    <button type="button" data-lb-prev aria-label="Previous photo"
            class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center bg-white/10 text-white transition hover:bg-white hover:text-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 sm:left-6">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6"/></svg>
    </button>

    <figure class="flex max-h-full max-w-5xl flex-col items-center">
      <img data-lb-img src="" alt="" class="max-h-[75vh] w-auto max-w-full object-contain" />
      <figcaption class="mt-4 text-center text-white">
        <span data-lb-cat class="block font-display text-xs font-normal uppercase tracking-[0.2em] text-brand-green"></span>
        <span data-lb-title class="mt-1 block font-display text-xl font-normal uppercase tracking-[0.1em]"></span>
        <span data-lb-count class="mt-1 block text-xs text-white/70"></span>
      </figcaption>
    </figure>

    <button type="button" data-lb-next aria-label="Next photo"
            class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center bg-white/10 text-white transition hover:bg-white hover:text-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 sm:right-6">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
    </button>
  </div>
</section>

<script>
  (function () {
    var root = document.getElementById('gallery');
    if (!root) return;

    var items = <?= json_encode($gallery, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;

    /* ---------- Phone carousel progress bar ---------- */
    var track = root.querySelector('[data-track]');
    var bar = root.querySelector('[data-progress]');
    function updateBar() {
      if (!track || !bar || track.offsetParent === null) return;
      var max = Math.max(0, track.scrollWidth - track.clientWidth);
      var w = Math.max(15, Math.min(100, (track.clientWidth / track.scrollWidth) * 100));
      var progress = max > 0 ? track.scrollLeft / max : 0;
      bar.style.width = w + '%';
      bar.style.marginLeft = (progress * (100 - w)) + '%';
    }
    if (track) {
      var ticking = false;
      track.addEventListener('scroll', function () {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(function () { updateBar(); ticking = false; });
      }, { passive: true });
      window.addEventListener('resize', updateBar);
      updateBar();
    }

    var lb = root.querySelector('[data-lb]');
    var lbImg = lb.querySelector('[data-lb-img]');
    var lbCat = lb.querySelector('[data-lb-cat]');
    var lbTitle = lb.querySelector('[data-lb-title]');
    var lbCount = lb.querySelector('[data-lb-count]');
    var closeBtn = lb.querySelector('[data-lb-close]');
    var index = 0;
    var lastFocus = null;

    function show(i) {
      index = (i + items.length) % items.length;
      var it = items[index];
      lbImg.src = it.src;
      lbImg.alt = it.title;
      lbCat.textContent = it.cat;
      lbTitle.textContent = it.title;
      lbCount.textContent = (index + 1) + ' / ' + items.length;
    }
    function open(i) {
      lastFocus = document.activeElement;
      show(i);
      lb.classList.remove('hidden');
      lb.classList.add('flex');
      document.body.style.overflow = 'hidden';
      closeBtn.focus();
    }
    function close() {
      lb.classList.add('hidden');
      lb.classList.remove('flex');
      document.body.style.overflow = '';
      if (lastFocus) lastFocus.focus();
    }

    root.querySelectorAll('[data-open]').forEach(function (btn) {
      btn.addEventListener('click', function () { open(parseInt(btn.dataset.open, 10)); });
    });
    closeBtn.addEventListener('click', close);
    lb.querySelector('[data-lb-prev]').addEventListener('click', function () { show(index - 1); });
    lb.querySelector('[data-lb-next]').addEventListener('click', function () { show(index + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });

    document.addEventListener('keydown', function (e) {
      if (lb.classList.contains('hidden')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(index - 1);
      if (e.key === 'ArrowRight') show(index + 1);
    });

    // Swipe left/right inside the viewer (phones)
    var startX = null;
    lb.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
      if (startX === null) return;
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
      startX = null;
    }, { passive: true });
  })();
</script>