<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)
            ->orderBy('nama')
            ->get(['id', 'kode', 'nama', 'harga', 'stok']);

        return view('kasir.index', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
            'bayar'              => 'required|integer|min:0',
        ], [
            'items.required' => 'Keranjang masih kosong.',
            'items.min'      => 'Keranjang masih kosong.',
        ]);

        try {
            $transaction = DB::transaction(function () use ($data) {
                // Gabungkan jika ada produk yang sama di beberapa baris
                $items = collect($data['items'])
                    ->groupBy('product_id')
                    ->map(fn ($rows) => $rows->sum('qty'));

                // Kunci baris produk agar stok tidak bentrok antar transaksi
                $products = Product::whereIn('id', $items->keys())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $rows  = [];

                foreach ($items as $productId => $qty) {
                    $product = $products[$productId];

                    if ($product->stok < $qty) {
                        throw new \RuntimeException(
                            "Stok {$product->nama} tidak cukup (sisa {$product->stok})."
                        );
                    }

                    $subtotal = $product->harga * $qty;
                    $total   += $subtotal;

                    $rows[] = [
                        'product' => $product,
                        'qty'     => $qty,
                        'harga'   => $product->harga,
                        'subtotal' => $subtotal,
                    ];
                }

                if ($data['bayar'] < $total) {
                    throw new \RuntimeException('Uang bayar kurang dari total belanja.');
                }

                $transaction = Transaction::create([
                    'no_transaksi' => 'TRX-' . now()->format('Ymd-His') . '-' . random_int(100, 999),
                    'total'        => $total,
                    'bayar'        => $data['bayar'],
                    'kembalian'    => $data['bayar'] - $total,
                ]);

                foreach ($rows as $row) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $row['product']->id,
                        'qty'            => $row['qty'],
                        'harga'          => $row['harga'],
                        'subtotal'       => $row['subtotal'],
                    ]);

                    $row['product']->decrement('stok', $row['qty']);
                }

                return $transaction;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('kasir.struk', $transaction);
    }

    public function struk(Transaction $transaction)
    {
    $transaction->load('items.product');

    return view('kasir.struk', compact('transaction'));
    }
}
