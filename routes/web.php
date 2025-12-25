<?php

use Illuminate\Support\Facades\Route;

Route::get('accueil', function () {
    return "Bienvenue sur le site !";
});

Route::get('inscription', function () {
    return view('apprenants.inscription');
});

Route::get('{n}', function($n) {
    return 'Je suis la page ' . $n . ' !';
});


Route::get('/', function()
{
    return 'accueil';
});
Route::get('login', function()
{
    return 'login';
});
Route::get('page/1', function()
{
    return 'page1';
});

Route::get('test/{nom}', function($nom)

{
    $users = [
     ['id' => 1, 'name' => 'Ahmed'],
     ['id' => 2, 'name' => 'Sara'],
     ['id' => 3, 'name' => 'Youssef'],
    ];
    return view('apprenants.user', ['nom' => $nom, 'users' => $users]);
});