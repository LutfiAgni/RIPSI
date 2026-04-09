<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RIPSI Portal</title>

    @vite('resources/css/app.css')

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Inter:wght@300..700&display=swap" rel="stylesheet">
</head>

<body class="bg-black text-white font-sans">

<!-- Navbar -->
<header class="fixed top-0 w-full bg-black/80 backdrop-blur border-b border-gray-800 z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 h-16">
        <img src="{{ asset('storage/logo1.png') }}" class="w-40">

        <div class="hidden md:flex gap-8 text-gray-400">
            <a href="/" class="{{ request()->is('/') ? 'text-white font-semibold' : 'text-gray-300' }} hover:text-white">Dashboard</a>
    <a href="{{ route('materi') }}" class="hover:text-white">Materi</a>
    <a href="{{ route('tugas') }}" class="hover:text-white">Tugas</a>
</div>

        <a href="/admin" class="bg-orange-500 px-4 py-2 rounded-lg text-sm font-bold">
            Login
        </a>
    </div>
</header>

<!-- Hero -->
<section class="min-h-screen flex items-center px-6 pt-20">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 items-center">
        <div>
            <h1 class="text-6xl font-bold">
                RIPSI <span class="text-orange-500">Riset Operasi</span>
            </h1>

            <p class="text-gray-400 mt-6">
                Platform Pengumpulan Tugas pembelajaran Riset Operasi.
            </p>
        </div>

        <div>
            <img src="{{ asset('storage/grafis.png') }}" class=" flex w-100 rounded-xl">
        </div>
    </div>
</section>

<!-- Materi -->
<section id="materi" class="py-20 bg-gray-900 px-6">
    <div class="max-w-7xl mx-auto">

        <h2 class="text-4xl font-bold mb-10">Materi</h2>

        <div class="grid md:grid-cols-3 gap-6">

            @forelse ($materi as $item)
                <div class="bg-gray-800 p-6 rounded-xl">

                    <h3 class="text-xl font-bold mb-2">
                        {{ $item->topik }}
                    </h3>

                    <p class="text-gray-400 text-sm mb-4">
                        {{ $item->catatan ?? 'Tidak ada catatan' }}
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
              <div class="justify-end">
    <img src="{{ asset('storage/4.png') }}" class="w-60 rounded-xl">
</div>

        </div>
    </div>
</section>

<!-- Tugas -->
<section id="tugas" class="py-20 px-6">
    <div class="max-w-7xl mx-auto">

        <h2 class="text-4xl font-bold mb-10">Tugas</h2>

        <div class="space-y-10">

            @forelse ($tugas as $item)
                <div class="grid md:grid-cols-2 gap-6 bg-gray-900 p-6 rounded-xl">

                    <div>
                        <h3 class="text-2xl font-bold">
                            {{ $item->judul }}
                        </h3>

                        <p class="text-gray-400 mt-2">
                            {{ $item->catatan ?? 'Tidak ada deskripsi' }}
                        </p>

                        <p class="text-sm text-orange-400 mt-2">
                            Deadline: {{ $item->deadline }}
                        </p>

                        <span class="inline-block mt-2 px-3 py-1 bg-gray-700 rounded text-sm">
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
    </div>
</section>

</body>
</html>