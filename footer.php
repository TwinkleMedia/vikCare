<!-- ===== FOOTER ===== -->
<!-- Uses the same Tailwind setup + brand colors (navy, purple, green) as your index.php -->
<footer class="relative mt-10 sm:mt-14" aria-label="Site footer">

  <!-- Small decorative dots -->
  <div class="absolute -top-5 left-[33%] z-10 hidden gap-1.5 sm:flex" aria-hidden="true">
    <span class="h-1.5 w-1.5 rounded-full bg-brand-purple"></span>
    <span class="h-1.5 w-1.5 rounded-full bg-brand-purple"></span>
    <span class="h-1.5 w-1.5 rounded-full bg-brand-purple/40"></span>
  </div>

  <!-- Top waves: purple one peeks out behind the navy one -->
  <div class="relative" aria-hidden="true">
    <svg class="absolute inset-x-0 -top-2 block h-8 w-full text-brand-purple sm:-top-3 sm:h-12 lg:h-14" viewBox="0 0 1440 60" preserveAspectRatio="none" fill="currentColor">
      <path d="M0 60V22C160 38 300 40 460 24S760-2 940 12s330 22 500 4V60z"/>
    </svg>
    <svg class="relative block h-8 w-full text-brand-navy sm:h-12 lg:h-14" viewBox="0 0 1440 60" preserveAspectRatio="none" fill="currentColor">
      <path d="M0 60V34C120 8 260 6 420 22s320 32 480 14 330-34 540-8V60z"/>
    </svg>
  </div>

  <!-- Main navy area -->
  <div class="bg-brand-navy text-white">
    <div class="mx-auto max-w-7xl px-4 pb-6 pt-2 sm:px-6 lg:px-8">

      <!-- Row 1: logo | links | social -->
      <div class="flex flex-col items-center gap-6 lg:flex-row lg:justify-between lg:gap-8">

        <!-- Logo -->
        <a href="./index.php" class="flex shrink-0 items-center lg:border-r lg:border-white/30 lg:pr-8" aria-label="VIKcare home">
          <!-- brightness-0 + invert turns a colored logo white. Remove these two classes if you have a white logo file. -->
         <img src="./assets/viccareLOGO.png" alt="VIKcare - Nurture, Learn, Grow" class="h-16 w-auto brightness-0 invert sm:h-20 lg:h-24" />
        </a>

        <!-- Navigation -->
        <nav aria-label="Footer navigation" class="w-full lg:w-auto">
          <ul class="flex flex-wrap items-center justify-center gap-x-5 gap-y-3 text-sm lg:gap-x-0">
            <li class="lg:px-5"><a href="./index.php" class="transition hover:text-brand-green">Home</a></li>
            <li class="lg:border-l lg:border-white/30 lg:px-5"><a href="#about" class="transition hover:text-brand-green">About</a></li>
            <li class="lg:border-l lg:border-white/30 lg:px-5"><a href="#programs" class="transition hover:text-brand-green">Programs</a></li>
            <li class="lg:border-l lg:border-white/30 lg:px-5"><a href="#impact" class="transition hover:text-brand-green">Our Impact</a></li>
            <li class="lg:border-l lg:border-white/30 lg:px-5"><a href="#" class="transition hover:text-brand-green">Get Involved</a></li>
            <li class="lg:border-l lg:border-white/30 lg:px-5"><a href="#" class="transition hover:text-brand-green">Gallery</a></li>
            <li class="lg:border-l lg:border-white/30 lg:px-5"><a href="#" class="transition hover:text-brand-green">Contact</a></li>
          </ul>
        </nav>

        <!-- Social icons -->
        <div class="flex items-center gap-3">
          <a href="#" aria-label="Facebook" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-navy transition hover:-translate-y-0.5 hover:bg-brand-green hover:text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 8h2V5h-2.5C11 5 10 6.5 10 8.5V10H8v3h2v6h3v-6h2.2l.4-3H13V8.7c0-.5.2-.7.8-.7z"/></svg>
          </a>
          <a href="#" aria-label="Instagram" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-navy transition hover:-translate-y-0.5 hover:bg-brand-green hover:text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.6"/><circle cx="17" cy="7" r="1" fill="currentColor" stroke="none"/></svg>
          </a>
          <a href="#" aria-label="YouTube" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-navy transition hover:-translate-y-0.5 hover:bg-brand-green hover:text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="3.5" fill="currentColor"/><path d="M10.5 9.5l4 2.5-4 2.5z" fill="#fff"/></svg>
          </a>
          <a href="#" aria-label="LinkedIn" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-navy transition hover:-translate-y-0.5 hover:bg-brand-green hover:text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 10h3v9H6zM7.5 5.5a1.7 1.7 0 110 3.4 1.7 1.7 0 010-3.4zM11 10h2.9v1.3c.5-.9 1.6-1.5 3-1.5 3 0 3.6 2 3.6 4.5V19h-3v-4.3c0-1 0-2.3-1.4-2.3s-1.6 1.1-1.6 2.2V19H11z"/></svg>
          </a>
        </div>
      </div>

      <!-- Divider -->
      <div class="mt-6 border-t border-white/20"></div>

      <!-- Row 2: copyright | tagline -->
      <div class="mt-4 flex flex-col items-center justify-between gap-2 text-center text-xs text-white/85 sm:flex-row sm:text-left">
        <p>&copy; <?= date('Y') ?> VIKcare. All rights reserved.</p>
        <p class="font-medium tracking-wide">Nurture &bull; Learn &bull; Grow</p>
      </div>

    </div>
  </div>

  <!-- Bottom green wave strip -->
  <svg class="block h-4 w-full bg-brand-navy text-brand-green sm:h-5" viewBox="0 0 1440 40" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
    <path d="M0 22C180 2 360 2 540 16s360 24 540 8 270-18 360-10V40H0z"/>
  </svg>
</footer>