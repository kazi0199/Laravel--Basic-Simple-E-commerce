@extends('admin.maindesign')


@section('add_category')
    <div class="container-fluid">

      <form action="{{ route('admin.postaddcategory') }}" method="post">

        @csrf

        <input type="text" name="category" placeholder="Enter Category">

        <input type="submit" name="submit" value="Submit Category">
        
      </form>

    
    </div>


@endsection


















