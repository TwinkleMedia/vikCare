<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vikcare - HOME</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&display=swap" rel="stylesheet" />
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


  <!-- ===== HERO ===== -->
  <section class="relative overflow-hidden bg-gradient-to-br from-[#f4f6ff] via-white to-[#f4f6ff]">

    <!-- Right image (desktop) -->
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[50%] lg:block">
      <!-- green arc -->
      <div class="absolute inset-y-0 left-0 right-0 rounded-l-[50%] bg-brand-green/80"></div>
      <!-- photo -->
      <div class="absolute inset-y-0 left-3 right-0 overflow-hidden rounded-l-[50%] bg-white">
        <img src="./assets/hero-main.jpg" alt="Smiling child" class="h-full w-full object-cover object-center" />
      </div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8 lg:pt-20">
      <div class="grid items-center lg:grid-cols-2">

        <!-- Left content -->
        <div class="relative z-10 pb-10 lg:pb-32">

          <!-- Heading: font size reduced -->
          <h1 class="mt-6 text-3xl font-extrabold leading-[1.15] text-brand-navy sm:text-4xl lg:text-[42px]">
            Every Child Deserves<br />
            a <span class="text-brand-purple">Brighter</span> Tomorrow.
          </h1>

          <!-- Paragraph: font size reduced -->
          <p class="mt-6 max-w-md text-base font-medium leading-relaxed text-brand-navy/90">
            Creating opportunities to nurture potential, inspire learning and encourage growth.
          </p>

          <div class="mt-8 flex flex-wrap items-center gap-4">
            <a href="#" class="inline-flex items-center gap-2 rounded-full bg-brand-purple px-8 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-brand-purple/30 transition hover:-translate-y-0.5 hover:bg-brand-navy">
              Explore Programs
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
              </svg>
            </a>
            <a href="#" class="inline-flex items-center gap-2.5 rounded-full border-2 border-brand-navy bg-white px-6 py-3 text-[15px] font-semibold text-brand-navy transition hover:bg-brand-navy hover:text-white">
              <svg class="h-6 w-6" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="12" fill="currentColor" />
                <path d="M10 8l6 4-6 4z" class="fill-white" />
              </svg>
              Learn More
            </a>
          </div>

          <!-- Paper plane decoration -->
          <svg class="absolute -top-2 left-[48%] hidden h-24 w-72 text-brand-navy lg:block" viewBox="0 0 300 100" fill="none">
            <path d="M0 18 L8 8 M14 20 L22 6 M28 24 L40 14" stroke="#6b3fa0" stroke-width="4" stroke-linecap="round" />
            <path d="M50 14 C110 -6 160 10 190 40 S240 50 262 34" stroke="#6b3fa0" stroke-width="1.5" stroke-dasharray="5 5" stroke-linecap="round" />
            <path d="M265 6 L300 0 L284 38 L274 24 L262 32 Z M274 24 L300 0" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" />
          </svg>
        </div>

        <!-- Image (mobile / tablet) -->
        <div class="relative mb-10 lg:hidden">
          <div class="rounded-[2rem] bg-brand-green/80 p-1.5">
            <img src="./assets/hero-main.jpg" alt="Smiling child" class="h-72 w-full rounded-[1.8rem] object-cover sm:h-96" />
          </div>
        </div>
      </div>
    </div>

    <!-- Feature cards -->
    <div class="relative z-10 mx-auto max-w-7xl px-4 pb-10 sm:px-6 lg:-mt-16 lg:px-8 lg:pb-12">
      <div class="grid grid-cols-3 gap-2 sm:gap-4 md:gap-5 lg:max-w-[88%]">

        <!-- Nurture -->
        <div class="flex flex-col items-center gap-2 rounded-2xl bg-white p-3 text-center shadow-xl shadow-brand-navy/5 ring-1 ring-black/5 md:flex-row md:gap-5 md:rounded-3xl md:p-6 md:text-left">
          <svg class="h-8 w-8 shrink-0 text-brand-purple md:h-14 md:w-14" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path fill="currentColor" d="M32 30s-12-7-12-15a7 7 0 0112-4 7 7 0 0112 4c0 8-12 15-12 15z" />
            <path d="M4 48l10-6 14 2h8a4 4 0 010 8H26M36 52l14-2 10-8a4 4 0 00-5-5l-12 6" fill="currentColor" />
          </svg>
          <div>
            <h3 class="text-sm font-bold text-brand-navy md:text-xl">Nurture</h3>
            <p class="mt-0.5 text-[10px] leading-tight text-brand-navy/80 sm:text-xs md:mt-1 md:text-sm md:leading-snug">Care and support<br class="hidden md:block" /> for every child</p>
          </div>
        </div>

        <!-- Learn -->
        <div class="flex flex-col items-center gap-2 rounded-2xl bg-white p-3 text-center shadow-xl shadow-brand-navy/5 ring-1 ring-black/5 md:flex-row md:gap-5 md:rounded-3xl md:p-6 md:text-left">
          <svg class="h-8 w-8 shrink-0 text-brand-navy md:h-14 md:w-14" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M32 14C24 8 12 8 4 12v38c8-4 20-4 28 2 8-6 20-6 28-2V12c-8-4-20-4-28 2zM32 14v38" />
            <path d="M11 20c5-1 10-1 15 1M11 28c5-1 10-1 15 1M11 36c5-1 10-1 15 1M53 20c-5-1-10-1-15 1M53 28c-5-1-10-1-15 1M53 36c-5-1-10-1-15 1" stroke-width="2" />
          </svg>
          <div>
            <h3 class="text-sm font-bold text-brand-navy md:text-xl">Learn</h3>
            <p class="mt-0.5 text-[10px] leading-tight text-brand-navy/80 sm:text-xs md:mt-1 md:text-sm md:leading-snug">Knowledge and skills<br class="hidden md:block" /> for a better future</p>
          </div>
        </div>

        <!-- Grow -->
        <div class="flex flex-col items-center gap-2 rounded-2xl bg-white p-3 text-center shadow-xl shadow-brand-navy/5 ring-1 ring-black/5 md:flex-row md:gap-5 md:rounded-3xl md:p-6 md:text-left">
          <svg class="h-8 w-8 shrink-0 text-brand-green md:h-14 md:w-14" viewBox="0 0 64 64" fill="currentColor">
            <path d="M31 48V30c-10 0-17-6-17-16 10 0 17 5 17 16z" />
            <path d="M33 38c0-12 7-20 18-20 0 11-7 20-18 20z" />
            <path d="M31 46h2v8h-2z" />
            <ellipse cx="32" cy="55" rx="20" ry="5" />
          </svg>
          <div>
            <h3 class="text-sm font-bold text-brand-navy md:text-xl">Grow</h3>
            <p class="mt-0.5 text-[10px] leading-tight text-brand-navy/80 sm:text-xs md:mt-1 md:text-sm md:leading-snug">Progress and development<br class="hidden md:block" /> at every step</p>
          </div>
        </div>

      </div>
    </div>
  </section>
<!-- ===== ABOUT US ===== -->
<!-- Uses the same Tailwind setup + brand colors (navy, purple, green) as your index.php -->
<section id="about" aria-labelledby="about-heading" class="relative overflow-hidden bg-white py-10 sm:py-12 lg:py-14">

  <!-- Same container width as the hero section -->
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid items-stretch gap-8 md:grid-cols-2 md:gap-8 lg:grid-cols-[40%_1fr_22%] lg:gap-8">

      <!-- Left: photo -->
      <div class="relative">


        <div class="h-full overflow-hidden rounded-l-[2.5rem] rounded-r-[1.75rem] lg:rounded-l-[3rem] lg:rounded-r-[2rem]">
          <img
            src="./assets/aboutImg.png"
            alt="Smiling children giving a thumbs up in a classroom"
            loading="lazy"
            class="h-64 w-full object-cover object-center sm:h-80 md:h-full md:min-h-[16rem]"
          />
        </div>
      </div>

      <!-- Middle: content -->
      <div class="flex flex-col justify-center">
        <span class="inline-block w-fit rounded-full bg-brand-green/15 px-4 py-1.5 text-xs font-semibold text-brand-navy sm:text-sm">
          About VIKcare
        </span>

        <h2 id="about-heading" class="mt-4 text-2xl font-extrabold leading-snug text-brand-navy sm:text-3xl lg:text-[26px] lg:leading-tight">
          Building a Kinder,<br class="hidden sm:block" />
          <span class="text-brand-purple">Brighter</span> and More Inclusive World
        </h2>

        <p class="mt-4 max-w-xl text-sm leading-relaxed text-brand-navy/80 lg:text-[13px] xl:text-sm">
          At VIKcare, we believe in the power of care, education and opportunity.
          Our mission is to support every child in achieving their full potential —
          to learn, to grow and to thrive.
        </p>

        <a href="#"
           class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-purple px-7 py-3 text-sm font-semibold text-white transition hover:bg-brand-navy sm:w-fit lg:py-2.5 lg:text-[13px]">
          Know More
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
          </svg>
        </a>
      </div>

      <!-- Right: illustration blob (desktop only) -->
      <div class="relative hidden min-h-[16rem] lg:block" aria-hidden="true">
       

        <!-- girl reading illustration -->
        <img
          src="./assets/About2.png"
          alt=""
          loading="lazy"
          class="relative mx-auto h-full max-h-64 w-auto object-contain py-4"
        />
      </div>

    </div>
  </div>
</section>



<!-- ===== OUR PROGRAMS ===== -->
<!-- Uses the same Tailwind setup + brand colors (navy, purple, green) as your index.php -->
<style>
  @keyframes vk-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
  .vk-float { animation: vk-float 4s ease-in-out infinite; }
  .vk-float-slow { animation: vk-float 6s ease-in-out infinite; }
  @media (prefers-reduced-motion: reduce) { .vk-float, .vk-float-slow { animation: none; } }
</style>

<section id="programs" aria-labelledby="programs-heading" class="relative overflow-hidden bg-gradient-to-b from-white via-[#f7f5ff] to-white py-14 sm:py-16 lg:py-20">

  <!-- Floating background decorations -->
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="vk-float-slow absolute -left-10 top-16 h-32 w-32 rounded-full bg-brand-green/15"></div>
    <div class="vk-float absolute right-10 top-10 h-20 w-20 rounded-full bg-[#ffd95a]/30"></div>
    <div class="vk-float-slow absolute bottom-24 right-[-2rem] h-40 w-40 rounded-full bg-brand-purple/10"></div>
    <div class="vk-float absolute bottom-10 left-[8%] h-12 w-12 rounded-full bg-[#7cc8ff]/30"></div>
    <!-- stars -->
    <svg class="vk-float absolute left-[12%] top-10 h-6 w-6 text-brand-green" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.6 6.4L21 9l-5 4.5L17.5 20 12 16.5 6.5 20 8 13.5 3 9l6.4-.6z"/></svg>
    <svg class="vk-float-slow absolute right-[14%] top-40 h-5 w-5 text-brand-purple" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.6 6.4L21 9l-5 4.5L17.5 20 12 16.5 6.5 20 8 13.5 3 9l6.4-.6z"/></svg>
  </div>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <!-- Heading -->
    <div class="mx-auto max-w-2xl text-center">
      <span class="inline-block rounded-full bg-brand-green/15 px-4 py-1.5 text-xs font-semibold text-brand-navy sm:text-sm">
        Our Programs
      </span>
      <h2 id="programs-heading" class="mt-4 text-2xl font-extrabold leading-tight text-brand-navy sm:text-3xl lg:text-4xl">
        Where Every Little Learner <br class="hidden sm:block" />
        Finds Their <span class="text-brand-purple">Happy Place</span>
      </h2>
      <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-brand-navy/80 sm:text-base">
        Safe, joyful and caring programs designed to help children play, learn and grow,
        and to give parents complete peace of mind.
      </p>
    </div>

    <!-- Cards -->
    <div class="mt-12 grid grid-cols-1 gap-x-6 gap-y-14 sm:grid-cols-2 lg:mt-16 lg:grid-cols-4 lg:gap-x-6">

      <!-- ===== Playground ===== -->
      <article class="group relative">
        <div class="relative h-full rounded-[2rem] bg-[#f0f9e6] px-6 pb-6 pt-16 text-center transition duration-300 hover:-translate-y-2">
          <!-- icon blob -->
          <div class="absolute -top-10 left-1/2 flex h-20 w-20 -translate-x-1/2 items-center justify-center rounded-[58%_42%_55%_45%/50%_55%_45%_50%] bg-brand-green transition duration-300 group-hover:rotate-6 group-hover:scale-110">
            <svg class="h-11 w-11 text-white" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M8 10h48"/><path d="M20 10v30M44 10v30"/><rect x="14" y="40" width="12" height="6" rx="3"/><rect x="38" y="40" width="12" height="6" rx="3"/><path d="M8 58h48"/>
            </svg>
          </div>
          <span class="absolute right-5 top-4 text-3xl font-extrabold text-brand-green/25">01</span>

          <h3 class="text-xl font-extrabold text-brand-navy">Playground</h3>
          <p class="mt-2 text-sm leading-relaxed text-brand-navy/75">
            Active, safe play where children run, climb, laugh and make friends while building strength and confidence.
          </p>
          <ul class="mt-4 flex flex-wrap justify-center gap-2">
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Safe play zones</li>
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Outdoor fun</li>
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Team games</li>
          </ul>
          <a href="#" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition group-hover:text-brand-purple">
            Explore
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-green text-white transition group-hover:translate-x-1">
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
            </span>
          </a>
        </div>
      </article>

      <!-- ===== Nursery ===== -->
      <article class="group relative lg:mt-10">
        <div class="relative h-full rounded-[2rem] bg-[#fff6dc] px-6 pb-6 pt-16 text-center transition duration-300 hover:-translate-y-2">
          <div class="absolute -top-10 left-1/2 flex h-20 w-20 -translate-x-1/2 items-center justify-center rounded-[45%_55%_42%_58%/55%_45%_55%_45%] bg-[#f5b82e] transition duration-300 group-hover:-rotate-6 group-hover:scale-110">
            <svg class="h-11 w-11 text-white" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="14" cy="14" r="7"/><circle cx="50" cy="14" r="7"/><circle cx="32" cy="34" r="22"/>
              <circle cx="24" cy="30" r="1.5" fill="currentColor"/><circle cx="40" cy="30" r="1.5" fill="currentColor"/>
              <ellipse cx="32" cy="42" rx="7" ry="5"/><path d="M30 41h4"/>
            </svg>
          </div>
          <span class="absolute right-5 top-4 text-3xl font-extrabold text-[#f5b82e]/35">02</span>

          <h3 class="text-xl font-extrabold text-brand-navy">Nursery</h3>
          <p class="mt-2 text-sm leading-relaxed text-brand-navy/75">
            Gentle, loving care for our youngest ones, with cuddles, songs and sensory play that spark curiosity.
          </p>
          <ul class="mt-4 flex flex-wrap justify-center gap-2">
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Gentle care</li>
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Story time</li>
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Sensory play</li>
          </ul>
          <a href="#" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition group-hover:text-brand-purple">
            Explore
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#f5b82e] text-white transition group-hover:translate-x-1">
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
            </span>
          </a>
        </div>
      </article>

      <!-- ===== Preschool ===== -->
      <article class="group relative">
        <div class="relative h-full rounded-[2rem] bg-[#f1eafa] px-6 pb-6 pt-16 text-center transition duration-300 hover:-translate-y-2">
          <div class="absolute -top-10 left-1/2 flex h-20 w-20 -translate-x-1/2 items-center justify-center rounded-[55%_45%_58%_42%/45%_55%_45%_55%] bg-brand-purple transition duration-300 group-hover:rotate-6 group-hover:scale-110">
            <svg class="h-11 w-11 text-white" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="6" y="30" width="22" height="22" rx="4"/><rect x="34" y="30" width="22" height="22" rx="4"/><rect x="20" y="8" width="22" height="22" rx="4"/>
              <path d="M27 24l4-10 4 10M28.5 21h5" stroke-width="3"/>
            </svg>
          </div>
          <span class="absolute right-5 top-4 text-3xl font-extrabold text-brand-purple/20">03</span>

          <h3 class="text-xl font-extrabold text-brand-navy">Preschool</h3>
          <p class="mt-2 text-sm leading-relaxed text-brand-navy/75">
            Fun, hands-on learning with letters, numbers, art and music that prepares children for big school.
          </p>
          <ul class="mt-4 flex flex-wrap justify-center gap-2">
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Letters &amp; numbers</li>
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Creative art</li>
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">School ready</li>
          </ul>
          <a href="#" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition group-hover:text-brand-purple">
            Explore
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-purple text-white transition group-hover:translate-x-1">
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
            </span>
          </a>
        </div>
      </article>

      <!-- ===== Daycare ===== -->
      <article class="group relative lg:mt-10">
        <div class="relative h-full rounded-[2rem] bg-[#e8f5ff] px-6 pb-6 pt-16 text-center transition duration-300 hover:-translate-y-2">
          <div class="absolute -top-10 left-1/2 flex h-20 w-20 -translate-x-1/2 items-center justify-center rounded-[42%_58%_45%_55%/58%_42%_58%_42%] bg-[#3aa6e8] transition duration-300 group-hover:-rotate-6 group-hover:scale-110">
            <svg class="h-11 w-11 text-white" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M6 30L32 8l26 22"/><path d="M12 26v28h40V26"/>
              <path fill="currentColor" d="M32 47s-9-5.5-9-11.5a5 5 0 019-3 5 5 0 019 3C41 41.5 32 47 32 47z"/>
            </svg>
          </div>
          <span class="absolute right-5 top-4 text-3xl font-extrabold text-[#3aa6e8]/30">04</span>

          <h3 class="text-xl font-extrabold text-brand-navy">Daycare</h3>
          <p class="mt-2 text-sm leading-relaxed text-brand-navy/75">
            A warm home away from home with caring staff, healthy meals and cozy rest time while you are at work.
          </p>
          <ul class="mt-4 flex flex-wrap justify-center gap-2">
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Full-day care</li>
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Healthy meals</li>
            <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-brand-navy">Nap time</li>
          </ul>
          <a href="#" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition group-hover:text-brand-purple">
            Explore
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#3aa6e8] text-white transition group-hover:translate-x-1">
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
            </span>
          </a>
        </div>
      </article>

    </div>

    <!-- Parent CTA -->
    <div class="mt-16 flex flex-col items-center justify-between gap-5 rounded-[2rem] bg-brand-navy px-6 py-7 text-center sm:px-10 md:flex-row md:text-left lg:mt-20">
      <div>
        <h3 class="text-lg font-extrabold text-white sm:text-xl">Not sure which program fits your child?</h3>
        <p class="mt-1 text-sm text-white/75">Visit us, meet our team and see the classrooms for yourself.</p>
      </div>
      <a href="#" class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-full bg-brand-green px-7 py-3 text-sm font-semibold text-white transition hover:bg-white hover:text-brand-navy sm:w-auto">
        Book a Visit
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
      </a>
    </div>

  </div>
</section>

<!-- ===== OUR IMPACT ===== -->
<!-- Uses the same Tailwind setup + brand colors (navy, purple, green) as your index.php -->
<!-- The wave edges use "text-white". Change that class if the sections around this one are not white. -->
<section id="impact" aria-labelledby="impact-heading" class="relative bg-brand-navy py-16 text-white sm:py-20 lg:py-20">

  <!-- Top wave -->
  <svg class="absolute inset-x-0 top-0 block h-8 w-full text-white sm:h-12 lg:h-14" viewBox="0 0 1440 60" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
    <path d="M0 0h1440v28c-110 24-230 30-350 14S860 8 730 22 490 56 360 46 120 18 0 38z"/>
  </svg>

  <!-- Bottom wave -->
  <svg class="absolute inset-x-0 bottom-0 block h-8 w-full rotate-180 text-white sm:h-12 lg:h-14" viewBox="0 0 1440 60" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
    <path d="M0 0h1440v28c-110 24-230 30-350 14S860 8 730 22 490 56 360 46 120 18 0 38z"/>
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
            <circle cx="20" cy="12" r="6"/><path d="M8 30h24M20 30v16M12 58l8-12 8 12"/>
            <circle cx="46" cy="22" r="5"/><path d="M37 37h18M46 37v12M40 58l6-9 6 9"/>
          </svg>
          <p class="mt-3 text-2xl font-extrabold sm:text-3xl"><span data-count="10000" data-suffix="+">10,000+</span></p>
          <p class="mt-1 text-xs text-white/80 sm:text-sm">Children Supported</p>
        </div>

        <!-- Learning programs -->
        <div class="flex flex-col items-center border-l border-white/25 px-3 text-center">
          <svg class="h-10 w-10 text-white sm:h-11 sm:w-11" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M32 14C24 8 12 8 4 12v38c8-4 20-4 28 2 8-6 20-6 28-2V12c-8-4-20-4-28 2zM32 14v38"/>
            <path d="M11 22c5-1 10-1 15 1M11 31c5-1 10-1 15 1M53 22c-5-1-10-1-15 1M53 31c-5-1-10-1-15 1" stroke-width="2.5"/>
          </svg>
          <p class="mt-3 text-2xl font-extrabold sm:text-3xl"><span data-count="500" data-suffix="+">500+</span></p>
          <p class="mt-1 text-xs text-white/80 sm:text-sm">Learning Programs</p>
        </div>

        <!-- Community partners -->
        <div class="flex flex-col items-center px-3 text-center lg:border-l lg:border-white/25">
          <svg class="h-10 w-10 text-white sm:h-11 sm:w-11" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M32 30s-12-7-12-15a7 7 0 0112-4 7 7 0 0112 4c0 8-12 15-12 15z"/>
            <path d="M4 48l10-6 14 2h8a4 4 0 010 8H26M36 52l14-2 10-8a4 4 0 00-5-5l-12 6"/>
          </svg>
          <p class="mt-3 text-2xl font-extrabold sm:text-3xl"><span data-count="100" data-suffix="+">100+</span></p>
          <p class="mt-1 text-xs text-white/80 sm:text-sm">Community Partners</p>
        </div>

        <!-- Positive impact -->
        <div class="flex flex-col items-center border-l border-white/25 px-3 text-center">
          <svg class="h-10 w-10 text-white sm:h-11 sm:w-11" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 8h24v16a12 12 0 01-24 0z"/><path d="M20 12H10v4a8 8 0 008 8M44 12h10v4a8 8 0 01-8 8"/>
            <path d="M32 36v10M26 46h12v10H26zM22 58h20"/>
          </svg>
          <p class="mt-3 text-2xl font-extrabold sm:text-3xl"><span data-count="95" data-suffix="%">95%</span></p>
          <p class="mt-1 text-xs text-white/80 sm:text-sm">Positive Impact</p>
        </div>

      </div>
    </div>
  </div>
</section>


<?php 
include "./gallery.php"
?>

<?php
/*
  ===== CLIENT TESTIMONIALS =====
  Edit the list below to change, add or remove testimonials.
  The carousel adjusts automatically. The texts here are SAMPLE content: replace with real parent feedback.
  'theme' picks the card color: 0 = green, 1 = yellow, 2 = purple, 3 = blue
*/
$testimonials = [
  ['name' => 'Priya Sharma',   'role' => 'Parent of a Preschool student', 'rating' => 5, 'theme' => 0,
   'text' => 'My daughter runs to the classroom every morning. The teachers are warm and patient, and I can see her confidence growing every week.'],
  ['name' => 'Rahul Mehta',    'role' => 'Parent of a Daycare child',     'rating' => 5, 'theme' => 1,
   'text' => 'As working parents, we needed a place we could trust completely. The staff treat our son like family, and we get regular updates through the day.'],
  ['name' => 'Anita Desai',    'role' => 'Parent of a Nursery child',     'rating' => 5, 'theme' => 2,
   'text' => 'The nursery is clean, safe and full of cheerful activities. My little one has learned so many songs and loves story time.'],
  ['name' => 'Sanjay Patel',   'role' => 'Parent of a Playground student','rating' => 5, 'theme' => 3,
   'text' => 'The play programs have made my shy child so much more outgoing. He now comes home excited to tell us about his new friends.'],
  ['name' => 'Neha Kulkarni',  'role' => 'Parent of a Preschool student', 'rating' => 5, 'theme' => 0,
   'text' => 'Learning here feels like play. My son already recognises letters and numbers, and his curiosity has grown so much.'],
  ['name' => 'Amit Verma',     'role' => 'Parent of a Daycare child',     'rating' => 5, 'theme' => 1,
   'text' => 'Healthy meals, caring teachers and a calm, happy environment. Dropping my daughter off here gives me real peace of mind.'],
];

// Card color themes: card background, quote-icon background, avatar background
$themes = [
  0 => ['card' => 'bg-[#f0f9e6]', 'accent' => 'bg-brand-green', 'avatar' => 'bg-brand-green'],
  1 => ['card' => 'bg-[#fff6dc]', 'accent' => 'bg-[#f5b82e]',   'avatar' => 'bg-[#f5b82e]'],
  2 => ['card' => 'bg-[#f1eafa]', 'accent' => 'bg-brand-purple','avatar' => 'bg-brand-purple'],
  3 => ['card' => 'bg-[#e8f5ff]', 'accent' => 'bg-[#3aa6e8]',   'avatar' => 'bg-[#3aa6e8]'],
];
$total = count($testimonials);
?>
<!-- Uses the same Tailwind setup + brand colors (navy, purple, green) as your index.php -->
<section id="testimonials" aria-labelledby="testimonials-heading" class="relative overflow-hidden bg-white py-14 sm:py-16 lg:py-20">

  <!-- Background decorations -->
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -left-12 top-10 h-36 w-36 rounded-full bg-brand-purple/10"></div>
    <div class="absolute -right-10 bottom-16 h-40 w-40 rounded-full bg-brand-green/15"></div>
    <svg class="absolute right-[12%] top-10 h-6 w-6 text-brand-green" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.6 6.4L21 9l-5 4.5L17.5 20 12 16.5 6.5 20 8 13.5 3 9l6.4-.6z"/></svg>
    <svg class="absolute left-[10%] bottom-10 h-5 w-5 text-brand-purple" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.6 6.4L21 9l-5 4.5L17.5 20 12 16.5 6.5 20 8 13.5 3 9l6.4-.6z"/></svg>
  </div>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <!-- Heading -->
    <div class="mx-auto max-w-2xl text-center">
      <span class="inline-block rounded-full bg-brand-green/15 px-4 py-1.5 text-xs font-semibold text-brand-navy sm:text-sm">
        Testimonials
      </span>
      <h2 id="testimonials-heading" class="mt-4 text-2xl font-extrabold leading-tight text-brand-navy sm:text-3xl lg:text-4xl">
        What <span class="text-brand-purple">Parents</span> Say About VIKcare
      </h2>
      <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-brand-navy/80 sm:text-base">
        Real stories from families who trust us with their little ones every day.
      </p>
    </div>

    <!-- Carousel -->
    <div class="mt-10 sm:mt-12" role="region" aria-roledescription="carousel" aria-label="Parent testimonials">

      <div data-track
           class="flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">

        <?php foreach ($testimonials as $i => $t):
          $th = $themes[$t['theme'] % 4];
          $initial = strtoupper(mb_substr($t['name'], 0, 1));
        ?>
        <article role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= $total ?>"
                 class="flex shrink-0 basis-full snap-start md:basis-[calc(50%-0.625rem)] lg:basis-[calc(33.333%-0.84rem)]">
          <div class="flex w-full flex-col rounded-[2rem] <?= $th['card'] ?> p-6 sm:p-7">

            <!-- quote icon + stars -->
            <div class="flex items-center justify-between">
              <span class="flex h-12 w-12 items-center justify-center rounded-[58%_42%_55%_45%/50%_55%_45%_50%] <?= $th['accent'] ?>">
                <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M9 7H5a2 2 0 00-2 2v4a2 2 0 002 2h2v2a2 2 0 01-2 2H4v2h1a4 4 0 004-4V7zm12 0h-4a2 2 0 00-2 2v4a2 2 0 002 2h2v2a2 2 0 01-2 2h-1v2h1a4 4 0 004-4V7z"/>
                </svg>
              </span>
              <div class="flex gap-0.5" role="img" aria-label="<?= (int)$t['rating'] ?> out of 5 stars">
                <?php for ($s = 0; $s < 5; $s++): ?>
                  <svg class="h-4 w-4 <?= $s < $t['rating'] ? 'text-[#f5b82e]' : 'text-brand-navy/15' ?>" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 6.4L21 9l-5 4.5L17.5 20 12 16.5 6.5 20 8 13.5 3 9l6.4-.6z"/></svg>
                <?php endfor; ?>
              </div>
            </div>

            <!-- text -->
            <p class="mt-5 text-sm leading-relaxed text-brand-navy/85 sm:text-[15px]">
              <?= htmlspecialchars($t['text']) ?>
            </p>

            <!-- parent -->
            <div class="mt-auto flex items-center gap-3 pt-6">
              <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full <?= $th['avatar'] ?> text-base font-bold text-white">
                <?= htmlspecialchars($initial) ?>
              </span>
              <div>
                <p class="text-sm font-bold text-brand-navy"><?= htmlspecialchars($t['name']) ?></p>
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
                class="flex h-11 w-11 items-center justify-center rounded-full border-2 border-brand-navy text-brand-navy transition hover:bg-brand-navy hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-purple/30">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6"/></svg>
        </button>

        <div data-dots class="flex items-center gap-2" aria-label="Choose testimonial"></div>

        <button type="button" data-next aria-label="Next testimonial"
                class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-purple text-white transition hover:bg-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-purple/30">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
        </button>
      </div>

    </div>
  </div>
</section>

<?php 
include "./footer.php"
?>

<script>
  (function () {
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

    function gap()      { return parseFloat(getComputedStyle(track).columnGap) || 0; }
    function step()     { return slides[0].getBoundingClientRect().width + gap(); }
    function perView()  { return Math.max(1, Math.round((track.clientWidth + gap()) / step())); }
    function pages()    { return Math.max(1, slides.length - perView() + 1); }
    function current()  { return Math.min(pages() - 1, Math.round(track.scrollLeft / step())); }
    function goTo(i)    { track.scrollTo({ left: i * step(), behavior: reduceMotion ? 'auto' : 'smooth' }); }

    function next() { var i = current(); goTo(i >= pages() - 1 ? 0 : i + 1); }
    function prev() { var i = current(); goTo(i <= 0 ? pages() - 1 : i - 1); }

    function updateDots() {
      var cur = current();
      dots.forEach(function (d, i) {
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
        (function (idx) {
          var b = document.createElement('button');
          b.type = 'button';
          b.setAttribute('aria-label', 'Go to testimonial ' + (idx + 1));
          b.addEventListener('click', function () { goTo(idx); });
          dotsWrap.appendChild(b);
          dots.push(b);
        })(i);
      }
      updateDots();
    }

    function start() { if (reduceMotion) return; stop(); timer = setInterval(next, 5500); }
    function stop()  { if (timer) { clearInterval(timer); timer = null; } }

    prevBtn.addEventListener('click', prev);
    nextBtn.addEventListener('click', next);

    // Keep the dots in sync while scrolling or swiping
    var ticking = false;
    track.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () { updateDots(); ticking = false; });
    }, { passive: true });

    // Rebuild on resize (1 / 2 / 3 cards per view)
    var resizeTimer;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(buildDots, 150);
    });

    // Pause autoplay when the visitor interacts
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);
    root.addEventListener('touchstart', stop, { passive: true });
    root.addEventListener('touchend', function () { setTimeout(start, 4000); }, { passive: true });
    document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });

    buildDots();
    start();
  })();
</script> 

<!-- Count-up animation: numbers climb when the section scrolls into view -->
<script>
  (function () {
    var section = document.getElementById('impact');
    if (!section || !('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var counters = section.querySelectorAll('[data-count]');
    counters.forEach(function (el) { el.textContent = '0' + (el.dataset.suffix || ''); });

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

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          counters.forEach(run);
          observer.disconnect();
        }
      });
    }, { threshold: 0.35 });
    observer.observe(section);
  })();
</script>


</body>

</html>