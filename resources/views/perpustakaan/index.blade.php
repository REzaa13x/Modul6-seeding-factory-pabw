<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="container mx-auto py-10 px-5">
        <h1 class="text-3xl font-bold text-center mb-10 text-blue-600">
             Daftar Perpustakaan dan Buku
        </h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($perpustakaans as $perpustakaan)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 p-6 border border-gray-200">
                    <h2 class="text-xl font-semibold text-blue-700 mb-2">
                        {{ $perpustakaan->nama }}
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">
                         Alamat: {{ $perpustakaan->alamat }}
                    </p>

                    <h3 class="text-lg font-medium text-gray-700 mb-2 border-b border-gray-300 pb-1">
                        Daftar Buku:
                    </h3>
                    <ul class="list-disc pl-5 space-y-1 text-sm text-gray-700">
                        @foreach($perpustakaan->bukus as $buku)
                            <li>
                                <span class="font-medium">{{ $buku->judul }}</span>
                                <span class="text-gray-500">
                                    — {{ $buku->penulis }} ({{ $buku->tahun_terbit }})
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <footer class="text-center mt-12 text-gray-500 text-sm">
            &copy; {{ date('Y') }} Sistem Data Perpustakaan Laravel — Dibuat dengan  oleh Azhar
        </footer>
    </div>
</body>
</html>
