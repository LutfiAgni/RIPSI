<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Materi - RIPSI</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-black text-white">

<!-- Navbar -->
<!-- Navbar -->
<header class="fixed top-0 w-full bg-black/80 backdrop-blur border-b border-gray-800 z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 h-16">
        <img src="{{ asset('storage/logo1.png') }}" class="w-40">

        <div class="hidden md:flex gap-8 text-gray-400">
            <a href="/" class="hover:text-white">Dashboard</a>
    <a href="{{ route('materi') }}" 
   class="{{ request()->routeIs('materi') ? 'text-white font-semibold' : 'text-gray-300' }} hover:text-white">
   Materi
</a>
    <a href="{{ route('tugas') }}" class="hover:text-white">Tugas</a>
</div>

        <a href="/admin" class="bg-orange-500 px-4 py-2 rounded-lg text-sm font-bold">
            Login
        </a>
    </div>
</header>

<section class="py-20 px-6 max-w-7xl mx-auto">

    <h2 class="text-4xl font-bold mb-10">Materi</h2>

    <div class="grid md:grid-cols-3 gap-6">

        @forelse ($materi as $item)
            <div class="bg-gray-900 p-6 rounded-xl">

                <h3 class="text-xl font-bold mb-2">
                    {{ $item->topik }}
                </h3>

                <p class="text-gray-400 text-sm mb-4">
                    {{ $item->catatan }}
                </p>

                @if ($item->file_materi)
                    <a href="{{ asset('storage/' . $item->file_materi) }}"
                       target="_blank"
                       class="bg-orange-500 px-4 py-2 rounded-lg text-sm">
                       Download Materi
                    </a>
                @endif

            </div>
        @empty
            <p class="text-gray-400">Belum ada materi</p>
        @endforelse

    </div>

</section>

</body>
</html>