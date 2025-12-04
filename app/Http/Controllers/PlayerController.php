<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Players;
use App\Models\Dojo;

class PlayerController extends Controller
{
    public function index()
    {
        $players = Players::with('dojo')->orderBy('created_at', 'desc')->paginate(10);

        return view('players.index', compact('players'));
    }

    public function show($id)
    {
        $player = Players::with('dojo')->findOrFail($id);

        return view('players.player_details', compact('player'));
    }

    public function create() {
        $dojos = Dojo::all();

        return view('players.add_player', compact('dojos'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'player_id'    => 'required|integer',
            'ign'          => 'required|string|max:20',
            'level'        => 'required|integer|min:1',
            'current_rank' => 'required|string|max:30',
            'highest_rank' => 'required|string|max:30',
            'dojo_id'      => 'required|integer|exists:dojos,id'
        ]);

        Players::create($validateData);

        return redirect()->route('players.index')->with('success', 'Player added successfully!');
    }

    public function destroy($id)
    {
        $player = Players::findOrFail($id);
        $player->delete();

        return redirect()->route('players.index')->with('success', 'Player deleted successfully!');
    }
}
