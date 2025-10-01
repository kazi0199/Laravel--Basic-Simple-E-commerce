@extends('admin.maindesign')

<base href="/public">
@section('categoryupdate')
    <div class="container-fluid">

      @if(session('success'))
      <div style="margin-bottom: 10px; color: black;  background-color: green; text-align: center;">
        {{session('success')}}
      </div>

        @endif

      <form action="{{ route('admin.postupdatecategory',$category->id) }}" method="post">

        @csrf

        <input type="text" name="category"  value="{{$category->category}}">

        <input type="submit" name="submit" value="Update Category">
        
      </form>

    
    </div>


@endsection


















