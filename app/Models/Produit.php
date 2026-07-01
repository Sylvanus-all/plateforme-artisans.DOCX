<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'artisan_id',
        'category_id',
        'nom',
        'description',
        'prix',
        'type',
        'stock',
        'images',
        'is_published',
        'is_validated',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'prix' => 'decimal:2',
            'is_published' => 'boolean',
            'is_validated' => 'boolean',
        ];
    }

    // ===== RELATIONS =====

    public function artisan()
    {
        return $this->belongsTo(Artisan::class);
    }

    public function category()
    {
        return $this->belongsTo(Categorie::class);
    }

     // Accessor pour l'image principale
   public function getImagePrincipaleAttribute()
{
    if (is_array($this->images) && !empty($this->images)) {
        $image = $this->images[0];
        
        // Si c'est une URL externe (http/https), on la retourne telle quelle
        if (str_starts_with($image, 'http')) {
            return $image;
        }
        
        // Sinon, on retourne l'URL du storage local
        return asset('storage/' . $image);
    }
    return null;
}

    // Scope pour les produits validés
    public function scopeValides($query)
    {
        return $query->where('is_validated', true)->where('is_published', true);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

}