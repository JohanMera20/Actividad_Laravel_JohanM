<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Player;
use App\Models\Game;
use App\Models\President;

class ConsultasController extends Controller
{
    public function consulta1(){
        $consulta1 = Team::with('president')->get();

        return response()->json([
            'consulta1' => $consulta1
        ]);
    }

    public function consulta2(){
        $consulta2 = Player::with('goals')->get();

        return response()->json([
            'consulta2' => $consulta2
        ]);
    }

    public function consulta3(){
        $consulta3 = Game::with('goals.player')->get();

        return response()->json([
            'consulta3' => $consulta3
        ]);
    }

    public function consulta4(){
        $consulta4 = Game::with(['teams', 'goals.player'])->get();

        return response()->json([
            'consulta4' => $consulta4
        ]);
    }

    public function consulta5(){
        $consulta5 = President::with('teams.players.goals.game')->get();

        return response()->json([
            'consulta5' => $consulta5
        ]);
    }
}
