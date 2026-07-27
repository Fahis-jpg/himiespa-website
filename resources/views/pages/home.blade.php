@extends('layouts.app')

@section('content')

@php
$slideshowUrls = [];

// 1. Ambil Foto Kabinet dari field 'photo'
if ($activeCabinet && $activeCabinet->photo) {
$slideshowUrls[] = Storage::url($activeCabinet->photo);
}

// 2. Masukkan foto-foto kegiatan dari Galeri
if (!empty($activityPhotos)) {
foreach ($activityPhotos as $photoPath) {
$slideshowUrls[] = Storage::url($photoPath);
}
}

// Fallback jika belum ada foto
if (empty($slideshowUrls)) {
$slideshowUrls[] = asset('images/foto-pengurus-bersama.jpg');
}
@endphp

<!-- 1. HERO SECTION WITH DYNAMIC SLIDESHOW -->
<section id="beranda" class="relative bg-himiespa-navyDark text-white py-16 px-4 overflow-hidden min-h-[600px] flex items-center">

    <!-- Alpine.js Auto Slideshow Background -->
    <div x-data="{ 
            active: 0, 
            images: {{ json_encode($slideshowUrls) }} 
         }"
        x-init="if(images.length > 1) { setInterval(() => active = (active + 1) % images.length, 4500); }"
        class="absolute inset-0 z-0 pointer-events-none">

        <template x-for="(img, index) in images" :key="index">
            <div x-show="active === index"
                x-transition:enter="transition-opacity duration-1000 ease-in-out"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-1000 ease-in-out"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-cover bg-center"
                :style="`background-image: url('${img}')`">
            </div>
        </template>
    </div>

    <!-- Black/Navy Overlay Tipis (Menjaga Keterbacaan Teks tanpa Menutupi Foto) -->
    <div class="absolute inset-0 bg-himiespa-navyDark/75 z-0 pointer-events-none"></div>

    <!-- Konten Hero (Teks Profil & Visi Misi) -->
    <div class="relative z-10 max-w-7xl mx-auto w-full">
        <!-- Teks & Card Visi Misi tetap sama... -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="bg-himiespa-pink text-white text-xs uppercase px-4 py-1.5 rounded-full font-semibold tracking-wider shadow-md">
                Himpunan Mahasiswa Ilmu Ekonomi Studi Pembangunan
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold mt-5 mb-4 tracking-tight">
                HIMIESPA
            </h1>
            <p class="text-base md:text-lg text-gray-200 leading-relaxed">
                {{ Str::limit(strip_tags($profile->about_us ?? 'HIMIESPA merupakan wadah organisasi mahasiswa Ilmu Ekonomi Studi Pembangunan yang berfokus pada pengembangan potensi akademis, karakter kepemimpinan, serta kontribusi sosial bagi masyarakat.'), 250) }}
            </p>
        </div>

        <!-- Card Visi & Misi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto mt-8">
            <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/15 shadow-xl">
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-3 h-3 rounded-full bg-himiespa-pink"></span>
                    <h3 class="text-xl font-bold text-white">Visi Himpunan</h3>
                </div>
                <p class="text-gray-200 text-sm leading-relaxed italic">
                    "{{ strip_tags($profile->vision ?? 'Menjadi himpunan mahasiswa yang solutif, unggul, serta adaptif.') }}"
                </p>
            </div>

            <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/15 shadow-xl">
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-3 h-3 rounded-full bg-himiespa-pink"></span>
                    <h3 class="text-xl font-bold text-white">Misi</h3>
                </div>
                <div class="text-gray-200 text-sm leading-relaxed">
                    @if(is_array($profile->mission ?? null))
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($profile->mission as $misi)
                        <li>{{ is_array($misi) ? implode(' ', $misi) : $misi }}</li>
                        @endforeach
                    </ul>
                    @else
                    {!! $profile->mission ?? 'Mempererat kekeluargaan dan meningkatkan prestasi mahasiswa.' !!}
                    @endif
                </div>
            </div>
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 bg-himiespa-pink hover:bg-pink-600 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition">
                <span>Profil Selengkapnya</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- 2. SEKSI KABINET & FILOSOFI LOGO -->
<section id="profil" class="w-full bg-white py-20 md:py-24 px-4 border-t border-gray-100">
    <div class="max-w-7xl mx-auto">
        <!-- Header Seksi -->
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-himiespa-pink font-bold text-sm uppercase tracking-wider bg-pink-50 px-3 py-1 rounded-full">
                Kepengurusan
            </span>
            <h2 class="text-3xl md:text-5xl font-extrabold text-himiespa-navy mt-3">
                {{ $activeCabinet->cabinet_name ?? 'Kabinet Sinergi' }}
            </h2>
            <p class="text-gray-500 text-sm md:text-base mt-3 leading-relaxed">
                {{ $activeCabinet->description ?? 'Membawa semangat kebersamaan dan inovasi untuk HIMIESPA yang lebih berdampak.' }}
            </p>
        </div>

        <!-- Grid Content (Logo & Filosofi) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 items-center">
            <!-- Logo Kabinet -->
            <div class="md:col-span-5 flex justify-center">
                <div class="relative group w-full max-w-md">
                    <div class="absolute -inset-1 bg-gradient-to-r from-himiespa-pink to-himiespa-navy rounded-3xl blur opacity-25 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative bg-gray-50 p-8 rounded-3xl border border-gray-100 flex items-center justify-center">
                        @if($activeCabinet && $activeCabinet->logo)
                        <img src="{{ Storage::url($activeCabinet->logo) }}" alt="Logo {{ $activeCabinet->cabinet_name }}" class="max-h-72 w-auto object-contain">
                        @else
                        <img src="{{ asset('images/logohimpunan.png') }}" alt="Logo Kabinet" class="max-h-72 w-auto object-contain">
                        @endif
                    </div>
                </div>
            </div>

            <!-- Filosofi Logo & Penjelasan -->
            <div class="md:col-span-7 space-y-6">
                <div class="border-l-4 border-himiespa-pink pl-4">
                    <h3 class="text-2xl font-bold text-himiespa-navy">Filosofi Logo & Makna</h3>
                    <p class="text-gray-500 text-sm">Simbol dan arah pergerakan dalam satu periode kepengurusan.</p>
                </div>

                <div class="text-gray-600 leading-relaxed space-y-4 text-sm md:text-base">
                    @if($activeCabinet && $activeCabinet->logo_philosophy)
                    {!! $activeCabinet->logo_philosophy !!}
                    @else
                    <p>
                        Logo Kabinet Sinergi melambangkan pilar-pilar kekuatan yang saling bertaut. Warna <strong>Navy</strong> melambangkan keteguhan dan profesionalisme, sedangkan warna <strong>Pink</strong> merepresentasikan energi muda, kreativitas, dan empati.
                    </p>
                    @endif
                </div>

                <div class="pt-4">
                    <a href="{{ route('departments.index') }}" class="inline-flex items-center gap-2 text-himiespa-navy font-bold hover:text-himiespa-pink transition">
                        <span>Selengkapnya Tentang Kabinet Kami</span>
                        &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STRUKTUR BIDANG & DIVISI (REKOMENDASI 1) -->
@if(isset($departments) && $departments->count() > 0)
<section class="bg-gray-50/80 py-20 px-4 border-t border-gray-100">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
            <div>
                <span class="text-himiespa-pink font-bold text-xs uppercase tracking-widest bg-pink-50 px-3 py-1 rounded-full border border-pink-100">
                    Struktur Organisasi
                </span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-himiespa-navy mt-2">
                    Bidang & Divisi
                </h2>
                <p class="text-gray-500 text-sm mt-1">Penggerak roda organisasi {{ $activeCabinet->cabinet_name ?? 'Kabinet' }}</p>
            </div>
            <a href="{{ route('departments.index') }}" class="inline-flex items-center gap-2 text-himiespa-pink font-bold hover:text-pink-600 transition text-sm group">
                <span>Lihat Seluruh Pengurus</span>
                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
            </a>
        </div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($departments as $index => $dept)
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between relative overflow-hidden group">

                <!-- Hiasan Top Accent Line -->
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-himiespa-pink to-himiespa-navy group-hover:h-2 transition-all"></div>

                <div>
                    <!-- Header Card: Nomor/Badge & Nama Bidang -->
                    <div class="flex items-center justify-between mb-4 pt-2">
                        <span class="w-10 h-10 rounded-xl bg-pink-50 text-himiespa-pink font-extrabold flex items-center justify-center text-sm group-hover:bg-himiespa-pink group-hover:text-white transition-colors">
                            0{{ $index + 1 }}
                        </span>
                        @if($dept->children && $dept->children->count() > 0)
                        <span class="text-[11px] font-semibold text-gray-400 bg-gray-100 px-2.5 py-0.5 rounded-full">
                            {{ $dept->children->count() }} Divisi
                        </span>
                        @else
                        @endif
                    </div>

                    <h3 class="text-xl font-bold text-himiespa-navy mb-2 group-hover:text-himiespa-pink transition-colors">
                        {{ $dept->name }}
                    </h3>

                    <p class="text-xs text-gray-500 leading-relaxed mb-6">
                        {{ $dept->description ?? 'Bertanggung jawab atas koordinasi pergerakan dan eksekusi program kerja bidang.' }}
                    </p>
                </div>

                <!-- Bagian Bawah: Daftar Sub-Divisi berbentuk Pills / Badges -->
                <div class="pt-4 border-t border-gray-100">
                    @if($dept->children && $dept->children->count() > 0)
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($dept->children as $child)
                        <span class="inline-flex items-center text-[11px] font-medium text-gray-700 bg-gray-50 border border-gray-200/60 px-2.5 py-1 rounded-lg">
                            <span class="w-1.5 h-1.5 rounded-full bg-himiespa-pink mr-1.5"></span>
                            {{ $child->name }}
                        </span>
                        @endforeach
                    </div>
                    @else
                    @endif
                </div>

            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


<!-- BERITA & KEGIATAN TERBARU -->
<section id="informasi" class="max-w-7xl mx-auto px-4 py-16 border-t border-gray-200">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-bold text-himiespa-navy">Informasi & Kegiatan</h2>
            <p class="text-gray-500 text-sm mt-1">Kabar dan artikel kegiatan terbaru Himiespa</p>
        </div>
        <a href="{{ route('posts.index') }}" class="text-himiespa-pink font-semibold hover:underline text-sm">Lihat Semua &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($latestPosts as $post)
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition border border-gray-100">
            @if($post->thumbnail)
            <img src="{{ Storage::url($post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">Tanpa Gambar</div>
            @endif
            <div class="p-6">
                <span class="text-xs font-semibold text-himiespa-pink bg-pink-50 px-2.5 py-1 rounded">
                    {{ $post->category->name ?? 'Pengumuman' }}
                </span>
                <h3 class="font-bold text-lg text-himiespa-navy mt-3 line-clamp-2">
                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-himiespa-pink">
                        {{ $post->title }}
                    </a>
                </h3>
                <p class="text-gray-500 text-sm mt-2 line-clamp-3">
                    {{ Str::limit(strip_tags($post->content), 100) }}
                </p>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-8 text-gray-500">Belum ada informasi terbaru.</div>
        @endforelse
    </div>
</section>

<!-- FORM FEEDBACK & PESAN -->
<section id="feedback" class="bg-gray-100 py-16 px-4">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-xl p-8 border-t-4 border-himiespa-pink">
        <h2 class="text-2xl font-bold text-himiespa-navy text-center mb-2">Kirim Pesan & Feedback</h2>
        <p class="text-gray-500 text-center text-sm mb-6">Punya saran atau pertanyaan untuk Kabinet Sinergi? Tuliskan di bawah ini.</p>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 text-center text-sm">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('feedback.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-himiespa-pink focus:outline-none">
                    @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-himiespa-pink focus:outline-none">
                    @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- FIELD SUBJEK BARU -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subjek / Topik</label>
                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Pertanyaan Proker / Kerjasama" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-himiespa-pink focus:outline-none">
                @error('subject') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pesan / Saran</label>
                <textarea name="message" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-himiespa-pink focus:outline-none">{{ old('message') }}</textarea>
                @error('message') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full bg-himiespa-navy hover:bg-himiespa-navyDark text-white font-bold py-3 rounded-lg shadow-md transition">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>

<!-- SECTION MEDIA PARTNER & SPONSOR -->
<section class="py-12 bg-gray-50 border-t border-gray-100 overflow-hidden relative">

    <style>
        @keyframes marqueeScroll {
            0% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .animate-marquee-custom {
            display: flex;
            width: max-content;
            animation: marqueeScroll 12s linear infinite;
        }

        .animate-marquee-custom:hover {
            animation-play-state: paused;
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 mb-6 text-center">
        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">
            Official Partners & Sponsors
        </p>
    </div>

    @if(isset($partners) && $partners->count() > 0)

    {{-- KONDISI 1: Jika Partner Sedikit (<= 4), Tampilkan di TENGAH tanpa marquee --}}
    @if($partners->count() <= 4)
        <div class="flex flex-wrap items-center justify-center gap-8 md:gap-12 max-w-5xl mx-auto px-4 py-2">
        @foreach($partners as $partner)
        <a href="{{ $partner->website_url ?? '#' }}"
            target="{{ $partner->website_url ? '_blank' : '_self' }}"
            rel="noopener noreferrer"
            class="flex items-center justify-center transition duration-300 transform hover:scale-110">
            <img src="{{ $partner->logo ? Storage::url($partner->logo) : 'https://ui-avatars.com/api/?name=' . urlencode($partner->name) }}"
                alt="{{ $partner->name }}"
                title="{{ $partner->name }}"
                class="h-12 md:h-16 w-auto object-contain rounded-xl drop-shadow-sm">
        </a>
        @endforeach
        </div>

        {{-- KONDISI 2: Jika Partner Banyak (> 4), Aktifkan MARQUEE BERJALAN --}}
        @else
        <div class="relative w-full overflow-hidden flex [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]">
            <div class="animate-marquee-custom space-x-12 items-center">

                {{-- Loop Set 1 --}}
                @foreach($partners as $partner)
                <a href="{{ $partner->website_url ?? '#' }}"
                    target="{{ $partner->website_url ? '_blank' : '_self' }}"
                    rel="noopener noreferrer"
                    class="flex items-center justify-center transition duration-300 transform hover:scale-105">
                    <img src="{{ $partner->logo ? Storage::url($partner->logo) : 'https://ui-avatars.com/api/?name=' . urlencode($partner->name) }}"
                        alt="{{ $partner->name }}"
                        title="{{ $partner->name }}"
                        class="h-10 md:h-12 w-auto object-contain rounded-xl">
                </a>
                @endforeach

                {{-- Loop Set 2 (Duplikasi untuk Seamless Looping) --}}
                @foreach($partners as $partner)
                <a href="{{ $partner->website_url ?? '#' }}"
                    target="{{ $partner->website_url ? '_blank' : '_self' }}"
                    rel="noopener noreferrer"
                    class="flex items-center justify-center transition duration-300 transform hover:scale-105">
                    <img src="{{ $partner->logo ? Storage::url($partner->logo) : 'https://ui-avatars.com/api/?name=' . urlencode($partner->name) }}"
                        alt="{{ $partner->name }}"
                        title="{{ $partner->name }}"
                        class="h-10 md:h-12 w-auto object-contain rounded-xl">
                </a>
                @endforeach

            </div>
        </div>
        @endif

        @else
        <p class="text-center text-xs text-gray-400 italic">Belum ada partner terdaftar.</p>
        @endif
</section>

@endsection