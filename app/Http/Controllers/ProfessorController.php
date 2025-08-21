<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\Request;

class ProfessorController extends Controller
{
    public function index(){
        return view('professors.index');
    }

    public function create(){
        return view('professors.create');
    }

    public function store(Request $requiret){
        Professor::create($request->all());
        return redirect()->route('professors.index');
    }

    public function edit($professor){
        return view('professors.edit', compact ('professors'));
    }

    public function update(Request $request, $professor){
        $professor = Professor::findOrFail($professor);
        $professor->update($request->all());
        return redirect()->route('professors.index');
    }

    public function destroy($professor){
        $professor->delete();
        return redirect()->route('professors.index');
    }
}

