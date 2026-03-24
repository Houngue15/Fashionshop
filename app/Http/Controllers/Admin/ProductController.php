<?php
// app/Http/Controllers/Admin/ProductController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        if ($request->filled('search'))   $query->where('name','like','%'.$request->search.'%');
        if ($request->filled('category')) $query->where('category_id', $request->category);
        if ($request->filled('status'))   $query->where('is_active', $request->status === 'active');
        if ($request->filled('sale'))     $query->whereNotNull('sale_price');

        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('admin.products.index', compact('products','categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        // Upload image principale
        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('products','public');
        }

        // Gestion attributs JSON
        $data['attributes'] = $this->buildAttributes($request);

        // Gestion sale_price
        $data['sale_price'] = $request->filled('sale_price') ? $request->sale_price : null;

        $product = Product::create($data);

        // Images supplémentaires
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $i => $file) {
                $product->images()->create([
                    'image'      => $file->store('products','public'),
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produit "'.$product->name.'" créé avec succès.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.form', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product->id);

        if ($request->hasFile('main_image')) {
            if ($product->main_image) Storage::disk('public')->delete($product->main_image);
            $data['main_image'] = $request->file('main_image')->store('products','public');
        }

        $data['attributes'] = $this->buildAttributes($request);
        $data['sale_price']  = $request->filled('sale_price') ? $request->sale_price : null;

        $product->update($data);
        return redirect()->route('admin.products.index')
                         ->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product)
    {
        if ($product->main_image) Storage::disk('public')->delete($product->main_image);
        $product->delete();
        return back()->with('success', 'Produit supprimé.');
    }

    // Retourne les champs d'attributs selon la catégorie (AJAX)
    public function attributes(Request $request)
    {
        $category = Category::findOrFail($request->category_id);
        return response()->json($category->getAttributeFields());
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'              => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0|lt:price',
            'stock'             => 'required|integer|min:0',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'sku'               => 'nullable|string|unique:products,sku,'.($ignoreId ?? 'NULL'),
            'main_image'        => ($ignoreId ? 'nullable' : 'nullable').'|image|max:2048',
            'gallery.*'         => 'image|max:2048',
            'is_active'         => 'boolean',
            'is_featured'       => 'boolean',
        ], [
            'sale_price.lt' => 'Le prix soldé doit être inférieur au prix normal.',
        ]);
    }

    private function buildAttributes(Request $request): array
    {
        $attrs = [];
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'attr_') && !empty($value)) {
                $attrs[substr($key, 5)] = $value;
            }
        }
        return $attrs;
    }
}
