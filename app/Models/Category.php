<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name','slug','description','icon','image','is_active','sort_order'];

    protected function casts(): array {
        return ['is_active' => 'boolean'];
    }

    // Auto-génère le slug depuis le nom
    protected static function boot() {
        parent::boot();
        static::creating(function ($cat) {
            if (empty($cat->slug)) $cat->slug = Str::slug($cat->name);
        });
    }

    public function products() {
        return $this->hasMany(Product::class);
    }

    public function activeProducts() {
        return $this->hasMany(Product::class)->where('is_active', true);
    }

    // Attributs dynamiques selon la catégorie (pour le formulaire admin)
    public function getAttributeFields(): array
    {
        return match(true) {
            str_contains(strtolower($this->slug), 'vetement') ||
            str_contains(strtolower($this->slug), 'chemise') ||
            str_contains(strtolower($this->slug), 'robe') => [
                ['name'=>'marque',   'label'=>'Marque',   'type'=>'text'],
                ['name'=>'taille',   'label'=>'Taille',   'type'=>'select', 'options'=>['XS','S','M','L','XL','XXL','XXXL']],
                ['name'=>'couleur',  'label'=>'Couleur',  'type'=>'text'],
                ['name'=>'matiere',  'label'=>'Matière',  'type'=>'text'],
                ['name'=>'genre',    'label'=>'Genre',    'type'=>'select', 'options'=>['Homme','Femme','Unisexe','Enfant']],
            ],
            str_contains(strtolower($this->slug), 'chaussure') ||
            str_contains(strtolower($this->slug), 'basket') ||
            str_contains(strtolower($this->slug), 'sneaker') => [
                ['name'=>'marque',   'label'=>'Marque',   'type'=>'text'],
                ['name'=>'pointure', 'label'=>'Pointure', 'type'=>'select', 'options'=>['36','37','38','39','40','41','42','43','44','45','46']],
                ['name'=>'couleur',  'label'=>'Couleur',  'type'=>'text'],
                ['name'=>'matiere',  'label'=>'Matière',  'type'=>'text'],
                ['name'=>'genre',    'label'=>'Genre',    'type'=>'select', 'options'=>['Homme','Femme','Unisexe','Enfant']],
            ],
            str_contains(strtolower($this->slug), 'sac') ||
            str_contains(strtolower($this->slug), 'accessoire') => [
                ['name'=>'marque',   'label'=>'Marque',   'type'=>'text'],
                ['name'=>'couleur',  'label'=>'Couleur',  'type'=>'text'],
                ['name'=>'matiere',  'label'=>'Matière',  'type'=>'text'],
                ['name'=>'dimensions','label'=>'Dimensions','type'=>'text'],
            ],
            default => [
                ['name'=>'marque',    'label'=>'Marque',    'type'=>'text'],
                ['name'=>'reference', 'label'=>'Référence', 'type'=>'text'],
            ],
        };
    }
}
