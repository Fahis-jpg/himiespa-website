@extends('layouts.app')

@section('content')
<!-- 1. HEADER ARTIKEL -->
<section class="relative bg-gradient-to-b from-himiespa-navyDark via-himiespa-navy to-gray-900 text-white pt-24 pb-16 px-4">
    <div class="max-w-4xl mx-auto text-center relative z-10">

        <!-- Breadcrumb / Kategori -->
        <div class="flex items-center justify-center gap-2 mb-4 text-xs font-semibold uppercase tracking-wider">
            <a href="{{ route('posts.index') }}" class="text-gray-400 hover:text-white transition">Informasi</a>
            <span class="text-himiespa-pink">•</span>
            <span class="text-himiespa-pink">{{ $post->category->name ?? 'Berita' }}</span>
        </div>

        <!-- Judul Artikel -->
        <h1 class="text-2xl sm:text-3xl md:text-5xl font-extrabold tracking-tight leading-tight mb-6 text-white">
            {{ $post->title }}
        </h1>

        <!-- Meta Info (Penulis & Tanggal) -->
        <div class="flex items-center justify-center gap-4 text-xs md:text-sm text-gray-300">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-himiespa-pink flex items-center justify-center text-white font-bold text-xs">
                    {{ substr($post->author->name ?? 'Admin', 0, 1) }}
                </div>
                <span>{{ $post->author->name ?? 'Admin HIMIESPA' }}</span>
            </div>
            <span>•</span>
            <span>{{ $post->created_at ? $post->created_at->format('d M Y') : 'Terbaru' }}</span>
        </div>

    </div>
</section>

<!-- 2. ISEN ARTIKEL / KONTEN UTAMA -->
<section class="py-12 bg-white px-4">
    <div class="max-w-4xl mx-auto">

        <!-- Thumbnail Utama -->
        @if(isset($post->thumbnail))
        <div class="rounded-3xl overflow-hidden mb-10 shadow-lg border border-gray-100 -mt-20 relative z-20">
            <img src="{{ Storage::url($post->thumbnail) }}"
                alt="{{ $post->title }}"
                class="w-full h-[350px] md:h-[500px] object-cover">
        </div>
        @endif

        <!-- Body Artikel (Formatted Output) -->
        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-6">
            {{-- Menggunakan unescaped tags jika konten berisi Rich Text / HTML dari Filament RichEditor --}}
            {!! $post->content !!}
        </div>

        <!-- Tombol Bagikan / Kembali -->
        <div class="mt-12 pt-6 border-t border-gray-100 flex items-center justify-between">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-himiespa-navy hover:text-himiespa-pink transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Daftar Informasi
            </a>
        </div>

    </div>
</section>

<!-- 3. REKOMENDASI ARTIKEL TERKAIT -->
@if(isset($relatedPosts) && $relatedPosts->count() > 0)
<section class="py-16 bg-gray-50 border-t border-gray-100 px-4">
    <div class="max-w-7xl mx-auto space-y-8">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-extrabold text-himiespa-navy">Informasi Terbaru Lainnya</h2>
            <a href="{{ route('posts.index') }}" class="text-xs font-bold text-himiespa-pink hover:underline">Lihat Semua →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $related)
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:border-pink-200 transition group">
                <div class="h-40 rounded-xl overflow-hidden mb-3 bg-gray-100">
                    <img src="{{ isset($related->thumbnail) ? Storage::url($related->thumbnail) : asset('images/default-post.jpg') }}"
                        alt="{{ $related->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <span class="text-[10px] font-bold text-himiespa-pink uppercase tracking-wider">
                    {{ $related->created_at ? $related->created_at->format('d M Y') : '' }}
                </span>
                <h3 class="font-bold text-himiespa-navy text-sm line-clamp-2 mt-1 group-hover:text-himiespa-pink transition">
                    <a href="{{ route('posts.show', $related->slug) }}">
                        {{ $related->title }}
                    </a>
                </h3>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection