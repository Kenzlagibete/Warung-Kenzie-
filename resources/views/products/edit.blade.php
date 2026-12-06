@extends('layouts.app')
@section('title', 'Edit Barang')

@section('content')
<h4 class="mb-3">Edit Barang</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('products.update', $product) }}" method="POST">
        @method('PUT')
        @include('products._form')
    </form>
</div></div>
@endsection
