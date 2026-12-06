@csrf

<div class="mb-3">
    <label class="form-label">Kode Barang</label>
    <input type="text" name="kode" value="{{ old('kode', $product->kode ?? '') }}"
           class="form-control @error('kode') is-invalid @enderror">
    @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Barang</label>
    <input type="text" name="nama" value="{{ old('nama', $product->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" value="{{ old('harga', $product->harga ?? '') }}"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" value="{{ old('stok', $product->stok ?? 0) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
