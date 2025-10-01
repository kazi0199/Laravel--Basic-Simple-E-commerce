@extends('admin.maindesign')

@section('viewproduct')

@if(session('message'))
<div style="margin-bottom: 10px; color: black; background-color: orange; text-align: center;">
    {{session('message')}}
</div>

@endif

<div class="search-panel">
  <form action="{{ route('admin.searchproduct') }}" method="post">

    @csrf

  <div class="form-group">
    <input type="text" name="search" placeholder="What are you searching for...">
    <button type="submit" class="submit">Search</button>
  </div>
  </form>
</div>


  <table style="width: 100%; font-family: sans-serif; border: 1px solid skyblue;">
    <thead>
      <tr style="background-color: #f2f2f2">

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Product Title</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Description</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Quantity</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Price</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Image</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Category</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Action</th>

      </tr>
    </thead>
    <tbody>
      @foreach ($products as $product)

      <tr>
        <td style="padding: 12px; text-align: center;">{{ $product->product_title }}</td>

        <td style="padding: 12px; text-align: center;">{{ Str::limit($product->product_description,50) }}</td>

        <td style="padding: 12px; text-align: center;">{{$product->product_quantity }}</td>

        <td style="padding: 12px; text-align: center;">${{$product->product_price }}</td>

        <td style="padding: 12px; text-align: center; "><img style="height: 80px; width: 130px;" src="products/{{$product->product_image }}"></td>

        <td style="padding: 12px; text-align: center;">{{$product->product_category }}</td>

        <td style="padding: 12px; text-align: center;">

          <a class="btn btn-danger" onclick="return confirm('Are you sure to delete this?')" href="{{route('admin.deleteproduct',$product->id)}}">Delete</a>

          <a style="margin: 5px;" class="btn btn-secondary" onclick="return confirm('Are you sure to update this?')" href="{{route('admin.updateproduct',$product->id)}}">Update</a>

        </td>
      </tr>
     
      @endforeach 

      {{ $products->links() }}

    </tbody>
  </table>

@endsection