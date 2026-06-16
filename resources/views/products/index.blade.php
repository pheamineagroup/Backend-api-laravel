@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Product List</h3>

    <div class="row">

        @foreach($products as $product)

            <div class="col-md-4">

                <div class="card p-3 mb-3">

                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             style="height:180px; object-fit:cover;">
                    @endif

                    <h5>{{ $product->name }}</h5>

                    <small>Barcode: {{ $product->barcode }}</small><br>

                    <small>Stock: {{ $product->qty }}</small><br>

                    <strong>${{ $product->price }}</strong>

                    <a href="{{ route('product.show', $product->id) }}"
                       class="btn btn-primary mt-2">
                        Buy
                    </a>

                </div>

            </div>

        @endforeach

    </div>
</div>

@endsection