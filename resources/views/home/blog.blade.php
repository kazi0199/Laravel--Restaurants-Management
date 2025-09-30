<div id="blog" class="container-fluid bg-dark text-light py-5 text-center wow fadeIn">
    <h2 class="section-title py-5">Oue All Foods</h2>
    <div class="row justify-content-center">
        <div class="col-sm-7 col-md-4 mb-5">
            <ul class="nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                
            </ul>
        </div>
    </div>
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="foods" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="row">

                @foreach ($data as $data)


                <div class="col-md-4">
                    <div class="card bg-transparent border my-3 my-md-0">
                            <img style="height:200px;" src="{{ asset('food_img/'.$data->image) }}">
                        <div class="card-body">
                            <h1 class="text-center mb-4"><a href="#" class="badge badge-primary">{{$data->price}}</a></h1>
                            <h4 class="pt20 pb20">{{$data->title}}</h4>
                            <p class="text-white">{{$data->details}}</p>
                        </div>

    <form action="{{url('add_cart',$data->id)}}" method="post">
        @csrf   

        <input type="number" value="1" name="qty" min="1" required>

        <input type="submit" value="Add to Cart">
    </form>

    <br><br><br>


                    </div>
                </div>
                                
                @endforeach

            </div>
        </div>
    </div>
</div>