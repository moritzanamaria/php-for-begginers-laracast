<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/80 backdrop-blur-md">
  <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
    <a href="#" class="text-xl font-bold tracking-tight text-indigo-600">
      Anamaria<span class="text-slate-900">Moritz</span>
    </a>

    <nav class="hidden space-x-8 md:flex">
      <a href="/" class="<?= urlIs('/') ? 'bg-gray-900 text-white' : 'text-gray-300' ?> text-sm font-medium text-slate-600 transition hover:text-indigo-600">Home</a>
      <a href="/about.php" class="<?= urlIs('/about.php') ? 'bg-gray-900 text-white' : 'text-gray-300' ?> text-sm font-medium text-slate-600 transition hover:text-indigo-600">About</a>
      <a href="/contact.php" class="<?= urlIs ('/contact.php') ? 'bg-gray-900 text-white' : 'text-gray-300' ?> text-sm font-medium text-slate-600 transition hover:text-indigo-600">Contact</a>
      <a href="/testing.php" class="<?= urlIs ('/testing.php') ? 'bg-gray-900 text-white' : 'text-gray-300' ?> text-sm font-medium text-slate-600 transition hover:text-indigo-600">Testing</a>

    </nav>


    <button id="menu-btn" aria-label="Toggle Menu" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden">
      <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>
  </div>

  <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden">
    <nav class="flex flex-col space-y-3">
      <a href="/" class="<?= urlIs('/') ? 'bg-gray-900 text-white' : 'text-gray-300' ?> mobile-link text-slate-600 hover:text-indigo-600">Home</a>
      <a href="/about.php" class="<?= urlIs('/about.php') ? 'bg-gray-900 text-white' : 'text-gray-300' ?> mobile-link text-slate-600 hover:text-indigo-600">About</a>
      <a href="/contact.php" class="<?= urlIs ('/contact.php') ? 'bg-gray-900 text-white' : 'text-gray-300' ?> mobile-link text-slate-600 hover:text-indigo-600">Contact</a>
      <a href="/testing.php" class="<?= urlIs ('/testing.php') ? 'bg-gray-900 text-white' : 'text-gray-300' ?> mobile-link text-slate-600 hover:text-indigo-600">Testing</a>

    </nav>
  </div>
</header>