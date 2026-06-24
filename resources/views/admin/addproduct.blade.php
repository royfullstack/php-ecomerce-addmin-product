 @extends('admin.maindashboard')

@section('add_product')

@if(session('product_message'))
<div class="mb-4 bg-green-100 border border-green-400 text-white px-4 py-3 rounded">
    {{ session('product_message') }}
</div>
@endif

<div class="container-fluid">
    <form action="{{ route('admin.postaddproduct') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text"
               name="product_title"
               placeholder="Enter Product Title"
               required><br><br>

        <textarea name="product_description"
                  placeholder="Enter Product Description"
                  required></textarea><br><br>

        <input type="number"
               name="product_price"
               placeholder="Enter Product Price"
               required><br><br>

        <input type="file"
               name="product_image"
               accept="image/*"
               required><br><br>

        <input type="number"
               name="product_quantity"
               placeholder="Enter Product Quantity"
               min="1"
               required><br><br>

        <select name="product_category" required>
            <option value="">Select Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->category }}">
                    {{ $category->category }}
                </option>
            @endforeach
        </select><br><br>

        <input type="submit" value="Add Product">
    </form>
</div>

@endsection