<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $connection = 'mysql_crm'; 
    protected $table = 'products';       

    protected $fillable = [
        'id', 'name', 'slug', 'sku', 'short_description', 'images'
    ];

    /**
     * Scope para búsquedas predictivas (autocomplete)
     */
    public function scopeSearch($query, $term)
    {
        return $query->where('publish', 1)
                     ->where(function ($q) use ($term) {
                         $q->where('name', 'LIKE', "%{$term}%")
                           ->orWhere('sku', 'LIKE', "%{$term}%")
                           ->orWhere('short_description', 'LIKE', "%{$term}%");
                     })
                     ->select('id', 'name', 'slug', 'sku', 'images')
                     ->limit(10);
    }
}
