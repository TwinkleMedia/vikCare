<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vikcare - HOME</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="./animations.css">
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&display=swap" rel="stylesheet" />
  <script src="./animations.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Figtree', 'sans-serif']
          },
          colors: {
            brand: {
              navy: '#1d2a5b',
              purple: '#6b3fa0',
              green: '#79b83b'
            },
          },
        },
      },
    };
  </script>
</head>

<body>
  <?php
  include "./navbar.php"
  ?>

  <!-- ===== HERO (copy from here to the closing </section> tags) ===== -->
  <section class="relative isolate flex flex-col overflow-hidden bg-white">

    <!-- Background image: stacked on top for mobile, full-bleed behind text from md up -->
    <div class="relative h-64 w-full sm:h-80 md:absolute md:inset-0 md:-z-10 md:h-auto">
      <img
        src="./assets/hero-main.jpg"
        alt="Smiling child"
        class="h-full w-full object-cover object-[70%_center] md:object-right" />
      <!-- White fade from the left so text stays readable (desktop/tablet) -->
      <div class="absolute inset-0 hidden bg-gradient-to-r from-white from-35% via-white/85 via-50% to-transparent md:block lg:from-40% lg:via-white/80 lg:via-55%"></div>
      <!-- Soft fade into the page on mobile -->
      <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white to-transparent md:hidden"></div>
    </div>

    <!-- Text -->
    <div class="mx-auto w-full max-w-7xl px-5 pb-16 pt-6 sm:px-6 md:py-24 lg:px-8 lg:py-32 xl:py-36">
      <div class="md:max-w-[58%] lg:max-w-[52%]">

        <h1 class="font-display text-xl font-normal uppercase leading-[1.3] tracking-[0.12em] text-brand-navy sm:text-2xl sm:tracking-[0.16em] lg:text-4xl lg:tracking-[0.18em] xl:text-[42px]">
          Every Child Deserves a Brighter Tomorrow
        </h1>

        <div class="mt-6 h-0.5 w-14 bg-brand-navy sm:mt-8 sm:w-16"></div>

        <p class="mt-6 max-w-md font-display text-xs font-normal uppercase leading-loose tracking-[0.22em] text-brand-navy sm:mt-8 sm:text-sm sm:tracking-[0.25em] lg:text-[15px]">
          Creating opportunities to nurture potential, inspire learning and encourage growth.
        </p>

        <a href="#"
          class="mt-8 inline-flex w-full items-center  justify-center bg-brand-purple px-10 py-4 font-display text-sm font-medium uppercase tracking-[0.25em] text-white transition hover:bg-brand-navy sm:mt-10 sm:w-auto sm:py-5">
          Explore Programs
        </a>

      </div>
    </div>
  </section>

  <!-- ===== END HERO ===== -->


<!-- ===== ABOUT (copy from here to END ABOUT) ===== -->
<!-- Needs the Oswald font + "display" font family from the <head> above -->
<section id="about" aria-labelledby="about-heading" class="overflow-hidden bg-white py-16 sm:py-20 lg:py-24">
  <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
    <div class="grid items-center gap-14 lg:grid-cols-2 lg:gap-20">

      <!-- Left: framed photo -->
      <div class="relative mx-auto w-full max-w-xl pb-6 lg:max-w-none">

        <!-- offset colour block behind the photo -->
        <div class="absolute -bottom-0 -left-3 h-3/4 w-3/4 bg-brand-green/25 sm:-left-5" aria-hidden="true"></div>

        <!-- photo -->
        <div class="relative overflow-hidden shadow-xl shadow-brand-navy/10">
          <img
            src="./assets/aboutImg.png"
            alt="Smiling children giving a thumbs up in a classroom"
            loading="lazy"
            class="aspect-[4/3] w-full object-cover object-center" />
        </div>

        <!-- illustration card (top right corner) -->
        <div class="absolute -right-2 -top-5 hidden h-28 w-28 items-center justify-center bg-white p-2 shadow-lg ring-1 ring-black/5 sm:flex lg:-right-5" aria-hidden="true">
          <img src="./assets/About2.png" alt="" loading="lazy" class="h-full w-full object-contain" />
        </div>

        <!-- tagline badge (bottom right corner) -->
        <div class="absolute bottom-0 right-3 bg-brand-navy px-5 py-4 text-white shadow-xl sm:right-6 sm:px-7">
          <p class="font-display text-base font-normal uppercase tracking-[0.2em] sm:text-lg">Nurture</p>
          <p class="font-display text-base font-normal uppercase tracking-[0.2em] text-brand-green sm:text-lg">Learn &middot; Grow</p>
        </div>
      </div>

      <!-- Right: content -->
      <div>
        <h2 id="about-heading" class="font-display text-2xl font-normal uppercase tracking-[0.2em] text-brand-navy sm:text-3xl sm:tracking-[0.3em]">
          About VIKcare
        </h2>
        <div class="mt-4 h-0.5 w-14 bg-brand-purple sm:w-16"></div>

        <h3 class="mt-6 text-xl font-bold leading-snug text-brand-navy sm:text-2xl">
          Building a kinder, brighter and more inclusive world
        </h3>

        <p class="mt-4 max-w-xl text-sm leading-relaxed text-brand-navy/75 sm:text-base">
          At VIKcare, we believe in the power of care, education and opportunity.
          Our mission is to support every child in achieving their full potential:
          to learn, to grow and to thrive.
        </p>

        <!-- Highlights -->
        <ul class="mt-8 space-y-5">

          <li class="flex gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center bg-brand-purple/10 text-brand-purple">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21s-7-4.4-9.3-9.2C1.2 8.5 3 5 6.4 5c2 0 3.4 1 4.1 2.3h3C14.2 6 15.6 5 17.6 5c3.4 0 5.2 3.5 3.7 6.8C19 16.600 12 21 12 21z" />
              </svg>
            </span>
            <div>
              <h4 class="font-display text-base font-medium uppercase tracking-[0.12em] text-brand-navy">Care</h4>
              <p class="mt-1 text-sm leading-relaxed text-brand-navy/70">A warm, safe space where every child feels valued and supported.</p>
            </div>
          </li>

          <li class="flex gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center bg-brand-purple/10 text-brand-purple">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 6C9.500 4 6 4 3 5v14c3-1 6.500-1 9 1 2.500-2 6-2 9-1V5c-3-1-6.500-1-9 1zM12 6v14" />
              </svg>
            </span>
            <div>
              <h4 class="font-display text-base font-medium uppercase tracking-[0.12em] text-brand-navy">Education</h4>
              <p class="mt-1 text-sm leading-relaxed text-brand-navy/70">Joyful, hands-on learning that builds skills for a better future.</p>
            </div>
          </li>

          <li class="flex gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center bg-brand-purple/10 text-brand-purple">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21V11M12 11C12 7 9 5 5 5c0 4 3 6 7 6zM12 14c0-3 2.500-5 6-5 0 3.500-2.500 5-6 5z" />
              </svg>
            </span>
            <div>
              <h4 class="font-display text-base font-medium uppercase tracking-[0.12em] text-brand-navy">Opportunity</h4>
              <p class="mt-1 text-sm leading-relaxed text-brand-navy/70">Equal chances for every child to explore, grow and thrive.</p>
            </div>
          </li>

        </ul>

        <a href="#"
          class="mt-9 inline-flex w-full items-center justify-center bg-brand-purple px-8 py-3.5 font-display text-sm font-medium uppercase tracking-[0.2em] text-white transition hover:bg-brand-navy sm:w-fit">
          Know more
        </a>
      </div>

    </div>
  </div>
</section>
<!-- ===== END ABOUT ===== -->



<!-- ===== WHY CHOOSE US (copy from here to END WHY) ===== -->
<!-- Needs the Oswald font + "display" font family from the <head> above -->
<section id="why-us" aria-labelledby="why-heading" class="overflow-hidden bg-white py-14 sm:py-16 lg:py-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <!-- Heading -->
    <div class="mx-auto max-w-2xl text-center">
      <h2 id="why-heading" class="font-display text-2xl font-normal uppercase tracking-[0.2em] text-brand-navy sm:text-3xl sm:tracking-[0.3em]">
        Why Choose Us
      </h2>
      <div class="mx-auto mt-4 h-0.5 w-14 bg-brand-purple sm:w-16"></div>
      <p class="mt-6 text-lg font-bold text-brand-navy sm:text-xl">A strong start and a bright path ahead</p>
      <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-brand-navy/75 sm:text-base">
        Four things every parent can count on when their child joins VIKcare.
      </p>
    </div>

    <!-- Cards -->
    <div class="mt-10 grid grid-cols-1 gap-5 sm:mt-12 sm:grid-cols-2 sm:gap-6 xl:grid-cols-4">

      <!-- 1. Curriculum -->
      <article class="group relative border-t-4 border-brand-green bg-[#f4f4f6] p-6 transition duration-300 hover:-translate-y-1 hover:bg-brand-navy hover:shadow-xl sm:p-8">
        <span class="absolute right-5 top-4 font-display text-4xl font-normal text-brand-navy/10 transition group-hover:text-white/15" aria-hidden="true">01</span>
        <span class="flex h-14 w-14 items-center justify-center bg-brand-purple text-white transition group-hover:bg-brand-green">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3c2.800 2.500 4 5.500 4 9s-1.200 6.500-4 9c-2.800-2.500-4-5.500-4-9s1.200-6.500 4-9z" />
          </svg>
        </span>
        <h3 class="mt-6 font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy transition group-hover:text-white sm:text-xl">International Curriculum</h3>
        <p class="mt-3 text-sm leading-relaxed text-brand-navy/70 transition group-hover:text-white/80">
          Designed by experienced educators from Singapore and India, our curriculum follows the Multiple Intelligence approach. Every child learns in the way that suits them best, instead of being limited to a single style.
        </p>
      </article>

      <!-- 2. Teachers -->
      <article class="group relative border-t-4 border-brand-green bg-[#f4f4f6] p-6 transition duration-300 hover:-translate-y-1 hover:bg-brand-navy hover:shadow-xl sm:p-8">
        <span class="absolute right-5 top-4 font-display text-4xl font-normal text-brand-navy/10 transition group-hover:text-white/15" aria-hidden="true">02</span>
        <span class="flex h-14 w-14 items-center justify-center bg-brand-purple text-white transition group-hover:bg-brand-green">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 9l10-5 10 5-10 5z" /><path d="M6 11.500V16c0 1.500 2.700 3 6 3s6-1.500 6-3v-4.500M22 9v6" />
          </svg>
        </span>
        <h3 class="mt-6 font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy transition group-hover:text-white sm:text-xl">Skilled Teachers</h3>
        <p class="mt-3 text-sm leading-relaxed text-brand-navy/70 transition group-hover:text-white/80">
          Our teachers hold ECCED qualifications and are dedicated to meeting each child's learning needs. They also join training sessions every quarter, so your child gets a confident start and a clear path ahead.
        </p>
      </article>

      <!-- 3. Meals -->
      <article class="group relative border-t-4 border-brand-green bg-[#f4f4f6] p-6 transition duration-300 hover:-translate-y-1 hover:bg-brand-navy hover:shadow-xl sm:p-8">
        <span class="absolute right-5 top-4 font-display text-4xl font-normal text-brand-navy/10 transition group-hover:text-white/15" aria-hidden="true">03</span>
        <span class="flex h-14 w-14 items-center justify-center bg-brand-purple text-white transition group-hover:bg-brand-green">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 7c-2-2-6-1.500-7 2-1 3.500 1 9 4 11 1.500 1 2 .5 3 .5s1.500.5 3-.5c3-2 5-7.500 4-11-1-3.500-5-4-7-2z" /><path d="M12 7c0-2 1-4 3-5" />
          </svg>
        </span>
        <h3 class="mt-6 font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy transition group-hover:text-white sm:text-xl">Nutritious Meal Plans</h3>
        <p class="mt-3 text-sm leading-relaxed text-brand-navy/70 transition group-hover:text-white/80">
          Growing children need balanced food to stay healthy and full of energy. Our menus are planned by qualified nutritionists to match their daily nutrition and energy needs.
        </p>
      </article>

      <!-- 4. Safety -->
      <article class="group relative border-t-4 border-brand-green bg-[#f4f4f6] p-6 transition duration-300 hover:-translate-y-1 hover:bg-brand-navy hover:shadow-xl sm:p-8">
        <span class="absolute right-5 top-4 font-display text-4xl font-normal text-brand-navy/10 transition group-hover:text-white/15" aria-hidden="true">04</span>
        <span class="flex h-14 w-14 items-center justify-center bg-brand-purple text-white transition group-hover:bg-brand-green">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3l8 3v6c0 5-3.500 8-8 9-4.500-1-8-4-8-9V6z" /><path d="M8.500 12l2.500 2.500 4.500-5" />
          </svg>
        </span>
        <h3 class="mt-6 font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy transition group-hover:text-white sm:text-xl">Safety, Security &amp; Hygiene</h3>
        <p class="mt-3 text-sm leading-relaxed text-brand-navy/70 transition group-hover:text-white/80">
          Child safety comes first. All our staff are POCSO trained, parents can check in on their child at any time through live CCTV access, and every centre follows strict hygiene standards.
        </p>
      </article>

    </div>
  </div>
</section>
<!-- ===== END WHY ===== -->

  <!-- ===== OUR IMPACT ===== -->
  <!-- Uses the same Tailwind setup + brand colors (navy, purple, green) as your index.php -->
  <!-- The wave edges use "text-white". Change that class if the sections around this one are not white. -->
  <section id="impact" aria-labelledby="impact-heading" class="relative bg-brand-navy py-16 text-white sm:py-20 lg:py-20">

    <!-- Top wave -->
    <svg class="absolute inset-x-0 top-0 block h-8 w-full text-white sm:h-12 lg:h-14" viewBox="0 0 1440 60" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
      <path d="M0 0h1440v28c-110 24-230 30-350 14S860 8 730 22 490 56 360 46 120 18 0 38z" />
    </svg>

    <!-- Bottom wave -->
    <svg class="absolute inset-x-0 bottom-0 block h-8 w-full rotate-180 text-white sm:h-12 lg:h-14" viewBox="0 0 1440 60" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
      <path d="M0 0h1440v28c-110 24-230 30-350 14S860 8 730 22 490 56 360 46 120 18 0 38z" />
    </svg>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid items-center gap-10 lg:grid-cols-[1fr_3fr] lg:gap-8">

        <!-- Title -->
        <div class="text-center lg:text-left">
          <h2 id="impact-heading" class="text-2xl font-extrabold sm:text-3xl">Our Impact</h2>
          <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-white/85 sm:text-base lg:mx-0">
            Together, we create lasting change.
          </p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 gap-y-10 lg:grid-cols-4 lg:gap-y-0">

          <!-- Children supported -->
          <div class="flex flex-col items-center px-3 text-center lg:border-l lg:border-white/25">
            <svg class="h-10 w-10 text-white sm:h-11 sm:w-11" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="20" cy="12" r="6" />
              <path d="M8 30h24M20 30v16M12 58l8-12 8 12" />
              <circle cx="46" cy="22" r="5" />
              <path d="M37 37h18M46 37v12M40 58l6-9 6 9" />
            </svg>
            <p class="mt-3 text-2xl font-extrabold sm:text-3xl"><span data-count="10000" data-suffix="+">10,000+</span></p>
            <p class="mt-1 text-xs text-white/80 sm:text-sm">Children Supported</p>
          </div>

          <!-- Learning programs -->
          <div class="flex flex-col items-center border-l border-white/25 px-3 text-center">
            <svg class="h-10 w-10 text-white sm:h-11 sm:w-11" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M32 14C24 8 12 8 4 12v38c8-4 20-4 28 2 8-6 20-6 28-2V12c-8-4-20-4-28 2zM32 14v38" />
              <path d="M11 22c5-1 10-1 15 1M11 31c5-1 10-1 15 1M53 22c-5-1-10-1-15 1M53 31c-5-1-10-1-15 1" stroke-width="2.5" />
            </svg>
            <p class="mt-3 text-2xl font-extrabold sm:text-3xl"><span data-count="500" data-suffix="+">500+</span></p>
            <p class="mt-1 text-xs text-white/80 sm:text-sm">Learning Programs</p>
          </div>

          <!-- Community partners -->
          <div class="flex flex-col items-center px-3 text-center lg:border-l lg:border-white/25">
            <svg class="h-10 w-10 text-white sm:h-11 sm:w-11" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M32 30s-12-7-12-15a7 7 0 0112-4 7 7 0 0112 4c0 8-12 15-12 15z" />
              <path d="M4 48l10-6 14 2h8a4 4 0 010 8H26M36 52l14-2 10-8a4 4 0 00-5-5l-12 6" />
            </svg>
            <p class="mt-3 text-2xl font-extrabold sm:text-3xl"><span data-count="100" data-suffix="+">100+</span></p>
            <p class="mt-1 text-xs text-white/80 sm:text-sm">Community Partners</p>
          </div>

          <!-- Positive impact -->
          <div class="flex flex-col items-center border-l border-white/25 px-3 text-center">
            <svg class="h-10 w-10 text-white sm:h-11 sm:w-11" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M20 8h24v16a12 12 0 01-24 0z" />
              <path d="M20 12H10v4a8 8 0 008 8M44 12h10v4a8 8 0 01-8 8" />
              <path d="M32 36v10M26 46h12v10H26zM22 58h20" />
            </svg>
            <p class="mt-3 text-2xl font-extrabold sm:text-3xl"><span data-count="95" data-suffix="%">95%</span></p>
            <p class="mt-1 text-xs text-white/80 sm:text-sm">Positive Impact</p>
          </div>

        </div>
      </div>
    </div>
  </section>



<!-- ===== OUR PROGRAMS (copy from here to END PROGRAMS) ===== -->
<!-- Needs the Oswald font + "display" font family from the <head> above -->
<section id="programs" aria-labelledby="programs-heading" class="bg-[#f4f4f6] py-14 sm:py-16 lg:py-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <!-- Heading -->
    <div class="mx-auto max-w-2xl text-center">
      <h2 id="programs-heading" class="font-display text-2xl font-normal uppercase tracking-[0.2em] text-brand-navy sm:text-3xl sm:tracking-[0.3em]">
        Our Programs
      </h2>
      <div class="mx-auto mt-4 h-0.5 w-14 bg-brand-purple sm:w-16"></div>
      <p class="mx-auto mt-6 max-w-xl text-sm leading-relaxed text-brand-navy/75 sm:text-base">
        Safe, joyful and caring programs designed to help children play, learn and grow,
        and to give parents complete peace of mind.
      </p>
    </div>

    <!-- Cards -->
    <div class="mt-10 grid grid-cols-1 gap-5 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">

      <!-- Infantcare -->
      <article class="group flex h-full gap-4 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:gap-5 sm:p-8">
        <svg class="mt-1 h-9 w-9 shrink-0 text-brand-purple sm:h-10 sm:w-10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M32 6c-3 0-4 2-4 4v2h8v-2c0-2-1-4-4-4z" />
          <rect x="22" y="12" width="20" height="6" rx="2" />
          <path d="M24 18h16v32a6 6 0 01-6 6h-4a6 6 0 01-6-6z" />
          <path d="M24 28h6M24 36h6M24 44h6" />
        </svg>
        <div class="flex min-w-0 flex-1 flex-col">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy sm:text-xl">Infantcare</h3>
          <p class="mt-3 text-sm leading-relaxed text-brand-navy/70">
            Safe, nurturing care for babies, with attentive caregivers, soothing routines and plenty of cuddles.
          </p>
          <a href="#" class="mt-auto inline-flex items-center gap-1.5 pt-5 font-display text-xs font-medium uppercase tracking-[0.15em] text-brand-navy transition group-hover:text-brand-purple">
            Read more
            <svg class="h-3.5 w-3.5 text-brand-purple transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
          </a>
        </div>
      </article>

      <!-- Playground -->
      <article class="group flex h-full gap-4 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:gap-5 sm:p-8">
        <svg class="mt-1 h-9 w-9 shrink-0 text-brand-purple sm:h-10 sm:w-10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M8 10h48" />
          <path d="M20 10v30M44 10v30" />
          <rect x="14" y="40" width="12" height="6" rx="3" />
          <rect x="38" y="40" width="12" height="6" rx="3" />
          <path d="M8 58h48" />
        </svg>
        <div class="flex min-w-0 flex-1 flex-col">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy sm:text-xl">Playground</h3>
          <p class="mt-3 text-sm leading-relaxed text-brand-navy/70">
            Active, safe play where children run, climb, laugh and make friends while building strength and confidence.
          </p>
          <a href="#" class="mt-auto inline-flex items-center gap-1.5 pt-5 font-display text-xs font-medium uppercase tracking-[0.15em] text-brand-navy transition group-hover:text-brand-purple">
            Read more
            <svg class="h-3.5 w-3.5 text-brand-purple transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
          </a>
        </div>
      </article>

      <!-- Nursery -->
      <article class="group flex h-full gap-4 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:gap-5 sm:p-8">
        <svg class="mt-1 h-9 w-9 shrink-0 text-brand-purple sm:h-10 sm:w-10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="14" cy="14" r="7" />
          <circle cx="50" cy="14" r="7" />
          <circle cx="32" cy="34" r="22" />
          <circle cx="24" cy="30" r="1.5" fill="currentColor" />
          <circle cx="40" cy="30" r="1.5" fill="currentColor" />
          <ellipse cx="32" cy="42" rx="7" ry="5" />
          <path d="M30 41h4" />
        </svg>
        <div class="flex min-w-0 flex-1 flex-col">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy sm:text-xl">Nursery</h3>
          <p class="mt-3 text-sm leading-relaxed text-brand-navy/70">
            Gentle, loving care for our youngest ones, with cuddles, songs and sensory play that spark curiosity.
          </p>
          <a href="#" class="mt-auto inline-flex items-center gap-1.5 pt-5 font-display text-xs font-medium uppercase tracking-[0.15em] text-brand-navy transition group-hover:text-brand-purple">
            Read more
            <svg class="h-3.5 w-3.5 text-brand-purple transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
          </a>
        </div>
      </article>

      <!-- Kindergarten -->
      <article class="group flex h-full gap-4 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:gap-5 sm:p-8">
        <svg class="mt-1 h-9 w-9 shrink-0 text-brand-purple sm:h-10 sm:w-10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M10 54l4-14L44 10l10 10L24 50z" />
          <path d="M38 16l10 10M14 40l10 10" />
          <path d="M10 54l5-1" />
        </svg>
        <div class="flex min-w-0 flex-1 flex-col">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy sm:text-xl">Kindergarten</h3>
          <p class="mt-3 text-sm leading-relaxed text-brand-navy/70">
            Structured, joyful learning in reading, writing, numbers and creativity that builds confidence for primary school.
          </p>
          <a href="#" class="mt-auto inline-flex items-center gap-1.5 pt-5 font-display text-xs font-medium uppercase tracking-[0.15em] text-brand-navy transition group-hover:text-brand-purple">
            Read more
            <svg class="h-3.5 w-3.5 text-brand-purple transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
          </a>
        </div>
      </article>

      <!-- Daycare -->
      <article class="group flex h-full gap-4 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:gap-5 sm:p-8">
        <svg class="mt-1 h-9 w-9 shrink-0 text-brand-purple sm:h-10 sm:w-10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M6 30L32 8l26 22" />
          <path d="M12 26v28h40V26" />
          <path fill="currentColor" d="M32 47s-9-5.5-9-11.5a5 5 0 019-3 5 5 0 019 3C41 41.5 32 47 32 47z" />
        </svg>
        <div class="flex min-w-0 flex-1 flex-col">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy sm:text-xl">Daycare</h3>
          <p class="mt-3 text-sm leading-relaxed text-brand-navy/70">
            A warm home away from home with caring staff, healthy meals and cozy rest time while you are at work.
          </p>
          <a href="#" class="mt-auto inline-flex items-center gap-1.5 pt-5 font-display text-xs font-medium uppercase tracking-[0.15em] text-brand-navy transition group-hover:text-brand-purple">
            Read more
            <svg class="h-3.5 w-3.5 text-brand-purple transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
          </a>
        </div>
      </article>

      <!-- After School Activities -->
      <article class="group flex h-full gap-4 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:gap-5 sm:p-8">
        <svg class="mt-1 h-9 w-9 shrink-0 text-brand-purple sm:h-10 sm:w-10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M32 8C18 8 8 18 8 31s10 25 22 25c4 0 5-3 3-6s-1-6 3-6h8c6 0 10-4 10-9C54 17 44 8 32 8z" />
          <circle cx="20" cy="30" r="2.5" fill="currentColor" />
          <circle cx="28" cy="19" r="2.5" fill="currentColor" />
          <circle cx="40" cy="19" r="2.5" fill="currentColor" />
          <circle cx="46" cy="29" r="2.5" fill="currentColor" />
        </svg>
        <div class="flex min-w-0 flex-1 flex-col">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-brand-navy sm:text-xl">After School Activities</h3>
          <p class="mt-3 text-sm leading-relaxed text-brand-navy/70">
            Fun clubs and activities like art, sports and games that keep children busy, curious and happy after class.
          </p>
          <a href="#" class="mt-auto inline-flex items-center gap-1.5 pt-5 font-display text-xs font-medium uppercase tracking-[0.15em] text-brand-navy transition group-hover:text-brand-purple">
            Read more
            <svg class="h-3.5 w-3.5 text-brand-purple transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
          </a>
        </div>
      </article>

    </div>

    <!-- Parent CTA -->
    <div class="mt-10 flex flex-col items-center justify-between gap-5 bg-brand-navy px-6 py-7 text-center sm:mt-12 sm:px-10 md:flex-row md:text-left">
      <div>
        <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-white sm:text-xl">Not sure which program fits your child?</h3>
        <p class="mt-2 text-sm text-white/75">Visit us, meet our team and see the classrooms for yourself.</p>
      </div>
      <a href="#" class="inline-flex w-full shrink-0 items-center justify-center bg-brand-green px-8 py-3.5 font-display text-sm font-medium uppercase tracking-[0.2em] text-white transition hover:bg-white hover:text-brand-navy sm:w-auto">
        Book a Visit
      </a>
    </div>

  </div>
</section>
<!-- ===== END PROGRAMS ===== -->
<!-- ===== LEARNING PATHWAYS (copy from here to END PATHWAYS) ===== -->
<!-- Needs the Oswald font + "display" font family from the <head> above -->
<section id="pathways" aria-labelledby="pathways-heading" class="overflow-hidden bg-brand-navy py-16 sm:py-20 lg:py-24">
  <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">

    <!-- Heading -->
    <div class="mx-auto max-w-2xl text-center">
      <h2 id="pathways-heading" class="font-display text-2xl font-normal uppercase tracking-[0.2em] text-white sm:text-3xl sm:tracking-[0.3em]">
        Learning Pathways
      </h2>
      <div class="mx-auto mt-4 h-0.5 w-14 bg-brand-green sm:w-16"></div>
      <p class="mx-auto mt-6 max-w-xl text-sm leading-relaxed text-white/75 sm:text-base">
        A clear journey from first steps to school readiness, with a program for every age.
      </p>
    </div>

    <!-- Path -->
    <ol class="relative mx-auto mt-12 max-w-md lg:mt-16 lg:grid lg:max-w-none lg:grid-cols-6">

      <!-- mobile vertical line -->
      <span class="absolute bottom-6 left-7 top-6 w-px bg-white/25 lg:hidden" aria-hidden="true"></span>
      <!-- desktop horizontal line -->
      <span class="absolute inset-x-0 top-1/2 hidden border-t-2 border-dashed border-white/25 lg:block" aria-hidden="true"></span>

      <!-- 1. Infant Care (text above) -->
      <li class="grid grid-cols-[auto_1fr] items-center gap-x-5 lg:h-[22rem] lg:grid-cols-1 lg:grid-rows-[1fr_auto_1fr] lg:justify-items-center lg:gap-x-0">
        <span class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full border-4 border-brand-green bg-white text-brand-purple lg:row-start-2 lg:h-16 lg:w-16">
          <svg class="h-7 w-7" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M32 6c-3 0-4 2-4 4v2h8v-2c0-2-1-4-4-4z" /><rect x="22" y="12" width="20" height="6" rx="2" />
            <path d="M24 18h16v32a6 6 0 01-6 6h-4a6 6 0 01-6-6z" /><path d="M24 28h6M24 36h6M24 44h6" />
          </svg>
        </span>
        <div class="py-5 lg:row-start-1 lg:flex lg:flex-col lg:items-center lg:self-end lg:py-0 lg:text-center">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-white">Infant Care</h3>
          <p class="mt-1 text-xs text-white/60">Age group</p>
          <p class="text-sm font-semibold text-brand-green">6 &ndash; 17 months</p>
          <span class="mt-4 hidden h-8 w-px bg-white/30 lg:block" aria-hidden="true"></span>
        </div>
      </li>

      <!-- 2. Playgroup (text below) -->
      <li class="grid grid-cols-[auto_1fr] items-center gap-x-5 lg:h-[22rem] lg:grid-cols-1 lg:grid-rows-[1fr_auto_1fr] lg:justify-items-center lg:gap-x-0">
        <span class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full border-4 border-brand-purple bg-white text-brand-purple lg:row-start-2 lg:h-16 lg:w-16">
          <svg class="h-7 w-7" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M8 10h48" /><path d="M20 10v30M44 10v30" /><rect x="14" y="40" width="12" height="6" rx="3" /><rect x="38" y="40" width="12" height="6" rx="3" /><path d="M8 58h48" />
          </svg>
        </span>
        <div class="py-5 lg:row-start-3 lg:flex lg:flex-col lg:items-center lg:self-start lg:py-0 lg:text-center">
          <span class="mb-4 hidden h-8 w-px bg-white/30 lg:block" aria-hidden="true"></span>
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-white">Playgroup</h3>
          <p class="mt-1 text-xs text-white/60">Age group</p>
          <p class="text-sm font-semibold text-brand-green">18 months &amp; above</p>
        </div>
      </li>

      <!-- 3. Day Care (text above) -->
      <li class="grid grid-cols-[auto_1fr] items-center gap-x-5 lg:h-[22rem] lg:grid-cols-1 lg:grid-rows-[1fr_auto_1fr] lg:justify-items-center lg:gap-x-0">
        <span class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full border-4 border-brand-green bg-white text-brand-purple lg:row-start-2 lg:h-16 lg:w-16">
          <svg class="h-7 w-7" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 30L32 8l26 22" /><path d="M12 26v28h40V26" />
            <path fill="currentColor" d="M32 47s-9-5.5-9-11.5a5 5 0 019-3 5 5 0 019 3C41 41.5 32 47 32 47z" />
          </svg>
        </span>
        <div class="py-5 lg:row-start-1 lg:flex lg:flex-col lg:items-center lg:self-end lg:py-0 lg:text-center">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-white">Day Care</h3>
          <p class="mt-1 text-xs text-white/60">Age group</p>
          <p class="text-sm font-semibold text-brand-green">18 months &ndash; 6 years</p>
          <span class="mt-4 hidden h-8 w-px bg-white/30 lg:block" aria-hidden="true"></span>
        </div>
      </li>

      <!-- 4. Nursery (text below) -->
      <li class="grid grid-cols-[auto_1fr] items-center gap-x-5 lg:h-[22rem] lg:grid-cols-1 lg:grid-rows-[1fr_auto_1fr] lg:justify-items-center lg:gap-x-0">
        <span class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full border-4 border-brand-purple bg-white text-brand-purple lg:row-start-2 lg:h-16 lg:w-16">
          <svg class="h-7 w-7" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="14" cy="14" r="7" /><circle cx="50" cy="14" r="7" /><circle cx="32" cy="34" r="22" />
            <circle cx="24" cy="30" r="1.5" fill="currentColor" /><circle cx="40" cy="30" r="1.5" fill="currentColor" />
            <ellipse cx="32" cy="42" rx="7" ry="5" /><path d="M30 41h4" />
          </svg>
        </span>
        <div class="py-5 lg:row-start-3 lg:flex lg:flex-col lg:items-center lg:self-start lg:py-0 lg:text-center">
          <span class="mb-4 hidden h-8 w-px bg-white/30 lg:block" aria-hidden="true"></span>
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-white">Nursery</h3>
          <p class="mt-1 text-xs text-white/60">Age group</p>
          <p class="text-sm font-semibold text-brand-green">3 years &amp; above</p>
        </div>
      </li>

      <!-- 5. Junior KG (text above) -->
      <li class="grid grid-cols-[auto_1fr] items-center gap-x-5 lg:h-[22rem] lg:grid-cols-1 lg:grid-rows-[1fr_auto_1fr] lg:justify-items-center lg:gap-x-0">
        <span class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full border-4 border-brand-green bg-white text-brand-purple lg:row-start-2 lg:h-16 lg:w-16">
          <svg class="h-7 w-7" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M10 54l4-14L44 10l10 10L24 50z" /><path d="M38 16l10 10M14 40l10 10" /><path d="M10 54l5-1" />
          </svg>
        </span>
        <div class="py-5 lg:row-start-1 lg:flex lg:flex-col lg:items-center lg:self-end lg:py-0 lg:text-center">
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-white">Junior KG</h3>
          <p class="mt-1 text-xs text-white/60">Age group</p>
          <p class="text-sm font-semibold text-brand-green">4 years &amp; above</p>
          <span class="mt-4 hidden h-8 w-px bg-white/30 lg:block" aria-hidden="true"></span>
        </div>
      </li>

      <!-- 6. Senior KG (text below) -->
      <li class="grid grid-cols-[auto_1fr] items-center gap-x-5 lg:h-[22rem] lg:grid-cols-1 lg:grid-rows-[1fr_auto_1fr] lg:justify-items-center lg:gap-x-0">
        <span class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full border-4 border-brand-purple bg-white text-brand-purple lg:row-start-2 lg:h-16 lg:w-16">
          <svg class="h-7 w-7" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 24l30-14 30 14-30 14z" /><path d="M14 31v12c0 4 8 8 18 8s18-4 18-8V31" /><path d="M62 24v14" />
          </svg>
        </span>
        <div class="py-5 lg:row-start-3 lg:flex lg:flex-col lg:items-center lg:self-start lg:py-0 lg:text-center">
          <span class="mb-4 hidden h-8 w-px bg-white/30 lg:block" aria-hidden="true"></span>
          <h3 class="font-display text-lg font-normal uppercase tracking-[0.12em] text-white">Senior KG</h3>
          <p class="mt-1 text-xs text-white/60">Age group</p>
          <p class="text-sm font-semibold text-brand-green">5 years &amp; above</p>
        </div>
      </li>

    </ol>
  </div>
</section>
<!-- ===== END PATHWAYS ===== -->

  <?php
  include "./gallery.php"
  ?>
<?php
/*
  ===== CLIENT TESTIMONIALS =====
  Edit the list below to change, add or remove testimonials.
  The carousel adjusts automatically. The texts here are SAMPLE content: replace with real parent feedback.
  (The old 'theme' colour option is no longer used: every card now follows the site theme.)

  Needs the Oswald font + the "display" font family in your <head> (same as the other sections).
*/
$testimonials = [
  [
    'name' => 'Priya Sharma',
    'role' => 'Parent of a Preschool student',
    'rating' => 5,
    'text' => 'My daughter runs to the classroom every morning. The teachers are warm and patient, and I can see her confidence growing every week.'
  ],
  [
    'name' => 'Rahul Mehta',
    'role' => 'Parent of a Daycare child',
    'rating' => 5,
    'text' => 'As working parents, we needed a place we could trust completely. The staff treat our son like family, and we get regular updates through the day.'
  ],
  [
    'name' => 'Anita Desai',
    'role' => 'Parent of a Nursery child',
    'rating' => 5,
    'text' => 'The nursery is clean, safe and full of cheerful activities. My little one has learned so many songs and loves story time.'
  ],
  [
    'name' => 'Sanjay Patel',
    'role' => 'Parent of a Playground student',
    'rating' => 5,
    'text' => 'The play programs have made my shy child so much more outgoing. He now comes home excited to tell us about his new friends.'
  ],
  [
    'name' => 'Neha Kulkarni',
    'role' => 'Parent of a Preschool student',
    'rating' => 5,
    'text' => 'Learning here feels like play. My son already recognises letters and numbers, and his curiosity has grown so much.'
  ],
  [
    'name' => 'Amit Verma',
    'role' => 'Parent of a Daycare child',
    'rating' => 5,
    'text' => 'Healthy meals, caring teachers and a calm, happy environment. Dropping my daughter off here gives me real peace of mind.'
  ],
];
$total = count($testimonials);
?>
<section id="testimonials" aria-labelledby="testimonials-heading" class="relative overflow-hidden bg-[#f4f4f6] py-14 sm:py-16 lg:py-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <!-- Heading -->
    <div class="mx-auto max-w-2xl text-center">
      <h2 id="testimonials-heading" class="font-display text-2xl font-normal uppercase tracking-[0.2em] text-brand-navy sm:text-3xl sm:tracking-[0.3em]">
        Testimonials
      </h2>
      <div class="mx-auto mt-4 h-0.5 w-14 bg-brand-purple sm:w-16"></div>
      <p class="mt-6 text-lg font-bold text-brand-navy sm:text-xl">What parents say about VIKcare</p>
      <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-brand-navy/75 sm:text-base">
        Real stories from families who trust us with their little ones every day.
      </p>
    </div>

    <!-- Carousel -->
    <div class="mt-10 sm:mt-12" role="region" aria-roledescription="carousel" aria-label="Parent testimonials">

      <div data-track
        class="flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">

        <?php foreach ($testimonials as $i => $t):
          $initial = strtoupper(mb_substr($t['name'], 0, 1));
        ?>
          <article role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= $total ?>"
            class="flex shrink-0 basis-[88%] snap-start sm:basis-[calc(50%-0.625rem)] lg:basis-[calc(33.333%-0.84rem)]">
            <div class="flex w-full flex-col border-t-4 border-brand-green bg-white p-6 shadow-sm transition duration-300 hover:shadow-xl sm:p-8">

              <!-- quote icon + stars -->
              <div class="flex items-center justify-between">
                <svg class="h-9 w-9 text-brand-purple" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M9 7H5a2 2 0 00-2 2v4a2 2 0 002 2h2v2a2 2 0 01-2 2H4v2h1a4 4 0 004-4V7zm12 0h-4a2 2 0 00-2 2v4a2 2 0 002 2h2v2a2 2 0 01-2 2h-1v2h1a4 4 0 004-4V7z" />
                </svg>
                <div class="flex gap-0.5" role="img" aria-label="<?= (int)$t['rating'] ?> out of 5 stars">
                  <?php for ($s = 0; $s < 5; $s++): ?>
                    <svg class="h-4 w-4 <?= $s < $t['rating'] ? 'text-[#f5b82e]' : 'text-brand-navy/15' ?>" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path d="M12 2l2.6 6.4L21 9l-5 4.5L17.5 20 12 16.5 6.5 20 8 13.5 3 9l6.4-.6z" />
                    </svg>
                  <?php endfor; ?>
                </div>
              </div>

              <!-- text -->
              <p class="mt-5 text-sm leading-relaxed text-brand-navy/75 sm:text-[15px]">
                <?= htmlspecialchars($t['text']) ?>
              </p>

              <!-- parent -->
              <div class="mt-auto flex items-center gap-4 border-t border-brand-navy/10 pt-5 mt-6">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center bg-brand-navy font-display text-xl font-normal text-white">
                  <?= htmlspecialchars($initial) ?>
                </span>
                <div class="min-w-0">
                  <p class="font-display text-base font-normal uppercase tracking-[0.12em] text-brand-navy"><?= htmlspecialchars($t['name']) ?></p>
                  <p class="text-xs text-brand-navy/70"><?= htmlspecialchars($t['role']) ?></p>
                </div>
              </div>

            </div>
          </article>
        <?php endforeach; ?>

      </div>

      <!-- Controls -->
      <div class="mt-8 flex items-center justify-center gap-5">
        <button type="button" data-prev aria-label="Previous testimonial"
          class="flex h-11 w-11 items-center justify-center border-2 border-brand-navy text-brand-navy transition hover:bg-brand-navy hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-purple/30">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6" />
          </svg>
        </button>

        <div data-dots class="flex items-center gap-2" role="group" aria-label="Choose testimonial"></div>

        <button type="button" data-next aria-label="Next testimonial"
          class="flex h-11 w-11 items-center justify-center bg-brand-purple text-white transition hover:bg-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-purple/30">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
          </svg>
        </button>
      </div>

    </div>
  </div>
</section>

<!-- Carousel script. If your site already has script for [data-track] / [data-prev] / [data-next] / [data-dots], delete this block so it doesn't run twice. -->
<script>
  (function () {
    var root = document.getElementById('testimonials');
    if (!root) return;
    var track = root.querySelector('[data-track]');
    var prev = root.querySelector('[data-prev]');
    var next = root.querySelector('[data-next]');
    var dotsBox = root.querySelector('[data-dots]');
    var slides = track.children;
    var dots = [];

    function step() {
      var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      return slides[0].getBoundingClientRect().width + gap;
    }
    function pages() {
      var visible = Math.max(1, Math.round(track.clientWidth / step()));
      return Math.max(1, slides.length - visible + 1);
    }
    function current() {
      return Math.min(pages() - 1, Math.round(track.scrollLeft / step()));
    }
    function goTo(i) {
      track.scrollTo({ left: i * step(), behavior: 'smooth' });
    }
    function build() {
      dotsBox.innerHTML = '';
      dots = [];
      for (var i = 0; i < pages(); i++) {
        (function (i) {
          var b = document.createElement('button');
          b.type = 'button';
          b.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
          b.className = 'h-2 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-purple';
          b.addEventListener('click', function () { goTo(i); });
          dotsBox.appendChild(b);
          dots.push(b);
        })(i);
      }
      update();
    }
    function update() {
      var c = current();
      dots.forEach(function (d, i) {
        d.className = d.className.replace(/\bw-\d+\b|\bbg-\S+/g, '').trim() + (i === c ? ' w-7 bg-brand-purple' : ' w-2 bg-brand-navy/25');
        if (i === c) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current');
      });
    }

    prev.addEventListener('click', function () { goTo(Math.max(0, current() - 1)); });
    next.addEventListener('click', function () { goTo(current() + 1 >= pages() ? 0 : current() + 1); });

    var ticking = false;
    track.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () { update(); ticking = false; });
    }, { passive: true });
    window.addEventListener('resize', build);
    build();
  })();
</script>
<?php 
include "./admissionForm.php"
?>

  <?php
  include "./footer.php"
  ?>

  <script>
    (function() {
      var root = document.getElementById('testimonials');
      if (!root) return;

      var track = root.querySelector('[data-track]');
      var slides = [].slice.call(track.children);
      var prevBtn = root.querySelector('[data-prev]');
      var nextBtn = root.querySelector('[data-next]');
      var dotsWrap = root.querySelector('[data-dots]');
      var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var timer = null;
      var dots = [];

      function gap() {
        return parseFloat(getComputedStyle(track).columnGap) || 0;
      }

      function step() {
        return slides[0].getBoundingClientRect().width + gap();
      }

      function perView() {
        return Math.max(1, Math.round((track.clientWidth + gap()) / step()));
      }

      function pages() {
        return Math.max(1, slides.length - perView() + 1);
      }

      function current() {
        return Math.min(pages() - 1, Math.round(track.scrollLeft / step()));
      }

      function goTo(i) {
        track.scrollTo({
          left: i * step(),
          behavior: reduceMotion ? 'auto' : 'smooth'
        });
      }

      function next() {
        var i = current();
        goTo(i >= pages() - 1 ? 0 : i + 1);
      }

      function prev() {
        var i = current();
        goTo(i <= 0 ? pages() - 1 : i - 1);
      }

      function updateDots() {
        var cur = current();
        dots.forEach(function(d, i) {
          var active = i === cur;
          d.className = 'h-2.5 rounded-full transition-all duration-300 ' +
            (active ? 'w-6 bg-brand-purple' : 'w-2.5 bg-brand-navy/20 hover:bg-brand-navy/40');
          d.setAttribute('aria-current', active ? 'true' : 'false');
        });
      }

      function buildDots() {
        dotsWrap.innerHTML = '';
        dots = [];
        for (var i = 0; i < pages(); i++) {
          (function(idx) {
            var b = document.createElement('button');
            b.type = 'button';
            b.setAttribute('aria-label', 'Go to testimonial ' + (idx + 1));
            b.addEventListener('click', function() {
              goTo(idx);
            });
            dotsWrap.appendChild(b);
            dots.push(b);
          })(i);
        }
        updateDots();
      }

      function start() {
        if (reduceMotion) return;
        stop();
        timer = setInterval(next, 5500);
      }

      function stop() {
        if (timer) {
          clearInterval(timer);
          timer = null;
        }
      }

      prevBtn.addEventListener('click', prev);
      nextBtn.addEventListener('click', next);

      // Keep the dots in sync while scrolling or swiping
      var ticking = false;
      track.addEventListener('scroll', function() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(function() {
          updateDots();
          ticking = false;
        });
      }, {
        passive: true
      });

      // Rebuild on resize (1 / 2 / 3 cards per view)
      var resizeTimer;
      window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(buildDots, 150);
      });

      // Pause autoplay when the visitor interacts
      root.addEventListener('mouseenter', stop);
      root.addEventListener('mouseleave', start);
      root.addEventListener('focusin', stop);
      root.addEventListener('focusout', start);
      root.addEventListener('touchstart', stop, {
        passive: true
      });
      root.addEventListener('touchend', function() {
        setTimeout(start, 4000);
      }, {
        passive: true
      });
      document.addEventListener('visibilitychange', function() {
        document.hidden ? stop() : start();
      });

      buildDots();
      start();
    })();
  </script>

  <!-- Count-up animation: numbers climb when the section scrolls into view -->
  <script>
    (function() {
      var section = document.getElementById('impact');
      if (!section || !('IntersectionObserver' in window)) return;
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

      var counters = section.querySelectorAll('[data-count]');
      counters.forEach(function(el) {
        el.textContent = '0' + (el.dataset.suffix || '');
      });

      function run(el) {
        var target = parseInt(el.dataset.count, 10);
        var suffix = el.dataset.suffix || '';
        var duration = 1800;
        var start = null;

        function step(ts) {
          if (!start) start = ts;
          var p = Math.min((ts - start) / duration, 1);
          var eased = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(target * eased).toLocaleString('en-US') + suffix;
          if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      }

      var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            counters.forEach(run);
            observer.disconnect();
          }
        });
      }, {
        threshold: 0.35
      });
      observer.observe(section);
    })();
  </script>

</body>

</html>