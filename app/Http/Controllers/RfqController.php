<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RfqController extends Controller
{
    /**
     * Tampilkan isi keranjang RFQ saat ini (bisa diakses tanpa login).
     */
    public function cart(): View
    {
        $cart = session()->get('rfq_cart', []);
        $productIds = array_keys($cart);

        $products = empty($productIds)
            ? collect()
            : Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');

        $cartItems = [];
        $cleaned = false;
        foreach ($cart as $productId => $entry) {
            if (! $products->has($productId)) {
                unset($cart[$productId]);
                $cleaned = true;
                continue;
            }

            $cartItems[] = [
                'product'  => $products->get($productId),
                'quantity' => max(1, (int) ($entry['quantity'] ?? 1)),
                'note'     => $entry['note'] ?? '',
            ];
        }

        if ($cleaned) {
            session()->put('rfq_cart', $cart);
        }

        return view('rfq.cart', compact('cartItems'));
    }

    /**
     * Tambahkan produk ke keranjang RFQ (disimpan di sesi).
     */
    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
            'note'       => ['nullable', 'string', 'max:255'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists'   => 'Produk tidak ditemukan.',
            'quantity.required'   => 'Jumlah unit wajib diisi.',
            'quantity.integer'    => 'Jumlah unit harus berupa angka bulat.',
            'quantity.min'        => 'Jumlah unit minimal 1.',
        ]);

        $productId = (int) $validated['product_id'];
        $product   = Product::findOrFail($productId);

        if ($product->stock_status !== 'tersedia') {
            return redirect()->back()->with('warning', "Maaf, stok {$product->name} sedang habis dan tidak dapat ditambahkan ke keranjang.");
        }

        $cart = session()->get('rfq_cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = max(1, (int) $cart[$productId]['quantity']) + (int) $validated['quantity'];
            if (! empty($validated['note'])) {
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
     * Perbarui jumlah barang dalam keranjang RFQ (minimal 1).
     */
    public function updateCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quantities'   => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:1'],
        ], [
            'quantities.*.required' => 'Jumlah unit wajib diisi.',
            'quantities.*.integer'  => 'Jumlah unit harus berupa angka bulat.',
            'quantities.*.min'      => 'Jumlah unit minimal 1.',
        ]);

        $cart = session()->get('rfq_cart', []);

        foreach ($validated['quantities'] as $productId => $qty) {
            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] = max(1, (int) $qty);
            }
        }

        session()->put('rfq_cart', $cart);

        return redirect()->route('rfq.cart')->with('success', 'Jumlah barang di Keranjang RFQ berhasil diperbarui.');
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

        return redirect()->route('rfq.cart')->with('success', 'Produk berhasil dihapus dari Keranjang RFQ.');
    }

    /**
     * Arahkan tombol "Ajukan Penawaran" dari keranjang:
     * - Jika belum login: simpan URL tujuan ke keranjang, lalu arahkan ke login.
     *   Setelah login atau registrasi, pengguna kembali ke keranjang tanpa kehilangan isi.
     * - Jika sudah login: lanjut ke formulir pengajuan penawaran.
     */
    public function proceedFromCart(): RedirectResponse
    {
        $cart = session()->get('rfq_cart', []);

        if (empty($cart)) {
            return redirect()->route('rfq.cart')->with('warning', 'Keranjang RFQ Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        if (! Auth::check()) {
            session()->put('url.intended', route('rfq.cart'));

            return redirect()->route('login')->with(
                'info',
                'Silakan masuk atau daftar akun terlebih dahulu untuk mengajukan penawaran. Isi Keranjang RFQ Anda tetap tersimpan.'
            );
        }

        return redirect()->route('rfq.create');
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
                'quantity' => max(1, (int) ($cart[$product->id]['quantity'] ?? 1)),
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
