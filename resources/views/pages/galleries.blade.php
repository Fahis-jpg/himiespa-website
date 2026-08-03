@extends('layouts.app')

@section('content')
<section class="py-16 bg-gray-50/60 px-4 min-h-screen">
    <div class="max-w-7xl mx-auto space-y-16">

        <div class="text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold text-himiespa-navy mb-4">Galeri HIMIESPA</h1>
            <p class="text-gray-500 max-w-2xl mx-auto text-sm md:text-base">
                Dokumentasi setiap momen penting dan keseruan dari berbagai kegiatan serta acara Himpunan.
            </p>
        </div>

        @forelse($galleries as $galeri)
        <div class="bg-white rounded-3xl p-6 md:p-10 border border-gray-100 shadow-sm space-y-6">

            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-xl md:text-2xl font-extrabold text-himiespa-navy">
                    {{ $galeri->title }}
                </h2>
                @if($galeri->description)
                <p class="text-gray-500 text-sm mt-1">
                    {{ $galeri->description }}
                </p>
                @endif
            </div>

            @if($galeri->images->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($galeri->images as $img)
                <div class="group relative rounded-2xl overflow-hidden bg-gray-100 border border-gray-100 shadow-sm flex flex-col">

                    <div class="aspect-square w-full overflow-hidden bg-gray-200">
                        <img src="{{ Storage::url($img->image_path) }}"
                            alt="{{ $img->caption ?? $galeri->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>

                    @if(!empty($img->caption))
                    <div class="p-3 bg-white border-t border-gray-100">
                        <p class="text-xs text-gray-600 line-clamp-2">
                            {{ $img->caption }}
                        </p>
                    </div>
                    @endif

                </div>
                @endforeach
            </div>
            @else
            <p class="text-xs text-gray-400 italic">Belum ada foto dalam galeri ini.</p>
            @endif

        </div>
        @empty
        <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm max-w-xl mx-auto">
            <div class="w-16 h-16 bg-blue-50 text-himiespa-navy rounded-full flex items-center justify-center mx-auto mb-4 font-bold">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-himiespa-navy">Belum Ada Galeri Kegiatan</h3>
        </div>
        @endforelse

        <div class="mt-8">
            {{ $galleries->links() }}
        </div>

    </div>
</section>
@endsection