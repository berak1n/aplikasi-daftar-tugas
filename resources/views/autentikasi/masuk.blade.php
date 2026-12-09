@extends('layouts.utama')

@section('judul_halaman', 'Masuk')

@section('konten')
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Masuk ke Akun</h1>
    <p class="text-sm text-slate-500 mb-6">Lanjutkan mencatat dan menyelesaikan tugasmu.</p>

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

    <form action="/masuk" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com"
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
            <input type="password" name="password" placeholder="Masukkan kata sandi"
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 text-sm transition cursor-pointer">
            Masuk
        </button>
    </form>

    <p class="text-center text-sm text-slate-500 mt-6">
        Belum punya akun? <a href="/daftar" class="text-indigo-600 font-medium hover:underline">Daftar sekarang</a>
    </p>
@endsection