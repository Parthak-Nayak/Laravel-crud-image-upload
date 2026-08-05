@extends('products.layouts.app')

@section('main')
    {{-- <h1>Products</h1> --}}

    {{-- <button class="btn btn-primary"><a href="{{ route('products.create') }}" class="text-white text-decoration-none">Create Product</a></button> --}}



    <div class="container mt-5">

        <h2 class="mb-4">Product List</h2>

        <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
            Add Product
        </a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <img src="{{ asset('uploads/products/' . $product->image) }}" width="100" height="100">
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->price }}</td>
                        <td>
                            <button class="btn btn-dark">
                                <a href="{{ route('products.edit', $product->id) }}"
                                    class="text-white text-decoration-none">Edit</a>
                            </button>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger"
                                    onclick="return confirm('Are you Sure You Want to Delete this Record')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    </div>
@endsection
