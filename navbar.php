<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Responsive Navbar</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link
    href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  />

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
            }
          }
        }
      }
    };
  </script>

  <style>
    html {
      scroll-behavior: smooth;
    }

    .mobile-menu {
      transition: max-height 0.35s ease, opacity 0.3s ease;
      max-height: 0;
      opacity: 0;
      overflow: hidden;
    }

    .mobile-menu.open {
      max-height: 650px;
      opacity: 1;
    }

    .programs-menu {
      transition: max-height 0.3s ease, opacity 0.3s ease;
      max-height: 0;
      opacity: 0;
      overflow: hidden;
    }

    .programs-menu.open {
      max-height: 200px;
      opacity: 1;
    }

    @media (min-width: 1024px) {
      .mobile-menu {
        display: none !important;
      }
    }
  </style>
</head>

<body class="font-sans">

<!-- ========== TOP BAR (scrolls away; navbar below stays sticky) ========== -->
<div class="bg-brand-navy text-white">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-3 py-2 text-xs sm:gap-3 sm:px-6 sm:text-[13px] lg:px-8">

    <!-- Contact info -->
    <div class="flex min-w-0 items-center gap-3 sm:gap-6">

      <!-- Phone: replace the number in both places -->
      <a href="tel:+919999999999"
        class="flex items-center gap-2 transition hover:text-brand-green"
        aria-label="Call us">
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M6.6 10.8a15.1 15.1 0 006.6 6.6l2.2-2.2a1 1 0 011-.25 11.4 11.4 0 003.6.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.45.57 3.57a1 1 0 01-.25 1z"/>
        </svg>
        <span class="whitespace-nowrap font-medium">+91 99999 99999</span>
      </a>

      <!-- Email: replace the address in both places -->
      <a href="mailto:info@example.com"
        class="flex items-center gap-2 transition hover:text-brand-green"
        aria-label="Email us">
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4.2l-8 5-8-5V6l8 5 8-5v2.2z"/>
        </svg>
        <span class="hidden font-medium md:inline">info@example.com</span>
      </a>

    </div>

    <!-- Social + Admission Enquiry -->
    <div class="flex shrink-0 items-center gap-3 sm:gap-4">

      <ul class="hidden items-center gap-1 sm:flex">
        <li>
          <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer"
            aria-label="Facebook"
            class="flex h-7 w-7 items-center justify-center rounded-full transition hover:bg-white/15 hover:text-brand-green">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M13.5 21v-8h2.7l.4-3.2h-3.1V7.8c0-.9.3-1.5 1.6-1.5h1.7V3.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1v2.4H7.7V13h2.7v8h3.1z"/>
            </svg>
          </a>
        </li>
        <li>
          <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer"
            aria-label="YouTube"
            class="flex h-7 w-7 items-center justify-center rounded-full transition hover:bg-white/15 hover:text-brand-green">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M21.6 7.2a2.5 2.5 0 00-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 002.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 001.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 001.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3-5.2 3z"/>
            </svg>
          </a>
        </li>
        <li>
          <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"
            aria-label="Instagram"
            class="flex h-7 w-7 items-center justify-center rounded-full transition hover:bg-white/15 hover:text-brand-green">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <rect x="3" y="3" width="18" height="18" rx="5"/>
              <circle cx="12" cy="12" r="4"/>
              <circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/>
            </svg>
          </a>
        </li>
      </ul>

      <a href="https://www.learningcurveindia.co.in/contacts.php"
        target="_blank" rel="noopener noreferrer"
        class="whitespace-nowrap rounded-full bg-brand-green px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white hover:text-brand-navy sm:px-4 sm:py-1 sm:text-[13px]">
        Admission Enquiry
      </a>

    </div>

  </div>
</div>
<!-- ========== END TOP BAR ========== -->

<header class="sticky top-0 z-50 bg-white shadow-sm">

  <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">

    <!-- Logo -->
    <a href="./index.php" class="shrink-0">
      <img
        src="./assets/viccareLOGO.png"
        alt="Company Logo"
        class="h-16 w-18 sm:h-14"
      />
    </a>

    <!-- Desktop Navigation -->
    <ul class="hidden items-center gap-5 xl:gap-8 lg:flex">

      <li>
        <a href="#"
          class="relative pb-1 text-[15px] font-semibold text-brand-navy after:absolute after:-bottom-0.5 after:left-0 after:h-[3px] after:w-full after:rounded-full after:bg-brand-green">
          Home
        </a>
      </li>

      <li>
        <a href="#"
          class="pb-1 text-[15px] font-medium text-brand-navy transition hover:text-brand-purple">
          About
        </a>
      </li>

      <!-- Desktop Dropdown -->
      <li class="group relative">

        <button
          type="button"
          class="flex items-center gap-1 pb-1 text-[15px] font-medium text-brand-navy transition hover:text-brand-purple"
          aria-haspopup="true"
        >
          Programs

          <svg
            class="h-3.5 w-3.5 transition group-hover:rotate-180"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
              clip-rule="evenodd"/>
          </svg>
        </button>

        <div class="invisible absolute left-0 top-full z-50 w-56 translate-y-2 rounded-xl bg-white py-2 opacity-0 shadow-lg ring-1 ring-black/5 transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            Infantcare
          </a>

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
           Playground
          </a>

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            Nursery
          </a>

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            Kindergardan 
          </a>

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            Daycare
          </a>
          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            After School Activities 
          </a>

        </div>
      </li>

      <!-- Desktop L&D Dropdown -->
      <li class="group relative">

        <button
          type="button"
          class="flex items-center gap-1 pb-1 text-[15px] font-medium text-brand-navy transition hover:text-brand-purple"
          aria-haspopup="true"
        >
          L&amp;D

          <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
              clip-rule="evenodd"/>
          </svg>
        </button>

        <div class="invisible absolute left-0 top-full z-50 w-72 translate-y-2 rounded-xl bg-white py-2 opacity-0 shadow-lg ring-1 ring-black/5 transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            ECCE Teacher Training Course
          </a>

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            Professional Development Workshops &amp; Seminars
          </a>

        </div>
      </li>

      <li>
        <a href="#" class="pb-1 text-[15px] font-medium text-brand-navy transition hover:text-brand-purple">
          Our Impact
        </a>
      </li>

      <li>
        <a href="#" class="pb-1 text-[15px] font-medium text-brand-navy transition hover:text-brand-purple">
          Get Involved
        </a>
      </li>

      <li>
        <a href="#" class="pb-1 text-[15px] font-medium text-brand-navy transition hover:text-brand-purple">
          Contact
        </a>
      </li>

    </ul>

    <!-- Desktop Donate Button -->
    <a href="#"
      class="hidden items-center gap-2 rounded-full bg-brand-purple px-6 py-2.5 text-[15px] font-semibold text-white shadow-md transition hover:bg-brand-navy lg:inline-flex">

      Enroll Now 

      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 21s-7.5-4.6-10-9.5C0.4 8 2.3 4 6 4c2 0 3.4 1.1 4 2.2h4C14.6 5.1 16 4 18 4c3.7 0 5.6 4 4 7.5-2.5 4.9-10 9.5-10 9.5z"/>
      </svg>

    </a>

    <!-- Mobile Hamburger -->
    <button
      id="menuBtn"
      type="button"
      aria-label="Open navigation menu"
      aria-expanded="false"
      aria-controls="mobileMenu"
      class="inline-flex items-center justify-center rounded-lg p-2 text-brand-navy transition hover:bg-gray-100 lg:hidden"
    >

      <!-- Open Icon -->
      <svg id="iconOpen"
        class="h-7 w-7"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="2"
      >
        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>

      <!-- Close Icon -->
      <svg id="iconClose"
        class="hidden h-7 w-7"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="2"
      >
        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
      </svg>

    </button>

  </nav>

  <!-- Mobile Navigation -->
  <div
    id="mobileMenu"
    class="mobile-menu border-t border-gray-100 bg-white lg:hidden"
    aria-hidden="true"
  >

    <ul class="space-y-1 px-4 py-4 sm:px-6">

      <li>
        <a href="#"
          class="block rounded-lg border-l-4 border-brand-green bg-gray-50 px-3 py-3 font-semibold text-brand-navy">
          Home
        </a>
      </li>

      <li>
        <a href="#"
          class="block rounded-lg px-3 py-3 font-medium text-brand-navy transition hover:bg-gray-50">
          About
        </a>
      </li>

      <!-- Mobile Programs Dropdown -->
      <li>

        <button
          id="mobProgramsBtn"
          type="button"
          aria-expanded="false"
          aria-controls="mobPrograms"
          class="flex w-full items-center justify-between rounded-lg px-3 py-3 font-medium text-brand-navy transition hover:bg-gray-50"
        >

          Programs

          <svg
            id="mobChevron"
            class="h-4 w-4 transition-transform duration-300"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
              clip-rule="evenodd"/>
          </svg>

        </button>

        <ul
          id="mobPrograms"
          class="programs-menu ml-4 border-l border-gray-200 pl-3"
          aria-hidden="true"
        >

          <li>
            <a href="#" class="block rounded-lg px-3 py-2.5 text-sm text-brand-navy hover:bg-gray-50">
              Playgroup
            </a>
          </li>

          <li>
            <a href="#" class="block rounded-lg px-3 py-2.5 text-sm text-brand-navy hover:bg-gray-50">
              Nursery
            </a>
          </li>

          <li>
            <a href="#" class="block rounded-lg px-3 py-2.5 text-sm text-brand-navy hover:bg-gray-50">
              preschool
            </a>
          </li>
           <li>
            <a href="#" class="block rounded-lg px-3 py-2.5 text-sm text-brand-navy hover:bg-gray-50">
               Daycare
            </a>
          </li>

        </ul>

      </li>

      <!-- Mobile L&D Dropdown -->
      <li>

        <button
          id="mobLdBtn"
          type="button"
          aria-expanded="false"
          aria-controls="mobLd"
          class="flex w-full items-center justify-between rounded-lg px-3 py-3 font-medium text-brand-navy transition hover:bg-gray-50"
        >
          L&amp;D

          <svg id="mobLdChevron" class="h-4 w-4 transition-transform duration-300" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
              clip-rule="evenodd"/>
          </svg>
        </button>

        <ul id="mobLd" class="programs-menu ml-4 border-l border-gray-200 pl-3" aria-hidden="true">
          <li>
            <a href="#" class="block rounded-lg px-3 py-2.5 text-sm text-brand-navy hover:bg-gray-50">
              ECCE Teacher Training Course
            </a>
          </li>
          <li>
            <a href="#" class="block rounded-lg px-3 py-2.5 text-sm text-brand-navy hover:bg-gray-50">
              Professional Development Workshops &amp; Seminars
            </a>
          </li>
        </ul>

      </li>

      <li>
        <a href="#" class="block rounded-lg px-3 py-3 font-medium text-brand-navy hover:bg-gray-50">
          Our Impact
        </a>
      </li>

      <li>
        <a href="#" class="block rounded-lg px-3 py-3 font-medium text-brand-navy hover:bg-gray-50">
          Get Involved
        </a>
      </li>

      <li>
        <a href="#" class="block rounded-lg px-3 py-3 font-medium text-brand-navy hover:bg-gray-50">
          Contact
        </a>
      </li>

      <!-- Mobile Donate -->
      <li class="pt-3">

        <a href="#"
          class="flex w-full items-center justify-center gap-2 rounded-full bg-brand-purple px-6 py-3.5 font-semibold text-white shadow-md transition hover:bg-brand-navy">

           Enroll Now 

          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 21s-7.5-4.6-10-9.5C0.4 8 2.3 4 6 4c2 0 3.4 1.1 4 2.2h4C14.6 5.1 16 4 18 4c3.7 0 5.6 4 4 7.5-2.5 4.9-10 9.5-10 9.5z"/>
          </svg>

        </a>

      </li>

    </ul>

  </div>

</header>

<script>
  const menuBtn = document.getElementById('menuBtn');
  const mobileMenu = document.getElementById('mobileMenu');

  const iconOpen = document.getElementById('iconOpen');
  const iconClose = document.getElementById('iconClose');

  // Toggle Mobile Menu
  function toggleMobileMenu(open) {
    mobileMenu.classList.toggle('open', open);
    iconOpen.classList.toggle('hidden', open);
    iconClose.classList.toggle('hidden', !open);

    menuBtn.setAttribute('aria-expanded', String(open));
    menuBtn.setAttribute(
      'aria-label',
      open ? 'Close navigation menu' : 'Open navigation menu'
    );

    mobileMenu.setAttribute('aria-hidden', String(!open));

    if (!open) {
      closePrograms();
    }
  }

  menuBtn.addEventListener('click', () => {
    const isOpen = menuBtn.getAttribute('aria-expanded') === 'true';
    toggleMobileMenu(!isOpen);
  });

  // Mobile dropdowns (Programs + L&D)
  const mobileDropdowns = [
    { btn: 'mobProgramsBtn', menu: 'mobPrograms', chevron: 'mobChevron' },
    { btn: 'mobLdBtn',       menu: 'mobLd',       chevron: 'mobLdChevron' }
  ].map(d => ({
    btn: document.getElementById(d.btn),
    menu: document.getElementById(d.menu),
    chevron: document.getElementById(d.chevron)
  }));

  function setDropdown({ btn, menu, chevron }, open) {
    menu.classList.toggle('open', open);
    chevron.classList.toggle('rotate-180', open);
    btn.setAttribute('aria-expanded', String(open));
    menu.setAttribute('aria-hidden', String(!open));
  }

  // Kept under the old name so toggleMobileMenu() still works
  function closePrograms() {
    mobileDropdowns.forEach(d => setDropdown(d, false));
  }

  mobileDropdowns.forEach(d => {
    d.btn.addEventListener('click', () => {
      const isOpen = d.btn.getAttribute('aria-expanded') === 'true';
      setDropdown(d, !isOpen);
    });
  });

  // Close Menu When Clicking Navigation Links
  mobileMenu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      toggleMobileMenu(false);
    });
  });

  // Close Menu When Clicking Outside
  document.addEventListener('click', (event) => {
    if (
      !menuBtn.contains(event.target) &&
      !mobileMenu.contains(event.target) &&
      menuBtn.getAttribute('aria-expanded') === 'true'
    ) {
      toggleMobileMenu(false);
    }
  });

  // Close Menu With Escape Key
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      toggleMobileMenu(false);
    }
  });

  // Reset menu when switching to desktop
  window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) {
      toggleMobileMenu(false);
    }
  });
</script>

</body>
</html>
