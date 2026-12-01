<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RfqController extends Controller
{
    /**
     * Tampilkan isi keranjang RFQ saat ini.
     */
    public function cart(): View
    {
        $cart = session()->get('rfq_cart', []);
        $productIds = array_keys($cart);

        $products = Product::with('category')->whereIn('id', $productIds)->get();

        $cartItems = [];
        foreach ($products as $product) {
            $cartItems[] = [
                'product'  => $product,
                'quantity' => $cart[$product->id]['quantity'] ?? 1,
                'note'     => $cart[$product->id]['note'] ?? '',
            ];
        }

        return view('rfq.cart', compact('cartItems'));
    }

    /**
     * Tambahkan produk ke keranjang RFQ.
     */
    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
            'note'       => ['nullable', 'string', 'max:255'],
        ]);

        $productId = (int) $validated['product_id'];
        $product   = Product::findOrFail($productId);

        $cart = session()->get('rfq_cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += (int) $validated['quantity'];
            if (!empty($validated['note'])) {
                $cart[$productId]['note'] = $validated['note'];
            }
        } else {
            $cart[$productId] = [
                'product_id' => $productId,
                'quantity'   => (int) $validated['quantity'],
                'note'       => $validated['note'] ?? '',
            ];
        }

        session()->put('rfq_cart', $cart);

        return redirect()->back()->with('success', "{$product->name} berhasil ditambahkan ke Keranjang RFQ.");
    }

    /**
     * Perbarui jumlah barang dalam keranjang RFQ.
     */
    public function updateCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['integer', 'min:1'],
        ]);

        $cart = session()->get('rfq_cart', []);

        foreach ($validated['quantities'] as $productId => $qty) {
            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] = max(1, (int) $qty);
            }
        }

        session()->put('rfq_cart', $cart);

        return redirect()->route('rfq.cart')->with('success', 'Keranjang RFQ berhasil diperbarui.');
    }

    /**
     * Hapus barang dari keranjang RFQ.
     */
    public function removeFromCart(int $productId): RedirectResponse
    {
        $cart = session()->get('rfq_cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('rfq_cart', $cart);
        }

        return redirect()->route('rfq.cart')->with('success', 'Barang berhasil dihapus dari keranjang.');
    }

    /**
     * Formulir konfirmasi pengajuan penawaran harga.
     */
    public function create(): View|RedirectResponse
    {
        $cart = session()->get('rfq_cart', []);

        if (empty($cart)) {
            return redirect()->route('katalog.index')->with('warning', 'Keranjang RFQ Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $products = Product::with('category')->whereIn('id', array_keys($cart))->get();

        $cartItems = [];
        foreach ($products as $product) {
            $cartItems[] = [
                'product'  => $product,
                'quantity' => $cart[$product->id]['quantity'] ?? 1,
                'note'     => $cart[$product->id]['note'] ?? '',
            ];
        }

        $user = Auth::user();

        return view('rfq.create', compact('cartItems', 'user'));
    }

    /**
     * Simpan pengajuan penawaran harga ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $cart = session()->get('rfq_cart', []);

        if (empty($cart)) {
            return redirect()->route('katalog.index')->with('warning', 'Keranjang RFQ Anda kosong.');
        }

        $validated = $request->validate([
            'company_name'     => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string'],
            'notes'            => ['nullable', 'string'],
        ]);

        $user = Auth::user();

        // Buat nomor RFQ unik: RFQ-YYYYMM-XXXX
        $datePrefix = 'RFQ-' . date('Ym') . '-';
        $latestRfq = Quotation::where('rfq_number', 'like', $datePrefix . '%')->latest('id')->first();
        $nextNumber = 1;
        if ($latestRfq && preg_match('/-(\d+)$/', $latestRfq->rfq_number, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }
        $rfqNumber = $datePrefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($user, $rfqNumber, $validated, $cart) {
            $quotation = Quotation::create([
                'user_id'          => $user->id,
                'rfq_number'       => $rfqNumber,
                'company_name'     => $validated['company_name'],
                'shipping_address' => $validated['shipping_address'],
                'notes'            => $validated['notes'] ?? null,
                'status'           => 'menunggu',
                'sph_number'       => null,
                'sph_issued_at'    => null,
                'sph_valid_until'  => null,
                'total_price'      => null,
                'responded_at'     => null,
            ]);

            foreach ($cart as $productId => $item) {
                QuotationItem::create([
                    'quotation_id'  => $quotation->id,
                    'product_id'    => $productId,
                    'quantity'      => $item['quantity'],
                    'offered_price' => null,
                    'item_note'     => $item['note'] ?? null,
                ]);
            }
        });

        // Kosongkan keranjang setelah berhasil diajukan
        session()->forget('rfq_cart');

        return redirect()->route('rfq.history')->with('success', "Permintaan Penawaran Harga ({$rfqNumber}) berhasil diajukan. Tim kami akan segera memproses.");
    }

    /**
     * Tampilkan riwayat pengajuan penawaran harga klien.
     */
    public function history(): View
    {
        $user = Auth::user();

        $quotations = Quotation::with(['items.product.category'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('rfq.history', compact('quotations'));
    }
}
