@extends('maindesign')

<base href="/public">
@section('product_details')


@if(session('message'))
<div style="margin-bottom: 10px; color: black; background-color: rgb(211, 49, 211); text-align: center;">
    {{session('message')}}
</div>

@endif

<div class="container py-5">
    <div class="row g-4 align-items-center">
        
        <!-- Left: Product Image -->
        <div class="col-md-6 text-center">
            <div class="card shadow-sm p-3">
                <img src="{{ asset('products/' . $product->product_image) }}" 
                     alt="{{ $product->product_title }}" 
                     class="img-fluid rounded">
            </div>
        </div>

        <!-- Right: Product Details -->
        <div class="col-md-6">
            <h2 class="fw-bold mb-3">{{ $product->product_title }}</h2>
            
            <p class="text-muted mb-2">
                <strong>Category:</strong> {{ $product->product_category }}
            </p>

            <h3 class="text-danger mb-3">
                ${{ number_format($product->product_price, 2) }}
            </h3>

            <p class="mb-4">{{ $product->product_description }}</p>

            <p>
                <strong>Available Quantity:</strong> 
                <span class="badge bg-success">{{ $product->product_quantity }}</span>
            </p>

            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('add_to_cart',$product->id) }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                </a>
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg">
                    ← Back
                </a>
            </div>
        </div>
    </div>
</div>

@endsection