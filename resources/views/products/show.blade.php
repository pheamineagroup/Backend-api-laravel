@extends('layouts.app')

@section('content')

<style>
    .box {
        max-width: 520px;
        margin: 60px auto;
        padding: 25px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        text-align: center;
    }

    .product-img {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        margin: 15px 0;
    }

    .price {
        font-size: 22px;
        font-weight: bold;
        color: #0d6efd;
        margin: 10px 0;
    }

    .cost {
        font-size: 14px;
        color: #6c757d;
    }

    .stock {
        font-size: 14px;
        color: #198754;
    }

    .barcode {
        font-size: 12px;
        color: #888;
    }

    .btn-pay {
        margin-top: 15px;
    }
</style>

<div class="box">

    {{-- PRODUCT NAME --}}
    <h2>{{ $product->name }}</h2>

    {{-- IMAGE --}}
    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" class="product-img">
    @else
        <img src="https://via.placeholder.com/200" class="product-img">
    @endif

    {{-- CATEGORY --}}
    <p class="barcode">
        Category ID: {{ $product->category_id }}
    </p>

    {{-- BARCODE --}}
    <p class="barcode">
        Barcode: {{ $product->barcode ?? 'N/A' }}
    </p>

    {{-- COST PRICE --}}
    <p class="cost">
        Cost: ${{ number_format($product->cost_price, 2) }}
    </p>

    {{-- SELL PRICE --}}
    <div class="price">
        ${{ number_format($product->price, 2) }}
    </div>

    {{-- STOCK --}}
    <p class="stock">
        Stock: {{ $product->qty }}
    </p>

    {{-- DESCRIPTION (optional) --}}
    @if($product->description)
        <p>{{ $product->description }}</p>
    @endif

    {{-- CHECKOUT BUTTON --}}
    <form action="{{ route('checkout', $product->id) }}" method="POST">
        @csrf
        <button class="btn btn-success w-100 btn-pay">
            Generate KHQR to Pay
        </button>
    </form>

</div>

@endsection