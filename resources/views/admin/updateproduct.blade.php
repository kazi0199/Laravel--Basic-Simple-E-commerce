@extends('admin.maindesign')

<base href="/public">
@section('addproduct')



@if(session('success'))
<div style="margin-bottom: 10px; color: black; background-color: rgb(211, 49, 211); text-align: center;">
    {{session('success')}}
</div>

@endif


    <div class="container-fluid" style="margin-left: 400px;">

      <form action="{{ route('admin.postupdateproduct',$product->id) }}" method="post" enctype="multipart/form-data">

        @csrf

        <input type="text" name="product_title" value="{{ $product->product_title }}">
        <br><br>

        <textarea name="product_description">
            {{ $product->product_description }}
        </textarea>
        <br><br>

        <input type="number" name="product_quantity" value="{{ $product->product_quantity }}">
        <br><br>

        <input type="number" name="product_price" value="{{ $product->product_price }}">
        <br><br>

        <img src="products/{{ $product->product_image }}" style="height: 80px; width: 120px;">

        <label for="">Old Image</label>
        <input type="file" name="product_image" value="{{ $product->product_image }}">
        <br><br>        

        <label for="">Old Category</label>
        <select name="product_category">
            <option value="{{ $product->product_category }}">
                {{ $product->product_category }}
            </option>
          @foreach ($category as $category)
            <option value="{{ $category->category }}">{{ $category->category }}</option>
          @endforeach
        </select>
        <br><br>

        <input type="submit" name="submit" value="Add Category">
        
      </form>

    
    </div>


@endsection


















