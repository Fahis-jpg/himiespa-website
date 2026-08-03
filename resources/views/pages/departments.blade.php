@extends('layouts.app')

@section('content')

<section class="relative bg-himiespa-navyDark text-white py-24 md:py-32 px-4 overflow-hidden">

    @if(isset($activeCabinet->photo))
    <div class="absolute inset-0 z-0">
        <img src="{{ Storage::url($activeCabinet->photo) }}"
            alt="Foto Kabinet {{ $activeCabinet->cabinet_name }}"
            class="w-full h-full object-cover object-center opacity-100 filter blur-20 scale-85">

        <div class="absolute inset-0 bg-gradient-to-b from-himiespa-navyDark/50 via-himiespa-navyDark/85 to-himiespa-navyDark"></div>
    </div>
    @else

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-himiespa-pink/20 blur-[140px] rounded-full pointer-events-none"></div>
    @endif

    <div class="max-w-4xl mx-auto relative z-10 text-center flex flex-col items-center">

        <div class="w-28 h-28 md:w-36 md:h-36 mb-6 rounded-3xl bg-white/10 backdrop-blur-md p-4 border border-white/20 shadow-2xl flex items-center justify-center transform hover:scale-105 transition duration-300">
            <img src="{{ isset($activeCabinet->logo) ? Storage::url($activeCabinet->logo) : asset('images/logo-kabinet-default.png') }}"
                alt="Logo {{ $activeCabinet->cabinet_name ?? 'Kabinet' }}"
                class="w-full h-full object-contain filter drop-shadow-lg">
        </div>

        <span class="inline-block px-4 py-1.5 bg-himiespa-pink/20 backdrop-blur-md rounded-full border border-himiespa-pink/40 text-himiespa-pink font-semibold text-xs tracking-wider uppercase mb-3">
            Struktur Kepengurusan
        </span>

        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2 drop-shadow-md">
            {{ $activeCabinet->cabinet_name ?? 'Kabinet HIMIESPA' }}
        </h1>

        @if(isset($activeCabinet->year))
        <p class="text-himiespa-pink font-semibold text-sm md:text-base mb-4">
            Periode {{ $activeCabinet->year }}
        </p>
        @endif

        <p class="text-gray-300 max-w-2xl text-sm md:text-base leading-relaxed drop-shadow-sm">
            {{ $activeCabinet->description ?? 'Penggerak pergerakan dan eksekutor program kerja Himpunan Mahasiswa Ilmu Ekonomi dan Studi Pembangunan.' }}
        </p>

    </div>
</section>

<section class="py-16 bg-gray-50/60 px-4">
    <div class="max-w-7xl mx-auto space-y-16">

        @forelse($departments as $dept)
        <div class="bg-white rounded-3xl p-6 md:p-10 border border-gray-100 shadow-sm relative overflow-hidden">

            <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 mb-8 border-b border-gray-100 gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-3 h-8 bg-himiespa-pink rounded-full"></span>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-himiespa-navy">
                            {{ $dept->name }}
                        </h2>
                    </div>
                    @if($dept->description)
                    <p class="text-gray-500 text-sm mt-2 pl-6">
                        {{ $dept->description }}
                    </p>
                    @endif
                </div>
            </div>

            @if($dept->executives && $dept->executives->count() > 0)
            <div class="mb-10">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @foreach($dept->executives as $exec)
                    <div class="bg-gray-50/80 rounded-2xl p-4 border border-gray-100 text-center group hover:border-pink-200 hover:shadow-md transition duration-200">
                        <div class="w-20 h-20 md:w-24 md:h-24 mx-auto mb-3 rounded-full overflow-hidden border-2 border-pink-100 group-hover:border-himiespa-pink transition">
                            <img src="{{ $exec->photo ? Storage::url($exec->photo) : 'https://ui-avatars.com/api/?name='.urlencode($exec->name).'&background=E11D48&color=fff' }}"
                                alt="{{ $exec->name }}"
                                class="w-full h-full object-cover">
                        </div>
                        <h4 class="font-bold text-himiespa-navy text-sm line-clamp-1" title="{{ $exec->name }}">
                            {{ $exec->name }}
                        </h4>
                        <p class="text-xs text-himiespa-pink font-semibold mt-0.5">
                            {{ $exec->position ?? 'Pengurus' }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($dept->children && $dept->children->count() > 0)
            <div class="space-y-8 mb-8">
                @foreach($dept->children as $child)
                <div class="bg-gray-50/40 p-5 md:p-6 rounded-2xl border border-gray-100">

                    <h3 class="text-base md:text-lg font-bold text-himiespa-navy mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-himiespa-pink"></span>
                        {{ $child->name }}
                    </h3>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-5">
                        @forelse($child->executives as $childExec)
                        <div class="bg-white rounded-xl p-3 md:p-4 border border-gray-100 text-center group hover:border-pink-200 hover:shadow-sm transition">
                            <div class="w-16 h-16 md:w-20 md:h-20 mx-auto mb-2.5 rounded-full overflow-hidden border border-pink-100 group-hover:border-himiespa-pink transition">
                                <img src="{{ $childExec->photo ? Storage::url($childExec->photo) : 'https://ui-avatars.com/api/?name='.urlencode($childExec->name).'&background=0F172A&color=fff' }}"
                                    alt="{{ $childExec->name }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <h5 class="font-bold text-himiespa-navy text-xs md:text-sm line-clamp-1" title="{{ $childExec->name }}">
                                {{ $childExec->name }}
                            </h5>
                            <p class="text-[11px] text-gray-500 font-medium mt-0.5">
                                {{ $childExec->position ?? 'Anggota' }}
                            </p>
                        </div>
                        @empty
                        <p class="col-span-full text-xs text-gray-400 italic py-2">
                            Belum ada staf/anggota terdaftar di sub-divisi ini.
                        </p>
                        @endforelse
                    </div>

                    @if(isset($child->programs) && $child->programs->count() > 0)
                    <div class="pt-4 border-t border-gray-200/60">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2.5">Program Kerja Utama</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($child->programs->take(4) as $proker)
                            <a href="{{ route('work-programs.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-semibold bg-pink-50 text-himiespa-pink border border-pink-100 shadow-sm hover:bg-himiespa-pink hover:text-white transition-colors">
                                {{ $proker->title }}
                            </a>
                            @endforeach

                            @if($child->programs->count() > 4)
                            <a href="{{ route('work-programs.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-500 border border-gray-200 hover:bg-gray-200 transition-colors">
                                +{{ $child->programs->count() - 4 }} lainnya
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>
                @endforeach
            </div>
            @endif

            @if(isset($dept->programs) && $dept->programs->count() > 0)
            <div class="pt-6 border-t border-gray-100 mt-8">

                <div class="space-y-4 mb-6">

                    @php
                    $programKerja = $dept->programs->where('status', 'program_kerja');
                    @endphp

                    @if($programKerja->count() > 0)
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2.5">Program Kerja Utama</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($programKerja->take(4) as $proker)
                            <a class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] md:text-xs font-semibold bg-pink-50 text-himiespa-pink border border-pink-100 shadow-sm hover:bg-himiespa-pink hover:text-white transition-colors">
                                {{ $proker->title }}
                            </a>
                            @endforeach

                            @if($programKerja->count() > 4)
                            <a class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] md:text-xs font-medium bg-gray-50 text-gray-500 border border-gray-200 hover:bg-gray-100 transition-colors">
                                +{{ $programKerja->count() - 4 }} lainnya
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif

                    @php
                    $agenda = $dept->programs->where('status', 'agenda');
                    @endphp

                    @if($agenda->count() > 0)
                    <div class="pt-3">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2.5">Agenda Bidang</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($agenda->take(4) as $item)
                            <a class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] md:text-xs font-semibold bg-blue-50 text-himiespa-navy border border-blue-100 shadow-sm hover:bg-himiespa-navy hover:text-white transition-colors">
                                {{ $item->title }}
                            </a>
                            @endforeach

                            @if($agenda->count() > 4)
                            <a class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] md:text-xs font-medium bg-gray-50 text-gray-500 border border-gray-200 hover:bg-gray-100 transition-colors">
                                +{{ $agenda->count() - 4 }} lainnya
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>

            </div>
            @endif

        </div>

        @empty
        <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm max-w-2xl mx-auto">
            <div class="w-16 h-16 bg-pink-50 text-himiespa-pink rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">
                !
            </div>
            <h3 class="text-lg font-bold text-himiespa-navy">Data Kepengurusan Belum Tersedia</h3>
            <p class="text-gray-400 text-sm mt-1">Silakan tambahkan data Kabinet dan Departemen aktif melalui Filament Admin Panel.</p>
        </div>
        @endforelse

    </div>
</section>
@endsection