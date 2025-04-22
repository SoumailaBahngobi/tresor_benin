<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Categorie;

class CategorieController extends Controller
{
    public function index(){
        $categories = Categorie::all();
    return view('categorie.index',compact('categories'));
    }

    public function create() {
        return view('categorie.create');
    }
    public function store(Request $request){
        $request->validate([
            'nomCategorie' => 'string|max:255',
        ]);
        Categorie::create($request->all());
        return redirect()->route('categorie.index')->with('success', 'Autheur cree avec succes');
    }

    public function show(Categorie $categorie){
        return view('categorie.show',compact('categorie'));
    }
    public function edit(Categorie $categorie){
        return view('categorie.edit', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        $request->validate([
            'nomCategorie' =>'string|max:255',
        ]);
        $categorie->update($request->all());
        return redirect()->route('categorie.index')->with('success','Categorie  mise a jour avec succes');
    }

    public function destroy(Categorie $categorie)
    {
        $categorie->delete();
        return redirect()->route('categorie.index')->with('success','Categorie  supprime avec succes');
    }
}
