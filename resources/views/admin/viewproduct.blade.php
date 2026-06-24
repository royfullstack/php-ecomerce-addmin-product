@extends('admin.maindashboard')




@section('view_category')

@if(session('deletecategory_message'))
<div class="bg-danger p-2 text-white">
    {{session('deletecategory_message')}}
</div>


@endif
@if(session('delete_message'))
<div class="bg-danger p-2 text-white">
    {{session('delete_message')}}
</div>


@endif
<div class="list-inline-item">
    <form action="{{route('admin.searchproduct')}}" method="POST">
        @csrf
        <div class="form-group">
            <input type="search" name="search" placeholder="What are you searching for...">
            <button type="submit" class="submit">Search</button>
        </div>
    </form>
</div>

<table style="width: 100%; border-collapse:collapse; font-family:aria,sans-serif;">
    <thead>
        <tr>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Category Id</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">product_title</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">product_image</th>



            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">product_description</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">product_price</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">product_quantity</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">product_category</th>
            <!-- <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">created_at</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">updated_at</th> -->







            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Action</th>

        </tr>

    </thead>
    <tbody>
        @foreach($products as $product)
        <tr style="border-bottom: 1px solid #ddd;">
            <td style="padding: 12px;">{{$product->id}}</td>
            <td style="padding: 12px;">{{$product->product_title}}</td>
            <td style="padding: 12px;">
                <img src="{{ asset('products/'.$product->product_image) }}" alt="" width="100">
            </td>


            <td style="padding: 12px;">{{Str::limit($product->product_description,150)}}</td>
            <td style="padding: 12px;">{{$product->product_price}}</td>
            <td style="padding: 12px;">{{$product-> product_quantity}}</td>
            <td style="padding: 12px;">{{$product->product_category}}</td>
            <!-- <td style="padding: 12px;">{{$product->created_at}}</td>
            <td style="padding: 12px;">{{$product->updated_at}}</td> -->



            <td style="padding: 12px;">


                <a style="padding: 10px;color:green;" href="{{route('admin.updateproduct',$product->id)}}">Update</a>
                <a href="{{ route('admin.deleteproduct', $product->id) }}"
                    onclick="return confirm('Are You Sure?')">
                    Delete
                </a>
            </td>




        </tr>




        @endforeach
        {{$products->links()}}



    </tbody>

</table>

@endsection