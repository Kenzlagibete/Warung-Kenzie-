@extends('layouts.app')
@section('title', 'Tambah Barang')

@section('content')
<h4 class="mb-3">Tambah Barang</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('products.store') }}" method="POST">
        @include('products._form')
    </form>
</div></div>
@endsection
