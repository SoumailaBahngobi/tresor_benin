<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Artiste;

class ArtisteController extends Controller
{
    public function index(){
        $artistes = Artiste::all();
    return view('artiste.index',compact('artistes'));
    }

    public function create() {
        return view('artiste.create');
    }
    public function store(Request $request){
        $request->validate([
            'nom' => 'string|max:255',
            'prenom' => 'string|max:255',
            'telephone' => 'string|max:255',
        ]);
        Artiste::create($request->all());
        return redirect()->route('artiste.index')->with('success', 'Artiste cree avec succes');
    }

    public function show(Artiste $artiste){
        return view('artiste.show',compact('artiste'));
    }
    public function edit(Artiste $artiste){
        return view('artiste.edit', compact('artiste'));
    }

    public function update(Request $request, Artiste $artiste)
    {
        $request->validate([
            'nom' =>'string|max:255',
            'prenom' =>'string|max:255',
            'telephone' =>'string|max:255',
        ]);
        $artiste->update($request->all());
        return redirect()->route('artiste.index')->with('success','Artiste mise a jour avec succes');
    }

    public function destroy(Artiste $artiste)
    {
        $artiste->delete();
        return redirect()->route('artiste.index')->with('success','Artiste  supprime avec succes');
    }
}
