<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Tugas - RIPSI</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-black text-white">

<header class="fixed top-0 w-full bg-black/80 backdrop-blur border-b border-gray-800 z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 h-16">
       <img src="{{ asset('storage/logo1.png') }}" class="w-40">

        <div class="hidden md:flex gap-8 text-gray-400">
           <a href="/" class="hover:text-white">Dashboard</a> 
    <a href="{{ route('materi') }}" class="hover:text-white">Materi</a>
    <a href="{{ route('materi') }}" 
   class="{{ request()->routeIs('materi') ? 'text-white font-semibold' : 'text-gray-300' }} hover:text-white">
   Materi
</a>
</div>

        <a href="/admin" class="bg-orange-500 px-4 py-2 rounded-lg text-sm font-bold">
            Login
        </a>
    </div>
</header>

<section class="py-20 px-6 max-w-7xl mx-auto">

    <h2 class="text-4xl font-bold mb-10">Tugas</h2>

    <div class="space-y-8">

        @forelse ($tugas as $item)
            <div class="bg-gray-900 p-6 rounded-xl grid md:grid-cols-2 gap-6">

                <div>
                    <h3 class="text-2xl font-bold">
                        {{ $item->judul }}
                    </h3>

                    <p class="text-gray-400 mt-2">
                        {{ $item->catatan }}
                    </p>

                    <p class="text-orange-400 mt-2 text-sm">
                        Deadline: {{ $item->deadline }}
                    </p>

                    <span class="bg-gray-700 px-3 py-1 rounded text-sm inline-block mt-2">
                        {{ $item->status }}
                    </span>
                </div>

                <div class="space-y-3">

                    @if ($item->file_tugas)
                        <a href="{{ asset('storage/' . $item->file_tugas) }}"
                           target="_blank"
                           class="block bg-blue-500 px-4 py-2 rounded text-center">
                           Download Soal
                        </a>
                    @endif

                    @if ($item->file_jawaban)
                        <a href="{{ asset('storage/' . $item->file_jawaban) }}"
                           target="_blank"
                           class="block bg-green-500 px-4 py-2 rounded text-center">
                           Lihat Jawaban
                        </a>
                    @endif

                </div>

            </div>
        @empty
            <p class="text-gray-400">Belum ada tugas</p>
        @endforelse

    </div>

</section>

</body>
</html>