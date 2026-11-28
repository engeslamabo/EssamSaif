@extends('frontend.layout.index')
@section("content")
    <!-- :: Breadcrumb Header -->
    @if($row->id == 44)
    <section class="breadcrumb-header style-2" id="page"
             style="background-image: url({{ getfile($settings['factory_image']) }})">

        <div class="overlay"></div>

        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>Why Leaders Choose Our Consulting Services?</h1>
                        <ul>
                            <li><a href='/'>Home</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li>Why Choose Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </section>
@else
    <section class="breadcrumb-header style-2" id="page"
             style="background-image: url({{ getfile($settings['Portfolio_image']) }})">

        <div class="overlay"></div>

        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>Elite Consulting Services</h1>
                        <ul>
                            <li><a href='/'>Home</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li> Services we offer </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endif
    <!-- :: Services -->
    <section class="services home-2 home-3 py-100-70">
        <div class="container">
            <div class="row">
                @foreach($products as $product)
                <div class="col-md-6 col-lg-4">
					<div class="blog-item">
                            <div class="img-box">
                                <a class='open-post' href='{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}'>
                                    <img class="img-fluid" src="{{getfile($product['image'])}}" alt="{{$product->title}}">
                                </a>
                            </div>
                            <div class="text-box">
                                <a class='title-blog' href='{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}'>
                                    <h5>{{$product->title}}</h5>
                                </a>
                                <p>{!!mb_substr(strip_tags($product['description']),0,100) !!}</p>
                                <a class='btn-1 btn-3 link' href='{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}'><span>Read More</span></a>
                            </div>
                        </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection

<!-- Footer -->
@section("js")

@endsection
