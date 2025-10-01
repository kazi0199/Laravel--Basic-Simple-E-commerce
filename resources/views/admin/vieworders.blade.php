@extends('admin.maindesign')

@section('vieworders')


  <table style="width: 100%; font-family: sans-serif; border: 1px solid skyblue;">
    <thead>
      <tr style="background-color: #f2f2f2">

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Receiver Name</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Address</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Phone</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Product</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Price</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Image</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Action</th>

      </tr>
    </thead>
    <tbody>
      @foreach ($orders as $order)

      <tr>
        <td style="padding: 12px; text-align: center;">{{ $order->user->name }}</td>

        <td style="padding: 12px; text-align: center;">{{ $order->receiver_address }}</td>

        <td style="padding: 12px; text-align: center;">{{ $order->receiver_phone }}</td>

        <td style="padding: 12px; text-align: center;">{{$order->product->product_title }}</td>

        <td style="padding: 12px; text-align: center;">${{ $order->product->product_price }}</td>

        <td style="padding: 12px; text-align: center; "><img style="height: 80px; width: 130px;" src="products/{{$order->product->product_image }}"></td>

        <td style="padding: 12px; text-align: center;">

          <form action="{{ route('admin.change_status',$order->id) }}" method="post">

            @csrf

            <select name="status">
              <option value="{{ $order->status }}">{{ $order->status }}</option>
              <option value="Delivered">Delivered</option>
              <option value="Pending">Pending</option>
            </select>

            <input type="submit" name="submit" class="btn btn-primary" onclick="return confirm('Are you sure?')">

          </form>

        </td>
      </tr>
     
      @endforeach 


    </tbody>
  </table>

  

@endsection


{{-- <a class="btn btn-danger" onclick="return confirm('Are you sure to delete this?')" href="{{route('admin.deleteproduct',$product->id)}}">Delete</a>

          <a style="margin: 5px;" class="btn btn-secondary" onclick="return confirm('Are you sure to update this?')" href="{{route('admin.updateproduct',$product->id)}}">Update</a> --}}
























