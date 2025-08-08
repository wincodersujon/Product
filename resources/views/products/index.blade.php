@extends('layouts.app')

@section('title', 'Product list')

@section('content')
    <div class="container">
        <div class="header">
            <h1>Products List</h1>
            <a href="{{ route('products.create') }}" class="btn btn-primary">Add New Product</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Search Form --}}
        <form action="{{ route('products.index') }}" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search by name or description..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-info">Search</button>
            @if(request('search'))
                <a href="{{ route('products.index') }}" class="btn btn-warning">Clear Search</a>
            @endif
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>TK {{$product->price }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-info">View</a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-success">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    </div>
@endsection
