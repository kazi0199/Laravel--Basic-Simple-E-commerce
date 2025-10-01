@extends('admin.maindesign')

@section('viewcategory')

@if(session('message'))
<div style="margin-bottom: 10px; color: black; background-color: orange; text-align: center;">
    {{session('message')}}
</div>

@endif


  <table style="width: 100%; font-family: sans-serif; ">
    <thead>
      <tr style="background-color: #f2f2f2">

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Category ID</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Category Name</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Action</th>

      </tr>
    </thead>
    <tbody>
      @foreach ($category as $category)

      <tr>
        <td style="padding: 12px; text-align: center;">{{ $category->id }}</td>
        <td style="padding: 12px; text-align: center;">{{$category->category }}</td>
        <td style="padding: 12px; text-align: center;">

          <a class="btn btn-danger" onclick="return confirm('Are you sure to delete this?')" href="{{route('admin.categorydelete',$category->id)}}">Delete</a>

          <a style="margin: 5px;" class="btn btn-secondary" onclick="return confirm('Are you sure to update this?')" href="{{route('admin.categoryupdate',$category->id)}}">Update</a>

        </td>
      </tr>
     
      @endforeach 

    </tbody>
  </table>

@endsection