@extends('layouts.app')

@section('content')
<!-- 1. HERO SECTION INFORMASI -->
<section class="relative bg-gradient-to-b from-himiespa-navyDark via-himiespa-navy to-gray-900 text-white py-20 px-4 overflow-hidden">
    <!-- Glow Effect Background -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-himiespa-pink/20 blur-[130px] rounded-full pointer-events-none"></div>

    <div class="max-w-4xl mx-auto relative z-10 text-center">
        <span class="inline-block px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 text-himiespa-pink font-semibold text-xs tracking-wider uppercase mb-3">
            Kabar & Artikel
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">
            Informasi HIMIESPA
        </h1>
        <p class="text-gray-300 max-w-2xl mx-auto text-sm md:text-base leading-relaxed">
            Dapatkan berita terbaru, rilis pers, artikel ekonomi, dan seputar kegiatan kemahasiswaan HIMIESPA.
        </p>
    </div>
</section>

<!-- 2. LIST POSTS / BERITA -->
<section class="py-16 bg-gray-50 px-4">
    <div class="max-w-7xl mx-auto">

        @if(isset($posts) && $posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md hover:border-pink-200 transition duration-300 flex flex-col justify-between group">

                <div>
                    <!-- Thumbnail Post -->
                    <div class="relative h-48 sm:h-52 overflow-hidden bg-gray-100">
                        <img src="{{ isset($post->thumbnail) ? Storage::url($post->thumbnail) : asset('images/default-post.jpg') }}"
                            alt="{{ $post->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                        @if(isset($post->category))
                        <span class="absolute top-4 left-4 bg-himiespa-navy/80 backdrop-blur-md text-white text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $post->category->name ?? 'Kabar' }}
                        </span>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                            <svg class="w-4 h-4 text-himiespa-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>{{ $post->created_at ? $post->created_at->format('d M Y') : 'Terbaru' }}</span>
                        </div>

                        <h2 class="text-lg font-bold text-himiespa-navy group-hover:text-himiespa-pink transition line-clamp-2 mb-2">
                            <a href="{{ route('posts.show', $post->slug) }}">
                                {{ $post->title }}
                            </a>
                        </h2>

                        <p class="text-gray-500 text-xs md:text-sm line-clamp-3 leading-relaxed">
                            {{ $post->excerpt ?? Str::limit(strip_tags($post->content ?? ''), 120) }}
                        </p>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="px-6 pb-6 pt-2 border-t border-gray-50 flex items-center justify-between">
                    <span class="text-xs text-gray-400">
                        Oleh: <strong class="text-gray-600">{{ $post->author->name ?? 'Admin' }}</strong>
                    </span>

                    <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-himiespa-pink hover:underline">
                        Baca Selengkapnya
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

            </article>
            @endforeach
        </div>

        <!-- Pagination Jika Ada -->
        @if(method_exists($posts, 'links'))
        <div class="mt-12 flex justify-center">
            {{ $posts->links() }}
        </div>
        @endif

        @else
        <!-- Empty State -->
        <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm max-w-xl mx-auto">
            <div class="w-16 h-16 bg-pink-50 text-himiespa-pink rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">
                📰
            </div>
            <h3 class="text-lg font-bold text-himiespa-navy">Belum Ada Informasi</h3>
            <p class="text-gray-400 text-sm mt-1">Belum ada artikel atau berita yang diterbitkan saat ini.</p>
        </div>
        @endif

    </div>
</section>
@endsection