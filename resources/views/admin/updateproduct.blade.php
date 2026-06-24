    @extends('admin.maindashboard')



    <base href="/public">




    @section('update_product')



    @if(session('product_message'))

    <div class="mb-4 bg-green-100 border border-green-400 bg-white text-dark px-4 py-3 rounded relative">
        {{ session('product_message') }}
    </div>

    @endif

    <div class="container-fluid">

        <form action="{{ route('admin.updateproduct', $product->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <input type="text"
                name="product_title"
                placeholder="Enter Product title"
                value="{{ old('product_title', $product->product_title) }}">
            <br><br>

            <textarea name="product_description" rows="5">
            {{ old('product_description', $product->product_description) }}
            </textarea>
            <br><br>

            <input type="text"
                name="product_price"
                placeholder="Enter Product Price"
                value="{{ old('product_price', $product->product_price) }}">
            <br><br>

            {{-- OLD IMAGE --}}
            <img style="width:100px; height:auto;"
                src="{{ asset('products/' . $product->product_image) }}"
                alt="Old Image">
            <br>
            <label>Old Image</label>

            <br><br>

            {{-- NEW IMAGE --}}
            <input type="file" name="product_image">
            <label>Add New Image</label>

            <br><br>

            <input type="number"
                name="product_quantity"
                placeholder="Enter Product Quantity"
                value="{{ old('product_quantity', $product->product_quantity) }}">
            <br><br>

            <select name="product_category">
                @foreach($categories as $category)
                <option value="{{ $category->category }}"
                    {{ $product->product_category == $category->category ? 'selected' : '' }}>
                    {{ $category->category }}
                </option>
                @endforeach
            </select>

            <br><br><br>

            <input type="submit" value="Update Product">

        </form>

    </div>
    @endsection