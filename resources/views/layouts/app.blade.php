<!DOCTYPE html>
<html lang="id" class="scroll-smooth scroll-pt-20">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'HIMIESPA - Himpunan Mahasiswa Ilmu Ekonomi Studi Pembangunan' }}</title>

    <!-- Tailwind CSS (via CDN untuk pengembangan cepat) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        himiespa: {
                            pink: '#EC60A8',
                            navy: '#113285',
                            navyDark: '#0D2058',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

    <nav x-data="{ open: false }" class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">

                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-x-3">
                        <img src="{{ asset('images/logohimpunan.png') }}" alt="Logo Himiespa" class="h-12 w-auto">
                        <div class="flex flex-col">
                            <span class="text-xl font-extrabold text-himiespa-navy tracking-wide">HIMIESPA</span>
                            <span class="text-xs font-semibold text-himiespa-pink">Kabinet Sinergi</span>
                        </div>
                    </a>
                </div>

                <div id="navbar-menu" class="hidden md:flex items-center space-x-6 text-sm font-medium">

                    {{-- 1. Beranda --}}
                    <a href="{{ route('home') }}"
                        class="nav-link transition {{ request()->routeIs('home') ? 'text-himiespa-pink font-bold' : 'text-gray-700 hover:text-himiespa-pink' }}">
                        Beranda
                    </a>

                    {{-- 2. Profil Kepengurusan --}}
                    <a href="{{ route('departments.index') }}"
                        class="nav-link transition {{ request()->routeIs('departments.*') ? 'text-himiespa-pink font-bold' : 'text-gray-700 hover:text-himiespa-pink' }}">
                        Profil Kepengurusan
                    </a>

                    {{-- 3. Informasi / Berita --}}
                    <a href="{{ route('posts.index') }}"
                        class="nav-link transition {{ request()->routeIs('posts.*') ? 'text-himiespa-pink font-bold' : 'text-gray-700 hover:text-himiespa-pink' }}">
                        Informasi
                    </a>

                    {{-- 4. Feedback (Anchor ke Home) --}}
                    <a href="{{ route('home') }}#feedback"
                        class="nav-link text-gray-700 hover:text-himiespa-pink transition">
                        Feedback
                    </a>

                    {{-- 5. Official Store --}}
                    <a href="{{ route('products.index') }}"
                        class="transition {{ request()->routeIs('products.*') ? 'text-himiespa-pink font-bold' : 'text-gray-700 hover:text-himiespa-pink' }}">
                        Official Store
                    </a>
                </div>

                <div class="flex items-center md:hidden">
                    <button @click="open = !open" class="text-gray-600 hover:text-himiespa-navy focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-4 space-y-1 shadow-lg">

            <a href="{{ route('home') }}#beranda" data-nav-link="beranda" @click="open = false" class="nav-link block px-3 py-2.5 rounded-lg text-base font-medium text-gray-700 hover:text-himiespa-pink hover:bg-pink-50 transition">
                Beranda
            </a>

            <a href="{{ Route::has('cabinet.index') ? route('cabinet.index') : route('home') . '#profil' }}" data-nav-link="profil" @click="open = false" class="nav-link block px-3 py-2.5 rounded-lg text-base font-medium transition {{ (request()->routeIs('cabinet.*') || request()->routeIs('structure.*')) ? 'text-himiespa-pink bg-pink-50 font-bold' : 'text-gray-700 hover:bg-gray-50 hover:text-himiespa-pink' }}">
                Profil Kepengurusan
            </a>

            <a href="{{ route('home') }}" @click="open = false" class="block px-3 py-2.5 rounded-lg text-base font-medium transition {{ request()->routeIs('home') ? 'text-himiespa-pink bg-pink-50 font-bold' : 'text-gray-700 hover:bg-gray-50 hover:text-himiespa-pink' }}">
                Beranda
            </a>

            <a href="{{ route('departments.index') }}" @click="open = false" class="block px-3 py-2.5 rounded-lg text-base font-medium transition {{ request()->routeIs('departments.*') ? 'text-himiespa-pink bg-pink-50 font-bold' : 'text-gray-700 hover:bg-gray-50 hover:text-himiespa-pink' }}">
                Profil Kepengurusan
            </a>

            <a href="{{ route('posts.index') }}" @click="open = false" class="block px-3 py-2.5 rounded-lg text-base font-medium transition {{ request()->routeIs('posts.*') ? 'text-himiespa-pink bg-pink-50 font-bold' : 'text-gray-700 hover:bg-gray-50 hover:text-himiespa-pink' }}">
                Informasi
            </a>

            <a href="{{ route('home') }}#feedback" @click="open = false" class="block px-3 py-2.5 rounded-lg text-base font-medium text-gray-700 hover:text-himiespa-pink hover:bg-pink-50 transition">
                Feedback
            </a>

            <a href="{{ route('products.index') }}" @click="open = false" class="block px-3 py-2.5 rounded-lg text-base font-medium transition {{ request()->routeIs('products.*') ? 'text-himiespa-pink bg-pink-50 font-bold' : 'text-gray-700 hover:bg-gray-50 hover:text-himiespa-pink' }}">
                Official Store
            </a>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-himiespa-navy text-white pt-12 pb-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">

            <div class="md:col-span-2 md:pr-12">
                <h3 class="text-xl font-bold mb-3 text-himiespa-pink">HIMIESPA</h3>
                <p class="text-sm text-gray-300 leading-relaxed mb-4">
                    Website Resmi Himpunan Mahasiswa Ilmu Ekonomi Studi Pembangunan<br>
                    Universitas Pembangunan Nasional "Veteran" Jawa Timur.
                </p>
                @auth
                <a href="{{ url('/admin') }}" class="bg-himiespa-navy text-white text-xs px-3 py-2 rounded-lg font-semibold hover:bg-himiespa-navyDark transition border border-gray-600 hover:border-himiespa-pink">
                    Dashboard Admin
                </a>
                @else
                <a href="{{ url('/admin/login') }}" class="text-xs text-gray-500 hover:text-himiespa-pink transition">
                    Admin
                </a>
                @endauth
            </div>

            <div class="md:justify-self-center">
                <h4 class="text-lg font-semibold mb-3 border-b-2 border-himiespa-pink inline-block pb-1">Tautan Cepat</h4>
                <ul class="space-y-2 text-sm text-gray-300">
                    <li><a href="{{ route('profile.index') }}" class="hover:text-himiespa-pink transition-colors duration-200">Profil Himpunan</a></li>
                    <li><a href="{{ route('departments.index') }}" class="hover:text-himiespa-pink transition-colors duration-200"> Kepengurusan</a></li>
                    <li><a href="{{ route('posts.index') }}" class="hover:text-himiespa-pink transition-colors duration-200">Informasi</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-himiespa-pink transition-colors duration-200">Official Store</a></li>
                    <li><a href="{{ route('galleries.index') }}" class="hover:text-himiespa-pink transition-colors duration-200">Galeri Kegiatan</a></li>
                </ul>
            </div>

            <div class="md:justify-self-end">
                <h4 class="text-lg font-semibold mb-3 border-b-2 border-himiespa-pink inline-block pb-1">Sekretariat</h4>
                <p class="text-sm text-gray-300 leading-relaxed">
                    Gedung Student Center FEB<br>
                    Email: info@himiespa.org<br>
                    Instagram: @himiespa_official
                </p>
            </div>

        </div>

        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col items-center justify-center text-center text-xs text-gray-300 space-y-1">
            <p>&copy; {{ date('Y') }} HIMIESPA. All Rights Reserved.</p>

            <p>
                Developed by
                <a href="https://instagram.com/fhisssp" target="_blank" class="font-semibold text-white hover:text-himiespa-pink transition-colors">
                    FahisPrasetya
                </a>
            </p>
        </div>
    </footer>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = document.querySelectorAll('[data-nav-link]');

            const sections = Array.from(navLinks).map(link => {
                const id = link.getAttribute('data-nav-link');
                return document.getElementById(id);
            }).filter(section => section !== null);

            const observerOptions = {
                root: null,
                rootMargin: '-20% 0px -60% 0px',
                threshold: 0
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const activeId = entry.target.id;

                        navLinks.forEach(link => {
                            link.classList.remove('text-himiespa-pink', 'font-bold');
                            link.classList.add('text-gray-700');
                        });

                        const activeLink = document.querySelector(`[data-nav-link="${activeId}"]`);
                        if (activeLink) {
                            activeLink.classList.remove('text-gray-700');
                            activeLink.classList.add('text-himiespa-pink', 'font-bold');
                        }
                    }
                });
            }, observerOptions);

            sections.forEach(section => observer.observe(section));
        });
    </script>

</body>

</html>