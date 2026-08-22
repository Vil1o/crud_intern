<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Game</title>
    <!-- Baris ajaib ini memanggil Tailwind CSS dari Breeze -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 antialiased p-8">
    
    <div class="max-w-7xl mx-auto bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Game</h2>
        
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('games.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 mb-6">
            Tambah Game Baru
        </a>

        <table class="w-full text-sm text-left text-gray-500 border">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 border-r">No</th>
                    <th class="px-6 py-3 border-r">Nama Game</th>
                    <th class="px-6 py-3 border-r">Deskripsi</th>
                    <th class="px-6 py-3 border-r">Harga</th>
                    <th class="px-6 py-3 border-r">Kategori</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($games as $index => $game)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 border-r">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 border-r font-medium text-gray-900">{{ $game->game_name }}</td>
                        <td class="px-6 py-4 border-r">{{ $game->game_description }}</td>
                        <td class="px-6 py-4 border-r">Rp {{ number_format($game->game_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 border-r">
                            <ul class="list-disc list-inside">
                                @forelse($game->categories as $category)
                                    <li>{{ $category->category_name }}</li>
                                @empty
                                    <li class="text-red-500">Tidak ada kategori</li>
                                @endforelse
                            </ul>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('games.edit', $game->id) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                            
                            <form action="{{ route('games.destroy', $game->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin ingin menghapus game ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center">Belum ada data game.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>