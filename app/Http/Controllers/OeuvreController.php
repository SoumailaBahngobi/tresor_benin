<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use App\Models\Artiste;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OeuvreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $oeuvres = Oeuvre::all();
        $oeuvres = Oeuvre::with('artiste', 'categorie')->get();
        return view('oeuvre.index', ['oeuvres' => $oeuvres]);


    }

    public function create(): View
    {
        $categories = Categorie::all();
        $artistes = Artiste::all();
        
        return view('oeuvre.create', compact('artistes', 'categories'));
    }

    /**
     * Store a newly created resource in storage.s
     */
    public function store(Request $request)
    {
        $chemin_image = Storage::disk('public')->put('oeuvres', $request->image);

        $oeuvre = new Oeuvre();
        $oeuvre->nom = $request->nom;
        $oeuvre->description = $request->description;
        $oeuvre->idArtiste = $request->artiste;
        $oeuvre->idCategorie = $request->categorie;
        $oeuvre->annee = $request->annee;
        $oeuvre->image = $chemin_image;
        $status = $oeuvre->save();

        if( $status ) $parametre = ['status'=>true, 'msg'=>'Ouevre Enrégistré avec succès'];
        else $parametre = ['status'=>false, 'msg'=>'Erreur lors de l\'enregistrement'];
        return redirect()->route('oeuvre.index')->with($parametre);
    }


    public function edit(Oeuvre $oeuvre) // Injection de dépendance pour récupérer l'oeuvre par son ID
{
    $artistes = Artiste::all();
    $categories = Categorie::all();
    return view('oeuvre.edit', compact('oeuvre', 'artistes', 'categories'));
}

    /**
     * Display the specified resource.
     */
    public function show(Oeuvre $oeuvre): View
    {
        return view('oeuvre.show', compact('oeuvre'));
    }


    // public function update(Request $request, $oeuvre):View
    // public function update(Request $request, $oeuvre):View
    // {
    //     // $oeuvre = Oeuvre::find($id);

    //     if ($request->has("image")) {
    //         //On supprime l'ancienne image
    //         Storage::delete($oeuvre->image);

    //         $chemin_image = Storage::disk('public')->put('oeuvres', $request->image);
    //     }

    //     // 3. On met à jour les informavbvbv du P
    //     $status = $oeuvre->update([
    //         "nom" => $request->nom,
    //         "description" => $request->description,
    //         "annee" => $request->annee,
    //         "image" => isset($chemin_image) ? $chemin_image : $oeuvre->image,
    //         "idCategorie" => $request->categorie,
    //         "idArtiste" => $request->artiste
    //     ]);

    //     if( $status ) $parametre = ['status'=>true, 'msg'=>'Oeuvre mise à jour avec succès'];
    //     else $parametre = ['status'=>false, 'msg'=>'Erreur de mise à jour'];
    //     return redirect()->route('oeuvre')->with($parametre);
    // }

    public function update(Request $request, Oeuvre $oeuvre): RedirectResponse
{
    if ($request->has("image")) {
        //On supprime l'ancienne image
        if ($oeuvre->image) {
            Storage::delete($oeuvre->image);
        }
        $chemin_image = Storage::disk('public')->put('oeuvres', $request->image);
    }

    // 3. On met à jour les informations de l'œuvre
    $status = $oeuvre->update([
        "nom" => $request->nom,
        "description" => $request->description,
        "annee" => $request->annee,
        "image" => isset($chemin_image) ? $chemin_image : $oeuvre->image,
        "idCategorie" => $request->categorie,
        "idArtiste" => $request->artiste
    ]);

    $parametre = $status ? ['status' => true, 'msg' => 'Oeuvre mise à jour avec succès'] : ['status' => false, 'msg' => 'Erreur de mise à jour'];
    return redirect()->route('oeuvre.index')->with($parametre);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Oeuvre $oeuvre): RedirectResponse
    {
        $oeuvre->delete();
        return redirect()->route('oeuvre.index')->with('success', 'Oeuvre supprimée avec succès ');
    }
}