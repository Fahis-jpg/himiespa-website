@extends('layouts.app')

@section('content')


<!-- HERO SECTION STORE -->
<section class="relative bg-gradient-to-b from-himiespa-navyDark via-himiespa-navy to-gray-900 text-white py-20 px-4 overflow-hidden">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-himiespa-pink/20 blur-[130px] rounded-full pointer-events-none"></div>

    <div class="max-w-4xl mx-auto relative z-10 text-center">
        <span class="inline-block px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 text-himiespa-pink font-semibold text-xs tracking-wider uppercase mb-3">
            Merchandise Resmi
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">
            HIMIESPA Official Store
        </h1>
        <p class="text-gray-300 max-w-2xl mx-auto text-sm md:text-base leading-relaxed">
            Dapatkan merchandise resmi, atribut mahasiswa, serta produk kreatif buatan warga Ilmu Ekonomi & Studi Pembangunan.
        </p>
    </div>
</section>

<!-- KATALOG PRODUK -->
<section class="py-16 bg-gray-50/60 px-4">
    <div class="max-w-7xl mx-auto">

        @if(isset($products) && $products->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 md:gap-6">
            @foreach($products as $product)
            <div class="bg-white rounded-2xl md:rounded-3xl p-3 md:p-4 border border-gray-100 shadow-sm hover:shadow-md hover:border-pink-200 transition duration-300 flex flex-col justify-between group">
                <div>
                    <!-- Gambar Produk -->
                    <div class="relative aspect-square rounded-xl md:rounded-2xl overflow-hidden bg-gray-100 mb-3">
                        <img src="{{ $product->image ? Storage::url($product->image) : asset('images/default-product.jpg') }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500 {{ !$product->is_available ? 'grayscale opacity-70' : '' }}">

                        @if(!$product->is_available)
                        <span class="absolute top-2 right-2 bg-gray-800/80 backdrop-blur-md text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                            Habis
                        </span>
                        @else
                        <span class="absolute top-2 right-2 bg-emerald-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider shadow-sm">
                            Ready
                        </span>
                        @endif
                    </div>

                    <!-- Detail Produk -->
                    <h3 class="font-bold text-himiespa-navy text-sm md:text-base line-clamp-2 group-hover:text-himiespa-pink transition mb-1">
                        {{ $product->name }}
                    </h3>

                    @if($product->description)
                    <div class="text-gray-400 text-xs line-clamp-2 mb-2">
                        {!! strip_tags($product->description) !!}
                    </div>
                    @endif
                </div>

                <div>
                    <!-- Harga -->
                    <div class="mb-3">
                        <span class="text-sm md:text-lg font-extrabold text-himiespa-navy">
                            Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Tombol Beli Dinamis / Out of Stock -->
                    @if($product->is_available)
                    @php
                    // 1. Cek apakah link diisi di Filament Admin
                    if (!empty($product->purchase_url)) {
                    $linkUrl = $product->purchase_url;
                    } else {
                    // 2. Fallback jika admin lupa isi link: arahkan langsung ke WA Admin Store
                    $waNumber = "6287851655613"; // Ganti dengan nomor WA default kamu
                    $waText = rawurlencode("Halo Admin HIMIESPA Store, saya berminat membeli produk: *" . $product->name . "*");
                    $linkUrl = "https://wa.me/" . $waNumber . "?text=" . $waText;
                    }

                    // 3. Deteksi label tombol secara otomatis berdasarkan domain link
                    $buttonLabel = 'Beli Sekarang';
                    if (str_contains($linkUrl, 'shopee')) {
                    $buttonLabel = 'Beli di Shopee';
                    } elseif (str_contains($linkUrl, 'tokopedia')) {
                    $buttonLabel = 'Beli di Tokopedia';
                    } elseif (str_contains($linkUrl, 'wa.me') || str_contains($linkUrl, 'whatsapp')) {
                    $buttonLabel = 'Pesan via WA';
                    }
                    @endphp

                    <a href="{{ $linkUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full py-2.5 px-3 bg-himiespa-navy hover:bg-himiespa-pink text-white font-bold rounded-xl text-xs flex items-center justify-center gap-2 transition duration-200 shadow-sm">
                        <span>{{ $buttonLabel }}</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>
                    @else
                    <button disabled class="w-full py-2.5 px-3 bg-gray-100 text-gray-400 font-bold rounded-xl text-xs cursor-not-allowed">
                        Stok Habis
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if(method_exists($products, 'links'))
        <div class="mt-12 flex justify-center">
            {{ $products->links() }}
        </div>
        @endif

        @else
        <!-- Empty State -->
        <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm max-w-md mx-auto">
            <div class="w-16 h-16 bg-pink-50 text-himiespa-pink rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-2xl">
                🛍️
            </div>
            <h3 class="text-lg font-bold text-himiespa-navy">Belum Ada Produk</h3>
            <p class="text-gray-400 text-sm mt-1">Produk official store sedang dalam tahap persiapan.</p>
        </div>
        @endif

    </div>
</section>
@endsection