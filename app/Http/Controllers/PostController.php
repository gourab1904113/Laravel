<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
        function index()
        {
        
                   
                return response()->json([
                        'setup' => 'What kind of music do planets listen to?',
                        'punchline' => 'Nep-tunes.'
                ]);
        }
}
