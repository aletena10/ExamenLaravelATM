<?php

namespace App\Http\Controllers;

use App\Models\CategoriaATM;  // ← ¡ESTO FALTABA!
use Illuminate\Http\Request;

class CategoriaControllerATM extends Controller
{
    public function index()
    {
        $categorias = CategoriaATM::all();
        return view('categorias.index_ATM', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name'
        ]);

        CategoriaATM::create($request->all());
        return redirect()->route('categorias.index');
    }
}