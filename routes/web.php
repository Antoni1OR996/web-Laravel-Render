<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

Route::get('/', function () {
    $alumnos = DB::table('alumnos_pec4')->orderBy('id', 'asc')->get();
    return view('welcome', compact('alumnos'));
});

Route::post('/alumnos', function (Request $request) {
    $request->validate([
        'nombre' => 'required|string|max:100',
        'modulo' => 'required|string|max:100',
    ]);

    DB::table('alumnos_pec4')->insert([
        'nombre' => $request->input('nombre'),
        'modulo' => $request->input('modulo'),
        'fecha_creacion' => now(),
    ]);

    return redirect('/');
});
