@extends('layouts.utama')

@section('judul_halaman', 'Edit Tugas')

@section('konten')
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Tugas</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/daftar-tugas/{{ $tugas->id }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="judul" class="block text-sm font-medium text-slate-700 mb-1.5">
                Nama Tugas
            </label>
            <input
                id="judul"
                type="text"
                name="judul"
                value="{{ old('judul', $tugas->judul) }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="prioritas" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Prioritas
                </label>
                <select
                    id="prioritas"
                    name="prioritas"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="rendah" {{ old('prioritas', $tugas->prioritas) === 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="sedang" {{ old('prioritas', $tugas->prioritas) === 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="tinggi" {{ old('prioritas', $tugas->prioritas) === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>

            <div>
                <label for="tenggat" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Tenggat Waktu (Opsional)
                </label>
                <input
                    id="tenggat"
                    type="date"
                    name="tenggat"
                    value="{{ old('tenggat', $tugas->tenggat?->format('Y-m-d')) }}"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button
                type="submit"
                class="rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2.5 text-sm transition cursor-pointer"
            >
                Simpan Perubahan
            </button>
            <a
                href="/daftar-tugas"
                class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-4 py-2.5 text-sm transition"
            >
                Batal
            </a>
        </div>
    </form>
@endsection