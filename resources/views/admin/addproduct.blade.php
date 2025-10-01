@extends('admin.maindesign')


@section('addproduct')

@if(session('success'))
<div style="margin-bottom: 10px; color: black; background-color: orange; text-align: center;">
    {{session('success')}}
</div>

@endif


    <div class="container-fluid">

      <form action="{{ route('admin.postaddproduct') }}" method="post" enctype="multipart/form-data">

        @csrf

        <input type="text" name="product_title" placeholder="Enter Product Title">
        <br><br>

        <textarea name="product_description">
            Description
        </textarea>
        <br><br>

        <input type="number" name="product_quantity" placeholder="Quantity">
        <br><br>

        <input type="number" name="product_price" placeholder="Price">
        <br><br>

        <input type="file" name="product_image">
        <br><br>        

        <select name="product_category">
          @foreach ($category as $category)
            <option value="{{ $category->category }}">{{ $category->category }}</option>
          @endforeach
        </select>
        <br><br>

        <input type="submit" name="submit" value="Add Category">
        
      </form>

    
    </div>


@endsection


















