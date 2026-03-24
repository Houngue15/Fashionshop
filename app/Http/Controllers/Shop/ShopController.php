<?php
// app/Http/Controllers/Shop/ShopController.php
namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // ── Accueil ──────────────────────────────────────────────────────
    public function home()
    {
        $categories      = Category::where('is_active', true)->orderBy('sort_order')->withCount(['products as active_products_count' => fn($q) => $q->where('is_active', true)])->get();
        $featuredProducts = Product::where('is_active', true)->where('is_featured', true)->latest()->take(8)->get();
        $newArrivals      = Product::where('is_active', true)->latest()->take(8)->get();
        return view('shop.home', compact('categories','featuredProducts','newArrivals'));
    }

    // ── Catalogue avec filtres ───────────────────────────────────────
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($q2) => $q2->where('name','like',"%$q%")->orWhere('short_description','like',"%$q%"));
        }
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('min_price')) $query->where('price', '>=', $request->min_price);
        if ($request->filled('max_price')) $query->where('price', '<=', $request->max_price);
        if ($request->filled('sale'))      $query->whereNotNull('sale_price');

        $query->orderBy(match($request->sort ?? 'latest') {
            'price_asc'  => 'price',
            'price_desc' => 'price',
            'name'       => 'name',
            default      => 'created_at',
        }, match($request->sort ?? 'latest') {
            'price_asc' => 'asc',
            'price_desc','latest' => 'desc',
            default => 'asc',
        });

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('shop.index', compact('products','categories'));
    }

    // ── Page produit ─────────────────────────────────────────────────
    public function product(string $slug)
    {
        $product  = Product::with(['category','images'])->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $product->increment('views');
        $related  = Product::where('category_id', $product->category_id)
                            ->where('id', '!=', $product->id)
                            ->where('is_active', true)->take(4)->get();
        return view('shop.product', compact('product','related'));
    }

    // ── Catalogue par catégorie ──────────────────────────────────────
    public function category(string $slug)
    {
        $category   = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $products   = Product::where('category_id', $category->id)->where('is_active', true)->paginate(12);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('shop.index', compact('products','categories','category'));
    }

    // ── Panier ───────────────────────────────────────────────────────
    public function cart() {
        $cart = session('cart', []);
        return view('shop.cart', compact('cart'));
    }

    public function addToCart(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        if (!$product->is_available) {
            return back()->with('error', 'Ce produit est en rupture de stock.');
        }

        $cart = session('cart', []);
        $qty  = max(1, (int) $request->quantity ?? 1);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            $cart[$id] = [
                'id'       => $product->id,
                'name'     => $product->name,
                'price'    => $product->current_price,
                'image'    => $product->image_url,
                'quantity' => $qty,
                'slug'     => $product->slug,
            ];
        }
        session(['cart' => $cart]);
        return back()->with('success', '✓ '.$product->name.' ajouté au panier.');
    }

    public function updateCart(Request $request, int $id)
    {
        $cart = session('cart', []);
        $qty  = (int) $request->quantity;
        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['quantity'] = $qty;
        }
        session(['cart' => $cart]);
        return redirect()->route('shop.cart');
    }

    public function removeFromCart(int $id) {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return back()->with('success', 'Article retiré du panier.');
    }

    // ── Checkout ─────────────────────────────────────────────────────
    public function checkout() {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('shop.cart')->with('error', 'Votre panier est vide.');
        return view('shop.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('shop.cart');

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'phone'    => 'required|string',
            'address'  => 'required|string',
            'city'     => 'required|string',
        ], [
            'name.required'    => 'Le nom est obligatoire.',
            'email.required'   => 'L\'email est obligatoire.',
            'phone.required'   => 'Le téléphone est obligatoire.',
            'address.required' => 'L\'adresse est obligatoire.',
            'city.required'    => 'La ville est obligatoire.',
        ]);

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $shipping = $subtotal >= 50000 ? 0 : 2000;
        $total    = $subtotal + $shipping;

        $order = Order::create([
            'user_id'          => auth()->id(),
            'order_number'     => Order::generateNumber(),
            'status'           => 'pending',
            'subtotal'         => $subtotal,
            'discount_amount'  => 0,
            'shipping_cost'    => $shipping,
            'total'            => $total,
            'customer_name'    => $request->name,
            'customer_email'   => $request->email,
            'customer_phone'   => $request->phone,
            'shipping_address' => $request->address,
            'shipping_city'    => $request->city,
            'notes'            => $request->notes,
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'      => $order->id,
                'product_id'    => $item['id'],
                'product_name'  => $item['name'],
                'product_price' => $item['price'],
                'quantity'      => $item['quantity'],
                'total'         => $item['price'] * $item['quantity'],
            ]);
        }

        session()->forget('cart');
        return redirect()->route('shop.order.confirmation', $order->order_number)
                         ->with('success', 'Commande passée avec succès !');
    }

    public function orderConfirmation(string $number) {
        $order = Order::with('items')->where('order_number', $number)->firstOrFail();
        return view('shop.order-confirmation', compact('order'));
    }
}
