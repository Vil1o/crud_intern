<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        // Load games beserta kategorinya untuk menghindari N+1 query problem
        $games = Game::with('categories')->get();
        return view('games.index', compact('games'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('games.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi menggunakan atribut yang baru disepakati
        $request->validate([
            'nama_game'      => 'required|string|max:255',
            'game_description' => 'nullable|string',
            'game_price'     => 'required|integer',
            'categories'     => 'required|array'
        ]);

        $game = Game::create($request->only('nama_game', 'game_description', 'game_price'));
        
        // Simpan relasi ke tabel pivot (game_category)
        $game->categories()->sync($request->categories);

        return redirect()->route('games.index')->with('success', 'Game berhasil ditambahkan!');
    }

    public function edit(Game $game)
    {
        $categories = Category::all();
        return view('games.edit', compact('game', 'categories'));
    }

    public function update(Request $request, Game $game)
    {
        // Validasi menggunakan atribut yang baru disepakati
        $request->validate([
            'nama_game'      => 'required|string|max:255',
            'game_description' => 'nullable|string',
            'game_price'     => 'required|integer',
            'categories'     => 'required|array'
        ]);

        $game->update($request->only('nama_game', 'game_description', 'game_price'));
        
        // Update relasi di tabel pivot (game_category)
        $game->categories()->sync($request->categories);

        return redirect()->route('games.index')->with('success', 'Game berhasil diupdate!');
    }

    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('games.index')->with('success', 'Game berhasil dihapus!');
    }
}