<!DOCTYPE html>
<html>
  <head> 
    
    @include('admin.css')

<style>
  table
  {
    border: 1px solid blanchedalmond;
    margin: auto;
    width: 90%;
  }

  th
  {
    color: black;
    font-weight: bold;
    font-size: 16px;
    text-align: center;
    background-color: aqua;
    padding: 10px;
  }

  td
  {
    color: black;
    font-weight: bold;
    text-align: center;
    background-color: aquamarine;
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


<table>
  <tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Food Title</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Image</th>
    <th>Status</th>
    <th>Change Status</th>
  </tr>

  @foreach ($data as $data)
  <tr>
    <td>{{$data->name}}</td>
    <td>{{$data->email}}</td>
    <td>{{$data->phone}}</td>
    <td>{{$data->address}}</td>
    <td>{{$data->title}}</td>
    <td>{{$data->quantity}}</td>
    <td>{{$data->price}}</td>
    <td>
      <img style="height: 80px; width: 120px;" src="{{asset('food_img/'.$data->image)}}">
    </td>
    <td>{{$data->delivery_status}}</td>
    

    <td>
      <a href="{{url('on_the_way',$data->id)}}" class="btn btn-primary">On the way</a>

      <a href="{{url('delivered',$data->id)}}" class="btn btn-secondary">Delivered</a>

      <a href="{{url('canceled',$data->id)}}" class="btn btn-info">Cancel</a>
    </td>
  </tr>
  @endforeach

</table>




    </div>
  </div>
</div>
    
    @include('admin.js')

  </body>
</html>









