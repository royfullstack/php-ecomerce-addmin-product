@extends('admin.maindashboard')


@section('view_category')

@if(session('deletecategory_message'))
<div class="bg-danger p-2 text-white">
    {{session('deletecategory_message')}}
</div>


@endif
<table style="width: 100%; border-collapse:collapse; font-family:aria,sans-serif;">
    <thead>
        <tr>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Category Id</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Category Name</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Action</th>

        </tr>

    </thead>
    <tbody> 
        @foreach($categories as $category)
        <tr style="border-bottom: 1px solid #ddd;">
            <td style="padding: 12px;">{{$category->id}}</td>
            <td style="padding: 12px;">{{$category->category}}</td>


            <td style="padding: 12px;">
               
            
                 <a style="padding: 10px;color:green;" href="{{route('admin.categoryupdate',$category->id)}}">Update</a>
                <a href="{{route('admin.categorydelete',$category->id)}}" onclick="return confirm('Are Your Sure')">Delete</a>
            </td>




        </tr>


        @endforeach


    </tbody>

</table>

@endsection