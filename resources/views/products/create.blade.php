@extends('products.layouts.app')

@section('main')
    <h1>Create Product</h1>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" id="name">

        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Product description</label>
            <input type="text" name="description" class="form-control" id="description">

        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Product price</label>
            <input type="text" name="price" class="form-control" id="price">

        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control" id="image">
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>


           
@endsection
