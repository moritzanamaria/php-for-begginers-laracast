<!doctype html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Anamaria</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-50 text-slate-900 antialiased">

    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="/*" class="text-xl font-bold tracking-tight text-indigo-600">
                Anamaria<span class="text-slate-900">Moritz</span>
            </a>

            <nav class="hidden space-x-8 md:flex">
                <a href="/*" class="text-sm font-medium text-slate-600 transition hover:text-indigo-600">Home</a>
                <a href="/about.php"
                    class="text-sm font-medium text-slate-600 transition hover:text-indigo-600">About</a>
                <a href="/contact.php"
                    class="text-sm font-medium text-slate-600 transition hover:text-indigo-600">Contact</a>
            </nav>


            <button id="menu-btn" aria-label="Toggle Menu"
                class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden">
            <nav class="flex flex-col space-y-3">
                <a href="/*" class="mobile-link text-slate-600 hover:text-indigo-600">Home</a>
                <a href="/about.php" class="mobile-link text-slate-600 hover:text-indigo-600">About</a>
                <a href="/contact.php" class="mobile-link text-slate-600 hover:text-indigo-600">Contact</a>
            </nav>
        </div>
    </header>

    <section class="mx-auto max-w-6xl px-4 py-24 text-center sm:px-6 lg:py-32">
        <span class="rounded-full bg-indigo-50 px-3.5 py-1.5 text-sm font-semibold text-indigo-600">
            Anamaria Moritz
        </span>
        <h1 class="mx-auto mt-6 max-w-4xl text-4xl font-extrabold tracking-tight text-slate-900 sm:text-6xl">
            It's the about page :)
        </h1>
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-slate-900 py-10 text-slate-400">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 sm:flex-row sm:px-6">
            <p class="text-sm">&copy; 2026 AnamariaMoritz. All rights reserved.</p>
            <div class="flex space-x-6 text-sm">
                <a href="/*" class="hover:text-white">Home</a>
                <a href="/about.php" class="hover:text-white">About</a>
                <a href="/contact.php" class="hover:text-white">Contact</a>
            </div>
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileLinks = document.querySelectorAll('.mobile-link');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    </script>
</body>

</html>