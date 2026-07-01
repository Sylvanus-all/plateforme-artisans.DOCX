<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    public function index()
    {
        $artisan = Auth::user()->artisan;
        $produits = $artisan->produits()->with('category')->latest()->paginate(10);
        return view('artisan.produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('artisan.produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'type' => 'required|in:produit,service',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images' => 'required|array|min:1|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'prix.required' => 'Le prix est obligatoire.',
            'type.required' => 'Le type est obligatoire.',
            'stock.required' => 'Le stock est obligatoire.',
            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists' => 'Catégorie invalide.',
            'images.required' => 'Vous devez ajouter au moins une image.',
            'images.min' => 'Vous devez ajouter au moins une image.',
            'images.max' => 'Maximum 5 images autorisées.',
        ]);

        $artisan = Auth::user()->artisan;

        // Upload des images
        $imagesPaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('produits', 'public');
                $imagesPaths[] = $path;
            }
        }

        Produit::create([
            'artisan_id' => $artisan->id,
            'nom' => $validated['nom'],
            'description' => $validated['description'],
            'prix' => $validated['prix'],
            'type' => $validated['type'],
            'stock' => $validated['stock'],
            'category_id' => $validated['category_id'],
            'images' => $imagesPaths,
            'is_published' => false,
            'is_validated' => false,
        ]);

        return redirect()->route('artisan.produits.index')
            ->with('success', '✅ Produit ajouté avec succès ! Il sera visible après validation par l\'admin.');
    }

    public function show(Produit $produit)
    {
        // Vérifier que le produit appartient à l'artisan connecté
        $this->verifierProprietaire($produit);
        return view('artisan.produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        // ✅ Vérification simple au lieu de authorize()
        $this->verifierProprietaire($produit);
        
        $categories = Categorie::all();
        return view('artisan.produits.edit', compact('produit', 'categories'));
    }

   public function update(Request $request, Produit $produit)
{
    $this->verifierProprietaire($produit);

    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'description' => 'required|string',
        'prix' => 'required|numeric|min:0',
        'type' => 'required|in:produit,service',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'new_images' => 'nullable|array|max:5',
        'new_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
    ], [
        'nom.required' => 'Le nom est obligatoire.',
        'description.required' => 'La description est obligatoire.',
        'prix.required' => 'Le prix est obligatoire.',
        'type.required' => 'Le type est obligatoire.',
        'stock.required' => 'Le stock est obligatoire.',
        'category_id.required' => 'La catégorie est obligatoire.',
        'new_images.max' => 'Vous ne pouvez ajouter que 5 images maximum.',
        'new_images.*.image' => 'Les fichiers doivent être des images.',
        'new_images.*.max' => 'Chaque image ne doit pas dépasser 2 Mo.',
    ]);

    // Récupérer les images actuelles
    $currentImages = $produit->images ?? [];

  // Supprimer les images cochées
$imagesToDelete = $request->input('delete_images', []);

// Filtrer les valeurs vides (images non cochées)
$imagesToDelete = array_filter($imagesToDelete, function($path) {
    return !empty($path);
});

if (count($imagesToDelete) > 0) {
    foreach ($imagesToDelete as $imagePath) {
        // Supprimer le fichier physique
        Storage::disk('public')->delete($imagePath);
        
        // Retirer du tableau d'images
        $key = array_search($imagePath, $currentImages);
        if ($key !== false) {
            unset($currentImages[$key]);
        }
    }
    
    // Réindexer le tableau
    $currentImages = array_values($currentImages);
}

    // Ajouter les nouvelles images
    if ($request->hasFile('new_images')) {
        $maxNewImages = 5 - count($currentImages);
        $newImages = $request->file('new_images');
        
        // Limiter au nombre d'images autorisées
        $newImages = array_slice($newImages, 0, $maxNewImages);
        
        foreach ($newImages as $image) {
            $path = $image->store('produits', 'public');
            $currentImages[] = $path;
        }
    }

    // Mettre à jour le produit
    $produit->update([
        'nom' => $validated['nom'],
        'description' => $validated['description'],
        'prix' => $validated['prix'],
        'type' => $validated['type'],
        'stock' => $validated['stock'],
        'category_id' => $validated['category_id'],
        'images' => $currentImages,
    ]);

    return redirect()->route('artisan.produits.index')
        ->with('success', '✅ Produit modifié avec succès !');
}
    public function destroy(Produit $produit)
    {
        $this->verifierProprietaire($produit);

        // Supprimer les images
        if ($produit->images) {
            foreach ($produit->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $produit->delete();

        return redirect()->route('artisan.produits.index')
            ->with('success', 'Produit supprimé !');
    }

    // ✅ MÉTHODE HELPER : Vérifie que l'artisan est bien le propriétaire du produit
    private function verifierProprietaire(Produit $produit)
    {
        $artisan = Auth::user()->artisan;
        
        if ($produit->artisan_id !== $artisan->id) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier ce produit.');
        }
    }
}