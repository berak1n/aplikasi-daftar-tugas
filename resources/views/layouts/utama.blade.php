<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul_halaman', 'Daftar Tugas')</title>
    {{-- Memanggil Tailwind CSS langsung dari internet --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-10 px-4">
    <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
        {{-- Isi dari masing-masing halaman akan masuk di sini --}}
        @yield('konten')
    </div>
</body>
</html>