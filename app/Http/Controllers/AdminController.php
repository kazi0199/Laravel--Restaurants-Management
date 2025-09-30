<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

use App\Models\Food;

use App\Models\Order;

class AdminController extends Controller
{
    public function add_food()
    {
        return view('admin.add_food');
    }

    public function upload_food(Request $request)
    {
        $data = new Food;

        $data->title = $request->title ;

        $data->details = $request->details ;

        $data->price = $request->price ;


        $image = $request->image;

        $filename = time().'.'.$image->getClientOriginalExtension();

        $request->image->move('food_img',$filename);

        $data->image = $filename;

        $data->save();

        return redirect()->back()->with('message','Food item added successfully');
    }

    public function view_food()
    {
        $data = Food::all();

        return view('admin.show_food',compact('data'));
    }

    public function delete_food($id)
    {
        $data = Food::find($id);

        $data->delete();

        return redirect()->back()->with('success','Food item deleted successfully');
    }

    public function update_food($id)
    {
        $food = Food::find($id);

        return view('admin.update_food',compact('food'));
    }

    public function edit_food(Request $request, $id)
    {
        $data = Food::find($id);

        $data->title = $request->title ;

        $data->details = $request->details ;

        $data->price = $request->price ;


        $image = $request->image;

        if($image)
        {
            $filename = time().'.'.$image->getClientOriginalExtension();

        $request->image->move('food_img',$filename);

        $data->image = $filename;
        }

    
        $data->save();

        return redirect('view_food')->with('message','Food item Updated successfully');
    }

    public function orders()
    {
        $data = Order::all();

        return view('admin.order',compact('data'));
    }

    public function on_the_way($id)
    {
        $data = Order::find($id);

        $data->delivery_status = "On the Way";

        $data->save();

        return redirect()->back();
    }

    public function delivered($id)
    {
        $data = Order::find($id);

        $data->delivery_status = "Delivered";

        $data->save();

        return redirect()->back();
    }

    public function canceled($id)
    {
        $data = Order::find($id);

        $data->delivery_status = "Canceled";

        $data->save();

        return redirect()->back();
    }

    public function book_table(Request $request)
    {
        $data = new Book();

        $data->phone = $request->phone ; 

        $data->guest = $request->guest ; 

        $data->time = $request->time ; 

        $data->date = $request->date ; 

        $data->save();

        return redirect()->back()->with('success','Room booked successfully.');
    }

    public function reservations()
    {
        $data = Book::all();

        return view('admin.reservation',compact('data'));
    }


}
