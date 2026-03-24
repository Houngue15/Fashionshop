<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── Utilisateurs ──────────────────────────────────────────
        // Hash::make() explicite car le modèle User n'a PAS le cast 'hashed'
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@store.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);
        User::create([
            'name'     => 'Jean Kokou',
            'email'    => 'client@store.com',
            'password' => Hash::make('password'),
            'phone'    => '+229 97 00 00 00',
        ]);

        // ── Catégories ────────────────────────────────────────────
        $cats = [
            ['name' => 'Vêtements Homme', 'slug' => 'vetements-homme', 'icon' => '👔'],
            ['name' => 'Vêtements Femme', 'slug' => 'vetements-femme', 'icon' => '👗'],
            ['name' => 'Chaussures',      'slug' => 'chaussures',      'icon' => '👟'],
            ['name' => 'Sacs & Accessoires', 'slug' => 'sacs-accessoires', 'icon' => '👜'],
            ['name' => 'Enfants',         'slug' => 'enfants',         'icon' => '🧒'],
        ];
        foreach ($cats as $i => $c) {
            Category::create([...$c, 'is_active' => true, 'sort_order' => $i]);
        }

        // ── Produits de démonstration ─────────────────────────────
        $vetH = Category::where('slug', 'vetements-homme')->first();
        $vetF = Category::where('slug', 'vetements-femme')->first();
        $chau = Category::where('slug', 'chaussures')->first();

        $products = [
            ['category_id' => $vetH->id, 'name' => 'Chemise Lin Beige', 'price' => 28000, 'sale_price' => 22000, 'stock' => 20, 'is_featured' => true, 'attributes' => ['marque' => 'ClassicMode', 'taille' => 'L', 'couleur' => 'Beige', 'genre' => 'Homme']],
            ['category_id' => $vetH->id, 'name' => 'Polo Piqué Navy', 'price' => 18000, 'sale_price' => null, 'stock' => 35, 'is_featured' => true, 'attributes' => ['marque' => 'UrbanStyle', 'taille' => 'M', 'couleur' => 'Navy', 'genre' => 'Homme']],
            ['category_id' => $vetF->id, 'name' => 'Robe Midi Florale', 'price' => 32000, 'sale_price' => 25000, 'stock' => 15, 'is_featured' => true, 'attributes' => ['marque' => 'ElleMode', 'taille' => 'S', 'couleur' => 'Multicolore', 'genre' => 'Femme']],
            ['category_id' => $vetF->id, 'name' => 'Blazer Crème Structuré', 'price' => 55000, 'sale_price' => null, 'stock' => 8, 'is_featured' => true, 'attributes' => ['marque' => 'LuxeFemme', 'taille' => 'M', 'couleur' => 'Crème', 'genre' => 'Femme']],
            ['category_id' => $chau->id, 'name' => 'Sneakers Cuir Blanc', 'price' => 45000, 'sale_price' => 38000, 'stock' => 25, 'is_featured' => true, 'attributes' => ['marque' => 'StepUp', 'pointure' => '42', 'couleur' => 'Blanc', 'genre' => 'Unisexe']],
            ['category_id' => $chau->id, 'name' => 'Derby Chocolat', 'price' => 62000, 'sale_price' => null, 'stock' => 12, 'is_featured' => false, 'attributes' => ['marque' => 'ElegantFoot', 'pointure' => '43', 'couleur' => 'Marron', 'genre' => 'Homme']],
            ['category_id' => $vetH->id, 'name' => 'Jean Slim Noir', 'price' => 24000, 'sale_price' => 19000, 'stock' => 0, 'is_featured' => false, 'attributes' => ['marque' => 'DenimCo', 'taille' => '32', 'couleur' => 'Noir', 'genre' => 'Homme']],
            ['category_id' => $vetF->id, 'name' => 'Top Satiné Doré', 'price' => 15000, 'sale_price' => null, 'stock' => 22, 'is_featured' => true, 'attributes' => ['marque' => 'GlowWear', 'taille' => 'XS', 'couleur' => 'Doré', 'genre' => 'Femme']],
        ];

        foreach ($products as $p) {
            Product::create([
                ...$p,
                'slug'              => Str::slug($p['name']) . '-' . Str::random(4),
                'short_description' => 'Belle pièce de qualité supérieure, confortable et élégante.',
                'sku'               => 'SKU-' . strtoupper(Str::random(8)),
                'is_active'         => true,
            ]);
        }
    }
}
