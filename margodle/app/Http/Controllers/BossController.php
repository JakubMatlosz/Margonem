<?php

namespace App\Http\Controllers;

use App\Models\Boss;

class BossController extends Controller
{
    public function index()
    {
        $bosses = Boss::orderBy('level')->get();

        return view('bosses.index', compact('bosses'));
    }
}
