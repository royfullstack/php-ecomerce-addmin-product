@extends('admin.maindashboard')

@section('view_orders')

<table style="width: 100%; border-collapse:collapse; font-family:aria,sans-serif;">
    <thead>
        <tr>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Customer Name</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Address</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Phone</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Product</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Price</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Product image</th>
            <th style="padding: 12px; text-align:left;border-bottom:1px solid #ddd;">Action</th>

        </tr>

    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr style="border-bottom: 1px solid #ddd;">
            <td style="padding: 12px;">{{$order->user->name}}</td>
            <td style="padding: 12px;">{{$order->receiver_address}}</td>
            <td style="padding: 12px;">{{$order->receiver_phone}}</td>
            <td style="padding: 12px;">{{$order->product->product_title}}</td>
            <td style="padding: 12px;">{{$order->product->product_price}}</td>



            <td style="padding: 12px;">
                <img src="{{ asset('products/'.$order->product->product_image) }}" alt="" width="100">

            </td>
            

          
            
         



            <td style="padding: 12px;">

            <form action="" method="POST">
                <select name="" id="">
                    <option value="{{$order->status}}">{{$order->status}}</option>
                    <option value="Delever">Delever</option>
                    <option value="Pending">Pending</option>

                </select>
            </form>
            </td>




        </tr>


        @endforeach
 


    </tbody>

</table>



@endsection