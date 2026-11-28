<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $article = Article::All();
            return response()->json($article,200);
        } catch (\Exception $e) {
            // Réponse d'erreur de serveur
            return response()->json(['message' => 'Erreur lors de la récupération de l\'article : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'context' => 'required|string',
            'instruction' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'user_id' => 'required|string',
        ], [
           'required' => 'Veuillez remplir tous les champs obligatoires.',
           'image' => 'Veuillez fournir une image valide (jpeg, png, jpg) de 2MB max.'
        ]);


        try {

            if ($request->hasFile("image")) {
                $imageFile = $request->file('image');
                $name = time().".".$imageFile->getClientOriginalExtension();
                $destinationPath = public_path("/images");
                $imageFile-> move($destinationPath, $name );
                $image = $name;

            } else {
                // Générer une couleur de fond et une couleur de texte aléatoires
                $bgColor = sprintf('%02x%02x%02x', rand(0, 255), rand(0, 255), rand(0, 255)); // Couleur de fond
                $textColor = sprintf('%02x%02x%02x', rand(0, 255), rand(0, 255), rand(0, 255)); // Couleur du texte
                $imageText = 'New';

                // Création de l'article
                $image = "https://placehold.co/600x400/{$bgColor}/{$textColor}?text={$imageText}";
            }

            // Sauvegarde en base de données
            $article = Article::create([
                "titre" => $request->titre,
                "description" => $request->description,
                "context" => $request->context,
                "instruction" => $request->instruction,
                "image" => $image,
                "user_id" => $request->user_id
            ]);

            // Réponse de succès
            return response()->json($article, 201);

        } catch (\Exception $e) {
             // Réponse d'erreur de serveur
             return response()->json(['message' => 'Erreur lors de l\'enregistrement de l\'article : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::find($id);
        try {
            if (empty($article)) {
                return response()->json("Article non trouvé",404);
            }
            // Réponse de succès
            return response()->json($article, 200);

        } catch (\Exception $e) {
            // Réponse d'erreur de serveur
            return response()->json(['message' => 'Erreur lors de la récupération de l\'article : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // Validation des données
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'context' => 'required|string',
            'instruction' => 'required|string',
            'user_id' => 'required|string',
        ]);

        $article = Article::find($id);
        if(!empty($article)){

            try {
                // Mise à jour des données
                $article->titre = $request->titre;
                $article->description = $request->description;
                $article->context = $request->context;
                $article->instruction = $request->instruction;
                $article->user_id = $request->user_id;

                $article->save();

                return response()->json($article ,  200);

            } catch (\Exception $e) {
                return response(['message' => 'Erreur lors de l\'enregistrement de l\'article : ' . $e->getMessage()], 500);
            }

        }else{
            return response()->json("Modification non effectuée : Articles inexistant" , 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $article = Article::findOrFail($id);
            $article->delete();

            // Réponse de succès
            return response()->json(null, 204);

        } catch (\Exception $e) {
            // Réponse d'erreur de serveur
            return response()->json(['message' => 'Erreur lors de la suppression de l\'article : ' . $e->getMessage()], 500);
        }
    }


}
