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
*/
$gallery = [
  ['src' => './assets/g1.jpeg', 'title' => 'Story time circle',      'cat' => 'Preschool',  'pos' => '50% 40%'],
  ['src' => './assets/g2.jpg', 'title' => 'Sunny day on the slides','cat' => 'Playground', 'pos' => '50% 25%'],
  ['src' => './assets/g3.jpg', 'title' => 'Tiny hands, big art',    'cat' => 'Nursery',    'pos' => '50% 40%'],
  ['src' => './assets/g4.jpg', 'title' => 'Lunch with friends',     'cat' => 'Daycare',    'pos' => '50% 35%'],
  ['src' => './assets/g5.webp', 'title' => 'Learning letters',       'cat' => 'Preschool',  'pos' => '50% 55%'],
  ['src' => './assets/g6.jpg', 'title' => 'Annual day celebration', 'cat' => 'Events',     'pos' => '50% 0%'],
  ['src' => './assets/g6.png', 'title' => 'Garden exploration',     'cat' => 'Playground', 'pos' => '50% 70%'],
  ['src' => './assets/g8.jpg', 'title' => 'Nap time cuddles',       'cat' => 'Daycare',    'pos' => '50% 40%'],
];

// Bento tile sizes (mobile = 2 columns, md and up = 4 columns). Pattern repeats every 8 tiles.
$spans = [
  0 => 'col-span-2 row-span-2',                        // big square
  1 => '',                                             // small
  2 => 'row-span-2',                                   // tall
  3 => '',                                             // small
  4 => 'col-span-2 md:col-span-1 md:row-span-2',       // wide on mobile, tall on desktop
  5 => 'row-span-2 md:row-span-1 md:col-span-2',       // tall on mobile, wide on desktop
  6 => 'md:row-span-2',                                // small on mobile, tall on desktop
  7 => 'md:col-span-2',                                // small on mobile, wide on desktop
];

// Soft background behind each photo (also the placeholder if a photo is missing)
$tints = ['bg-[#f0f9e6]', 'bg-[#fff6dc]', 'bg-[#f1eafa]', 'bg-[#e8f5ff]'];
?>
<!-- Uses the same Tailwind setup + brand colors (navy, purple, green) as your index.php -->
<section id="gallery" aria-labelledby="gallery-heading" class="relative overflow-hidden bg-white py-14 sm:py-16 lg:py-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
      <div class="max-w-xl">
        <span class="inline-block rounded-full bg-brand-green/15 px-4 py-1.5 text-xs font-semibold text-brand-navy sm:text-sm">
          Gallery
        </span>
        <h2 id="gallery-heading" class="mt-4 text-2xl font-extrabold leading-tight text-brand-navy sm:text-3xl lg:text-4xl">
          Little Moments, <span class="text-brand-purple">Big Smiles</span>
        </h2>
        <p class="mt-3 text-sm leading-relaxed text-brand-navy/80 sm:text-base">
          A peek into the happy days, creative play and joyful learning at VIKcare.
        </p>
      </div>

      <a href="#" class="inline-flex w-fit items-center gap-2 rounded-full border-2 border-brand-navy px-6 py-2.5 text-sm font-semibold text-brand-navy transition hover:bg-brand-navy hover:text-white">
        View Full Gallery
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
      </a>
    </div>

    <!-- Bento grid -->
    <ul class="mt-8 grid auto-rows-[130px] grid-flow-dense grid-cols-2 gap-3 sm:mt-10 sm:auto-rows-[180px] sm:gap-4 md:grid-cols-4 lg:auto-rows-[230px]">
      <?php foreach ($gallery as $i => $g): ?>
      <li class="<?= $spans[$i % 8] ?>">
        <button type="button" data-open="<?= $i ?>" aria-label="View photo: <?= htmlspecialchars($g['title']) ?>"
                class="group relative block h-full w-full overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] <?= $tints[$i % 4] ?> text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-purple/40">
          <img src="<?= htmlspecialchars($g['src']) ?>" alt="<?= htmlspecialchars($g['title']) ?>" loading="lazy"
               onerror="this.style.display='none'"
               style="object-position: <?= htmlspecialchars($g['pos'] ?? '50% 30%') ?>"
               class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" />

          <!-- Title (desktop hover) -->
          <span class="pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-2 bg-gradient-to-t from-brand-navy/80 to-transparent px-5 pt-14 opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100 group-focus-visible:translate-y-0 group-focus-visible:opacity-100 lg:block">
            <span class="block px-0 pb-9 text-sm font-bold text-white"><?= htmlspecialchars($g['title']) ?></span>
          </span>

          <!-- Category chip (always visible, works on touch screens; sits above the overlay) -->
          <span class="absolute bottom-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-semibold text-brand-navy sm:text-xs">
            <?= htmlspecialchars($g['cat']) ?>
          </span>
        </button>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- Photo viewer (opens when a photo is clicked) -->
  <div data-lb class="fixed inset-0 z-[100] hidden items-center justify-center bg-brand-navy/95 p-4" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button type="button" data-lb-close aria-label="Close viewer"
            class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white hover:text-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40">
      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>

    <button type="button" data-lb-prev aria-label="Previous photo"
            class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white hover:text-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 sm:left-6">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6"/></svg>
    </button>

    <figure class="flex max-h-full max-w-5xl flex-col items-center">
      <img data-lb-img src="" alt="" class="max-h-[75vh] w-auto max-w-full rounded-2xl object-contain" />
      <figcaption class="mt-4 text-center text-white">
        <span data-lb-cat class="block text-[11px] font-semibold uppercase tracking-wider text-brand-green"></span>
        <span data-lb-title class="mt-1 block text-lg font-bold"></span>
        <span data-lb-count class="mt-1 block text-xs text-white/70"></span>
      </figcaption>
    </figure>

    <button type="button" data-lb-next aria-label="Next photo"
            class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white hover:text-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 sm:right-6">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
    </button>
  </div>
</section>

<script>
  (function () {
    var root = document.getElementById('gallery');
    if (!root) return;

    var items = <?= json_encode($gallery, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;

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