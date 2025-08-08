@extends('layouts.app')

@section('title', 'Product show')

@section('content')
    <div class="container">
        <h1>Product Details</h1>
        <a href="{{ route('products.index') }}" class="btn btn-secondary" style="margin-bottom: 20px;">Back to Products</a>

        <div class="details-card">
            <p><strong>Name:</strong> {{ $product->name }}</p>
            <p><strong>Description:</strong> {{ $product->description ?? 'N/A' }}</p>
            <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
            <p><strong>Stock:</strong> {{ $product->stock }}</p>
            <p><strong>Created At:</strong> {{ $product->created_at->format('M d, Y H:i') }}</p>
            <p><strong>Updated At:</strong> {{ $product->updated_at->format('M d, Y H:i') }}</p>
        </div>

        <div style="margin-top: 20px;">
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-success">Edit Product</a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display: inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Product</button>
            </form>
        </div>
    </div>
@endsection
