<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Joke;
use Illuminate\Support\Facades\DB;

class JokeController extends Controller
{
    function store()
    {
        $joke = new Joke;
        $joke->setup = "Gourab";
        $joke->punchline = "hello";
        $joke->save();
    }

    function get()
    {
        foreach (Joke::all() as $joke) {

            $randomJoke = DB::table('jokes')
                ->inRandomOrder()
                ->first();
            return response()->json([
                'id' => $randomJoke->id,
                'punchline' => $randomJoke->punchline,
                'setup'=> $randomJoke->setup,
            ]);
        }
    }
}
