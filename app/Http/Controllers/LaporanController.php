<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
        ]);

        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)->toDateString()
            : today()->toDateString();

        $transactions = Transaction::whereDate('created_at', $tanggal)
            ->withSum('items', 'qty')
            ->latest()
            ->get();

        $totalPendapatan = $transactions->sum('total');
        $jumlahTransaksi = $transactions->count();
        $jumlahItem      = $transactions->sum('items_sum_qty');

        $barangTerjual = TransactionItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(subtotal) as total_subtotal')
            )
            ->whereHas('transaction', fn ($q) => $q->whereDate('created_at', $tanggal))
            ->groupBy('product_id')
            ->with('product:id,kode,nama')
            ->orderByDesc('total_qty')
            ->get();

        return view('laporan.index', compact(
            'tanggal',
            'transactions',
            'totalPendapatan',
            'jumlahTransaksi',
            'jumlahItem',
            'barangTerjual'
        ));
    }
}
