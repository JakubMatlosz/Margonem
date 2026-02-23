<?php

namespace App\Http\Controllers;

use App\Models\Boss;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class GameController extends Controller
{
    public function index()
    {
        // Wybieramy bossa dnia – zapisany w sesji
        if (!Session::has('target_boss')) {
            $boss = Boss::inRandomOrder()->first();
            Session::put('target_boss', $boss);
        }

        $attempts = Session::get('attempts', []);
        return view('game', [
            'attempts' => $attempts,
            'max_attempts' => 6
        ]);
    }

    public function guess(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        $target = Session::get('target_boss');
        $guess = Boss::where('name', $request->name)->first();

        if (!$guess) {
            return back()->withErrors(['name' => 'Nie ma takiego bossa!']);
        }

        // --- LOGIKA STRZAŁEK DLA POZIOMU ---
        $levelHint = null;
        if ($guess->level < $target->level) {
            $levelHint = 'up';   // Twoja liczba jest mniejsza niż u bossa dnia
        } elseif ($guess->level > $target->level) {
            $levelHint = 'down'; // Twoja liczba jest większa niż u bossa dnia
        } else {
            $levelHint = 'correct';
        }

        // Porównanie i kolory
        $result = [
            'name' => $guess->name == $target->name ? 'green' : 'red',
            'rank' => $guess->rank == $target->rank ? 'green' : 'red',
            'level' => $this->compareLevel($guess->level, $target->level),
            'region' => $guess->region == $target->region ? 'green' : 'red',
            'profession' => $guess->profession == $target->profession ? 'green' : 'red',
            'element' => $guess->element == $target->element ? 'green' : 'red',
        ];

        // Zapisujemy próbę do sesji wraz z podpowiedzią (level_hint)
        $attempts = Session::get('attempts', []);
        $attempts[] = [
            'guess' => $guess,
            'result' => $result,
            'level_hint' => $levelHint // To pozwala widokowi wyświetlić strzałkę
        ];
        Session::put('attempts', $attempts);

        $won = $guess->name == $target->name;
        $lost = count($attempts) >= 6 && !$won;

        return view('game', [
            'attempts' => $attempts,
            'won' => $won,
            'lost' => $lost,
            'max_attempts' => 6
        ]);
    }

    private function compareLevel($guessLevel, $targetLevel)
    {
        if ($guessLevel == $targetLevel) return 'green';
        elseif (abs($guessLevel - $targetLevel) <= 10) return 'yellow';
        else return 'red';
    }

    public function restart()
    {
        // czyścimy sesję
        Session::forget('target_boss');
        Session::forget('attempts');

        // przekierowanie na stronę gry
        return redirect('/game');
    }

    public function searchBosses(Request $request)
    {
        $query = $request->get('q', '');
        $results = [];

        if($query) {
            $results = \App\Models\Boss::where('name', 'like', $query.'%')
                ->limit(5)
                ->get(['name']);
        }

        return response()->json($results);
    }
}
