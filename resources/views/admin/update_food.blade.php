<!DOCTYPE html>
<html>
  <head> 
    
    @include('admin.css')

<style>
  
  label
  {
    display: inline-block;
    width: 200px;
    color: white;
  }

  .div_deg
  {
    padding: 10px;
  }

</style>

  </head>
  <body>
    
    @include('admin.header')
    
    @include('admin.sidebar')

<div class="page-content">
  <div class="page-header">
    <div class="container-fluid">


@if (session(('message')))
<div style="color: black; background-color: aqua; margin: 10px;">
  {{session('message')}}
</div>
@endif


<h3>Update Food</h3>

<form action="{{url('edit_food',$food->id)}}" method="post" enctype="multipart/form-data">
  @csrf

  <div class="div_deg">
    <label>Food Title</label>
    <input type="text" name="title" value="{{$food->title}}" required>
  </div>

  <div class="div_deg">
    <label>Food Details</label>
    <textarea name="details">{{$food->details}}</textarea>
  </div>

  <div class="div_deg">
    <label>Price</label>
    <input type="text" name="price" value="{{$food->price}}"  required>
  </div>

  <div class="div_deg">
    <label>Current Image</label>
    <img style="height:100px; width:150px;" src="{{ asset('food_img/'.$food->image) }}">
  </div>

  <div class="div_deg">
    <label>Change Image</label>
    <input type="file" name="image" required>
  </div>

  <div class="div_deg">
    <input type="submit" class="btn btn-secondary" value="Update Food">
  </div>

</form>
    


    </div>
  </div>
</div>
    
    @include('admin.js')

  </body>
</html>









