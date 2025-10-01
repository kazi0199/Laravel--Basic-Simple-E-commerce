@extends('maindesign')

@section('viewcartproducts')


@if(session('success'))
<div style="margin-bottom: 10px; color: black; background-color: orange; text-align: center;">
    {{session('success')}}
</div>
@endif

<table style="width: 100%; font-family: sans-serif; border: 1px solid skyblue;">
    <thead>
      <tr style="background-color: #f2f2f2">

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Product Title</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Price</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Image</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Action</th>

      </tr>

    </thead>
    <tbody>

        @php
          $price = 0;
        @endphp


      @foreach ($cart as $cart_product)

      <tr>
        <td style="padding: 12px; text-align: center;">{{ $cart_product->product->product_title }}</td>

        <td style="padding: 12px; text-align: center;">${{$cart_product->product->product_price }}</td>

        <td style="padding: 12px; text-align: center; "><img style="height: 80px; width: 130px;" src="products/{{$cart_product->product->product_image }}"></td>

        <td style="padding: 12px; text-align: center;">

          <a class="btn btn-danger" onclick="return confirm('Are you sure to remove this?')" href="{{route('removecartproduct',$cart_product->id)}}">Remove</a>

          {{-- <a style="margin: 5px;" class="btn btn-secondary" onclick="return confirm('Are you sure to update this?')" href="{{route('admin.updateproduct',$product->id)}}">Update</a> --}}

        </td>
      </tr>
     
        @php
          $price = $price + $cart_product->product->product_price;
        @endphp

      @endforeach 

      <tr style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd; background-color: rgb(255, 0, 144);">

        <td style="padding: 12px; text-align: center;">Total Price</td>

        <td style="padding: 12px; text-align: center; background-color: rgb(55, 255, 0);">${{ $price }}</td>

      </tr>

    </tbody>
  </table>

  <br><br><br>

  
@if(session('message'))
<div style="margin-bottom: 10px; color: black; background-color: rgb(59, 169, 234); text-align: center; padding: 15px;">
    {{session('message')}}
</div>
@endif

<br>

  
<form action="{{ route('confirm_order') }}" method="post" style="margin-left: 50px;">

  @csrf

  <input type="text" name="receiver_address" placeholder="Enter your address" required>  <br><br><br>

  <input type="text" name="receiver_phone" placeholder="Enter your phone number" required>  <br><br><br>

  <input class="btn btn-success" type="submit" name="submit" value="Confirm Order">  <br><br><br>
  
</form>



@endsection






