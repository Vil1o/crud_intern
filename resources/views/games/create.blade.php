<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Game Baru</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 antialiased p-8">

    <div class="max-w-3xl mx-auto bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Game Baru</h2>

        {{-- Pesan Error Validasi --}}
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <strong class="font-bold text-red-700">Terjadi kesalahan input:</strong>
                <ul class="list-disc list-inside text-sm text-red-600 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('games.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="game_name" class="block font-medium text-sm text-gray-700 mb-1">Nama Game</label>
                <input type="text" name="game_name" id="game_name" value="{{ old('game_name') }}" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            
            <div class="mb-4">
                <label for="game_description" class="block font-medium text-sm text-gray-700 mb-1">Deskripsi Game</label>
                <textarea name="game_description" id="game_description" rows="4" 
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('game_description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="game_price" class="block font-medium text-sm text-gray-700 mb-1">Harga Game (Rp)</label>
                <input type="number" name="game_price" id="game_price" value="{{ old('game_price') }}" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div class="mb-6">
                <label class="block font-medium text-sm text-gray-700 mb-2">Pilih Kategori (Minimal centang 1)</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    @foreach($categories as $category)
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" id="cat_{{ $category->id }}"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                {{ is_array(old('categories')) && in_array($category->id, old('categories')) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-gray-600">{{ $category->category_name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Simpan Game
                </button>
                <a href="{{ route('games.index') }}" class="ml-4 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    Batal
                </a>
            </div>
        </form>
    </div>

</body>
</html>