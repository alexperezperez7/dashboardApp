<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index()
    {
        $tableData = [
            [
                'usuario' => 'Juan Perez',
                'email' => 'juan@example.com',
                'rol' => 'Admin',
                'estado' => 'Activo',
                'ultima_sesion' => '2025-10-22 10:00'
            ],
            [
                'usuario' => 'Maria Gomez',
                'email' => 'maria@example.com',
                'rol' => 'Usuario',
                'estado' => 'Inactivo',
                'ultima_sesion' => '2025-10-21 18:30'
            ]
        ];

        return view('dashboard', compact('tableData'));
    }
}