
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
          Playgroup
          </a>

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
           Nursery
          </a>

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            preschool
          </a>

          <a href="#" class="block px-4 py-3 text-sm text-brand-navy hover:bg-gray-50 hover:text-brand-purple">
            Daycare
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

  const programsBtn = document.getElementById('mobProgramsBtn');
  const programsMenu = document.getElementById('mobPrograms');
  const mobChevron = document.getElementById('mobChevron');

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

  // Close Mobile Programs
  function closePrograms() {
    programsMenu.classList.remove('open');
    mobChevron.classList.remove('rotate-180');

    programsBtn.setAttribute('aria-expanded', 'false');
    programsMenu.setAttribute('aria-hidden', 'true');
  }

  // Toggle Mobile Programs Dropdown
  programsBtn.addEventListener('click', () => {
    const isOpen = programsBtn.getAttribute('aria-expanded') === 'true';

    programsMenu.classList.toggle('open', !isOpen);
    mobChevron.classList.toggle('rotate-180', !isOpen);

    programsBtn.setAttribute('aria-expanded', String(!isOpen));
    programsMenu.setAttribute('aria-hidden', String(isOpen));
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
