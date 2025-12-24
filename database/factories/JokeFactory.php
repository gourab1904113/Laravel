<?php
use Illuminate\Support\Str;
use Faker\Generator as Faker;

$factory->define(App\Joke::class, function (Faker $faker) {
    return [
        'punchline' => Str::random(10),
        'setup' => Str::random(10),
    ];
});
