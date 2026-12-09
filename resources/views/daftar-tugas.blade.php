@extends('layouts.utama')

@section('judul_halaman', 'Daftar Tugas Saya')

@section('konten')
    <div class="flex items-start justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Halo, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-slate-500 mt-1">
                Selesai: {{ $totalSelesai }} dari {{ $totalTugas }} tugas
            </p>
        </div>

        <form action="/keluar" method="POST">
            @csrf
            <button
                type="submit"
                class="rounded-lg bg-slate-100 hover:bg-rose-100 hover:text-rose-700 text-slate-600 font-medium px-3.5 py-2 text-xs transition cursor-pointer"
            >
                Keluar
            </button>
        </form>
    </div>

    @if (session('sukses'))
        <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Form tambah tugas dengan prioritas dan tenggat waktu --}}
    <form action="/daftar-tugas" method="POST" class="space-y-3 mb-6">
        @csrf
        <input
            type="text"
            name="judul"
            value="{{ old('judul') }}"
            placeholder="Mau mengerjakan apa hari ini?"
            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
        >

        <div class="flex flex-wrap sm:flex-nowrap gap-2">
            <select
                name="prioritas"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
                <option value="rendah" {{ old('prioritas') === 'rendah' ? 'selected' : '' }}>Prioritas: Rendah</option>
                <option value="sedang" {{ old('prioritas', 'sedang') === 'sedang' ? 'selected' : '' }}>Prioritas: Sedang</option>
                <option value="tinggi" {{ old('prioritas') === 'tinggi' ? 'selected' : '' }}>Prioritas: Tinggi</option>
            </select>

            <input
                type="date"
                name="tenggat"
                value="{{ old('tenggat') }}"
                class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >

            <button
                type="submit"
                class="w-full sm:w-auto rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2 text-sm transition cursor-pointer"
            >
                Simpan
            </button>
        </div>
    </form>

    {{-- Pencarian & Filter Status --}}
    <div class="border-t border-b border-slate-100 py-4 mb-4 space-y-3">
        <form action="/daftar-tugas" method="GET" class="flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input
                type="text"
                name="cari"
                value="{{ $kataKunci }}"
                placeholder="Cari tugas..."
                class="flex-1 rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white"
            >
            <button
                type="submit"
                class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white font-medium px-4 py-2 text-sm transition cursor-pointer"
            >
                Cari
            </button>
            @if ($kataKunci || $status !== 'semua')
                <a
                    href="/daftar-tugas"
                    class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-medium px-3.5 py-2 text-sm transition"
                >
                    Reset
                </a>
            @endif
        </form>

        <div class="flex gap-2 text-xs font-medium">
            <a
                href="/daftar-tugas?status=semua&cari={{ $kataKunci }}"
                class="px-3 py-1.5 rounded-full transition {{ $status === 'semua' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
                Semua
            </a>
            <a
                href="/daftar-tugas?status=belum&cari={{ $kataKunci }}"
                class="px-3 py-1.5 rounded-full transition {{ $status === 'belum' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
                Belum Selesai
            </a>
            <a
                href="/daftar-tugas?status=selesai&cari={{ $kataKunci }}"
                class="px-3 py-1.5 rounded-full transition {{ $status === 'selesai' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
                Selesai
            </a>
        </div>
    </div>

    {{-- Daftar tugas --}}
    <ul class="divide-y divide-slate-100">
        @forelse ($daftarTugas as $item)
            @php
                $warnaPrioritas = match ($item->prioritas) {
                    'tinggi' => 'bg-rose-100 text-rose-700',
                    'rendah' => 'bg-sky-100 text-sky-700',
                    default  => 'bg-amber-100 text-amber-800',
                };
                $terlambat = $item->tenggat && !$item->selesai && $item->tenggat->isBefore(today());
            @endphp

            <li class="py-3.5 flex items-center justify-between gap-4">
                <div class="space-y-1">
                    <p class="text-sm sm:text-base font-medium {{ $item->selesai ? 'line-through text-slate-400' : 'text-slate-800' }}">
                        {{ $item->judul }}
                    </p>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="px-2 py-0.5 rounded font-medium capitalize {{ $warnaPrioritas }}">
                            {{ $item->prioritas }}
                        </span>

                        @if ($item->tenggat)
                            <span class="{{ $terlambat ? 'text-rose-600 font-semibold' : 'text-slate-500' }}">
                                Tenggat: {{ $item->tenggat->format('d M Y') }}
                                {{ $terlambat ? '(Terlewat!)' : '' }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <form action="/daftar-tugas/{{ $item->id }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition cursor-pointer {{ $item->selesai ? 'bg-slate-100 hover:bg-slate-200 text-slate-600' : 'bg-emerald-100 hover:bg-emerald-200 text-emerald-700' }}"
                        >
                            {{ $item->selesai ? 'Batal' : 'Selesai' }}
                        </button>
                    </form>

                    <a
                        href="/daftar-tugas/{{ $item->id }}/edit"
                        class="px-3 py-1.5 rounded-md text-xs font-medium bg-amber-100 hover:bg-amber-200 text-amber-800 transition"
                    >
                        Edit
                    </a>

                    <form
                        action="/daftar-tugas/{{ $item->id }}"
                        method="POST"
                        onsubmit="return confirm('Yakin mau menghapus tugas ini?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="px-3 py-1.5 rounded-md text-xs font-medium bg-rose-100 hover:bg-rose-200 text-rose-700 transition cursor-pointer"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </li>
        @empty
            <li class="py-10 text-center text-sm text-slate-400">
                @if ($kataKunci || $status !== 'semua')
                    Tidak ada tugas yang cocok dengan filter atau pencarianmu.
                @else
                    Belum ada tugas nih. Yuk tambah tugas pertamamu di atas!
                @endif
            </li>
        @endforelse
    </ul>
@endsection