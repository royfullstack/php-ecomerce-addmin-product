 @extends('admin.maindashboard')




 @section('add_category')
 


 @if(session('category_message'))

 <div class="mb-4 bg-green-100 border border-green-400 bg-white text-dark px-4 py-3 rounded relative">
     {{ session('category_message') }}
 </div>

 @endif

 <div class="container-fluid">
     <form action="{{route('admin.postaddcategory')}}" method="POST">
         @csrf
         <input type="text" name="category" placeholder="Enter category">
         <input type="submit" name="submit" value="Add Category">
     </form>

 </div>

 @endsection