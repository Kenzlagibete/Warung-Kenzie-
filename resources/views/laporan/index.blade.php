@extends('layouts.app')
@section('title', 'Laporan Harian')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="page-title mb-0"><i class="bi bi-bar-chart-line me-2"></i>Laporan Harian</h4>

    <form method="GET" class="d-flex gap-2">
        <input type="date" name="tanggal" value="{{ $tanggal }}" max="{{ today()->toDateString() }}"
               class="form-control">
        <button class="btn btn-primary">Tampilkan</button>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Hari Ini</a>
    </form>
</div>

<p class="text-muted">
    Tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</strong>
</p>

{{-- Ringkasan --}}
{{-- Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div>
                <div class="small text-muted">Total Pendapatan</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon alt"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="small text-muted">Jumlah Transaksi</div>
                <div class="fs-4 fw-bold">{{ $jumlahTransaksi }}</div>
            </div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon warm"><i class="bi bi-bag-check"></i></div>
            <div>
                <div class="small text-muted">Barang Terjual</div>
                <div class="fs-4 fw-bold">{{ $jumlahItem }} item</div>
            </div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    {{-- Daftar transaksi --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header fw-bold">Daftar Transaksi</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No Transaksi</th>
                            <th>Jam</th>
                            <th class="text-end">Total</th>
                            <th width="80">Struk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $trx)
                            <tr>
                                <td>{{ $trx->no_transaksi }}</td>
                                <td>{{ $trx->created_at->format('H:i') }}</td>
                                <td class="text-end">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('kasir.struk', $trx) }}" target="_blank"
                                       class="btn btn-sm btn-outline-primary">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada transaksi pada tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Rekap barang --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header fw-bold">Rekap Barang Terjual</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangTerjual as $row)
                            <tr>
                                <td>{{ $row->product->nama }}</td>
                                <td class="text-end">{{ $row->total_qty }}</td>
                                <td class="text-end">Rp {{ number_format($row->total_subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
