<!DOCTYPE html>
<html>
  <head> 
    
    @include('admin.css')

  <style>
    table
    {
        border: 1px solid skyblue;
        margin: auto;
        width: 800px;
    }

    th
    {
        background: skyblue;
        color: white;
        margin: 10px;
        padding: 10px;
    }
    td
    {
        color: white;
        padding: 15px;
    }

  </style>

  </head>
  <body>
    
    @include('admin.header')
    
    @include('admin.sidebar')

<div class="page-content">
  <div class="page-header">
    <div class="container-fluid">

@if (session('success'))
<div style="color: black; background-color: aquamarine; margin: 10px; padding: 10px;">
  {{session('success')}}
</div>
@endif

  <h1>All Food</h1>

<div>
  <table>

    <tr>
      <th>Phone</th>
      <th>Guest</th>
      <th>Time</th>
      <th>Date</th>

    </tr>

    @foreach ($data as $data)
      <tr>
        <td>{{$data->phone}}</td>
        <td>{{$data->guest}}</td>
        <td>{{$data->time}}</td>
        <td>{{$data->date}}</td>

        {{-- <td>
          <a class="btn btn-danger" onclick="return confirm('Are you sure to delete this food?')" href="{{url('delete_food',$data->id)}}">Delete</a>
        </td>

        <td>
          <a class="btn btn-secondary" onclick="return confirm('Are you sure to edit this food?')" href="{{url('update_food',$data->id)}}">Update</a>
        </td> --}}
        
      </tr>
    @endforeach


  </table>
</div>



    </div>
  </div>
</div>
    
    @include('admin.js')

  </body>
</html>









