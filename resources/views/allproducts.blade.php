  

  @extends('maindesign')

   @section('all_products')

   

     <div class="container">
       



       
       <div class="row">
         @foreach($products as $product)
         <div class="col-sm-6 col-md-4 col-lg-3">
           <div class="box">
             <a href="{{route('product_details',$product->id)}}">
               <div class="img-box">
                 <img src="{{asset('products/'.$product->product_image)}}" alt="">
               </div>
               <div>
                 <p>{{$product->product_title}}</p>
               </div>
               <div class="detail-box">
                 <h6>
                   {{$product->product_category}}
                 </h6>
                 <h6>
                   Price :
                   <span>
                     {{$product->product_price}} Taka
                   </span>
                 </h6>
               </div>
               <div class="new">
                 <span>
                   New
                 </span>
               </div>
             </a>
           </div>
         </div>

         @endforeach

       </div>




       <div class="btn-box">
         <a href="{{route('index')}}">
           View latest Products
         </a>
       </div>
     </div>

   




   @endsection
