<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    /**
     * 4 Kategori resmi alat survei, uji konstruksi, K3, dan bantu lapangan.
     */
    protected array $officialCategorySlugs = [
        'alat-survei-dan-pemetaan',
        'alat-uji-konstruksi',
        'perlengkapan-k3',
        'alat-bantu-lapangan',
    ];

    /**
     * Tampilkan daftar produk katalog (terbuka tanpa login).
     */
    public function index(Request $request): View
    {
        $categories = Category::whereIn('slug', $this->officialCategorySlugs)
            ->withCount('products')
            ->orderBy('name')
            ->get();

        $query = Product::with('category')
            ->whereHas('category', fn ($q) => $q->whereIn('slug', $this->officialCategorySlugs));

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        if ($request->filled('stok') && in_array($request->stok, ['tersedia', 'habis'], true)) {
            $query->where('stock_status', $request->stok);
        }

        if ($request->filled('cari')) {
            $cari = trim($request->cari);
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'like', '%' . $cari . '%')
                  ->orWhere('sku', 'like', '%' . $cari . '%')
                  ->orWhere('description', 'like', '%' . $cari . '%');
            });
        }

        $products = $query->orderBy('id')->paginate(12)->withQueryString();

        return view('katalog.index', compact('products', 'categories'));
    }

    /**
     * Tampilkan detail produk (terbuka tanpa login).
     */
    public function show(string $sku): View
    {
        $product = Product::with('category')
            ->whereHas('category', fn ($q) => $q->whereIn('slug', $this->officialCategorySlugs))
            ->where('sku', $sku)
            ->firstOrFail();

        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('katalog.show', compact('product', 'relatedProducts'));
    }
}
