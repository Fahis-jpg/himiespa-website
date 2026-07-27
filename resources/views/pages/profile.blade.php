@extends('layouts.app')

@section('content')
<!-- 1. HERO SECTION PROFIL -->
<section class="relative bg-gradient-to-b from-himiespa-navyDark via-himiespa-navy to-gray-900 text-white py-24 px-4 overflow-hidden">
    <!-- Accent Background Glow -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-himiespa-pink/15 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-4xl mx-auto relative z-10 text-center">
        <span class="inline-block px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 text-himiespa-pink font-semibold text-xs tracking-wider uppercase mb-4">
            Profil Organisasi
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4">
            {{ $organization->name ?? 'Himpunan Mahasiswa Ilmu Ekonomi Studi Pembangunan' }}
        </h1>
        <p class="text-gray-300 text-base md:text-lg leading-relaxed max-w-2xl mx-auto">
            Wadah aspirasi, pengawasan, dan pengembangan potensi mahasiswa Ilmu Ekonomi dan Studi Pembangunan.
        </p>
    </div>
</section>

<!-- 2. SEJARAH & TENTANG KAMI -->
<section class="py-20 bg-white px-4">
    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
        <div class="md:col-span-5 flex justify-center">
            <div class="relative w-64 h-64 md:w-80 md:h-80 bg-gray-50 rounded-3xl p-8 border border-gray-100 shadow-sm flex items-center justify-center">
                <!-- Logo Himpunan -->
                <img src="{{ isset($organization->logo) ? Storage::url($organization->logo) : asset('images/logo-himiespa.png') }}"
                    alt="Logo Himiespa"
                    class="w-full h-full object-contain filter drop-shadow-md">
            </div>
        </div>

        <div class="md:col-span-7 space-y-4">
            <div class="flex items-center gap-2 text-himiespa-pink font-bold text-xs uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-himiespa-pink"></span>
                Tentang Kami
            </div>
            <h2 class="text-2xl md:text-4xl font-extrabold text-himiespa-navy">
                Sejarah Singkat
            </h2>
            <div class="text-gray-600 leading-relaxed text-sm md:text-base space-y-3">
                @if(isset($organization->history))
                {!! nl2br(e($organization->history)) !!}
                @else
                <p>
                    Himpunan Mahasiswa Ilmu Ekonomi Studi Pembangunan (HIMIESPA) didirikan sebagai wadah untuk menyatukan seluruh mahasiswa IE dalam mengembangkan intelektualitas, integritas, dan kepedulian sosial.
                </p>
                <p>
                    Sejak awal berdirinya, HIMIESPA berkomitmen penuh menjadi pilar akademis dan non-akademis yang adaptif terhadap perubahan zaman serta responsif terhadap isu-isu perekonomian lokal maupun nasional.
                </p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- 3. VISI & MISI -->
<section class="py-20 bg-gray-50 px-4">
    <div class="max-w-5xl mx-auto space-y-12">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl md:text-4xl font-extrabold text-himiespa-navy">
                Visi & Misi
            </h2>
            <p class="text-gray-500 text-sm mt-2">
                Arah langkah dan komitmen organisasi dalam menjalankan fungsi kemahasiswaan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Visi Card -->
            <div class="md:col-span-1 bg-himiespa-navy text-white rounded-3xl p-8 flex flex-col justify-between relative overflow-hidden">
                <div class="relative z-10">
                    <span class="inline-block px-3 py-1 bg-white/10 text-himiespa-pink rounded-lg font-bold text-xs tracking-wider uppercase mb-4">
                        Visi Utama
                    </span>
                    <p class="text-base md:text-lg font-medium leading-relaxed italic">
                        "{{ $organization->vision ?? 'Mewujudkan HIMIESPA sebagai himpunan yang inklusif, kolaboratif, dan berintegritas tinggi dalam mencetak mahasiswa yang berdaya saing.' }}"
                    </p>
                </div>
            </div>

            <!-- Bagian Misi Organisasi -->
            <div class="md:col-span-2 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
                <h3 class="text-lg font-bold text-himiespa-navy mb-4 flex items-center gap-2">
                    <span class="w-3 h-3 bg-himiespa-pink rounded-full"></span>
                    Misi Organisasi
                </h3>

                @if(!empty($organization?->mission))
                <ul class="space-y-3 text-gray-600 text-sm md:text-base">
                    @if(is_array($organization->mission))
                    {{-- 1. JIKA MISI BERBENTUK ARRAY (dari Repeater / JSON) --}}
                    @foreach($organization->mission as $item)
                    <li class="flex items-start gap-3">
                        <span class="text-himiespa-pink font-bold">•</span>
                        {{-- Ambil teks jika berupa array multidimensi atau array biasa --}}
                        <span>{{ is_array($item) ? ($item['mission'] ?? $item['text'] ?? implode(' ', $item)) : $item }}</span>
                    </li>
                    @endforeach
                    @else
                    {{-- 2. JIKA MISI BERBENTUK STRING / TEXT BIASA --}}
                    <li class="flex items-start gap-3">
                        <span class="text-himiespa-pink font-bold">•</span>
                        <span>{!! nl2br(e($organization->mission)) !!}</span>
                    </li>
                    @endif
                </ul>
                @else
                {{-- 3. FALLBACK JIKA DATA KOSONG --}}
                <ul class="space-y-3 text-gray-600 text-sm md:text-base">
                    <li class="flex items-start gap-3">
                        <span class="text-himiespa-pink font-bold">•</span>
                        <span>Meningkatkan kualitas akademik dan riset ilmiah bagi seluruh mahasiswa Ilmu Ekonomi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-himiespa-pink font-bold">•</span>
                        <span>Membangun jejaring alumni dan kemitraan eksternal yang solid dan berkelanjutan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-himiespa-pink font-bold">•</span>
                        <span>Menyelenggarakan kegiatan pengabdian masyarakat yang berdampak nyata.</span>
                    </li>
                </ul>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- 4. RIWAYAT KABINET (OPTIONAL) -->
@if(isset($cabinetHistory) && $cabinetHistory->count() > 0)
<section class="py-20 bg-white px-4">
    <div class="max-w-5xl mx-auto space-y-10">
        <div class="text-center">
            <h2 class="text-2xl md:text-3xl font-extrabold text-himiespa-navy">
                Jejak Perjalanan Kabinet
            </h2>
            <p class="text-gray-500 text-sm mt-1">Daftar kepengurusan dari periode ke periode</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($cabinetHistory as $cabinet)
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 hover:border-pink-200 transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-himiespa-pink bg-pink-50 px-2.5 py-1 rounded-md">
                        {{ $cabinet->year ?? 'Periode' }}
                    </span>
                    @if($cabinet->is_active)
                    <span class="text-[10px] font-bold bg-green-100 text-green-700 px-2 py-0.5 rounded-full">
                        Aktif
                    </span>
                    @endif
                </div>
                <h3 class="font-bold text-himiespa-navy text-lg">{{ $cabinet->cabinet_name }}</h3>
                <p class="text-xs text-gray-500 mt-2 line-clamp-2">
                    {{ $cabinet->description ?? 'Kepengurusan HIMIESPA' }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection