@extends('frontend.layout.index')
@section("content")
    <!--Start breadcrumb area-->
    <section class="breadcrumb-area" style="background-image: url({{getfile($settings['story_image'])}});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumbs">
                        <h1>{{__('front.our_products')}}</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End breadcrumb area-->

    <!--Start breadcrumb bottom area-->
    <section class="breadcrumb-bottom-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="left pull-left">
                        <ul>
                            <li><a href="/">{{__('front.home')}}</a></li>
                            <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                            <li class="active">{{__('front.our_products')}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End breadcrumb bottom area-->

    <!--Start shop area-->
    <section class="shop-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="shop-content">
                        <div class="row">
                        @foreach($products as $product)
                            <!--Start single product item-->
                                <div class="col-md-3 col-sm-4 col-xs-12">
                                    <div class="single-product-item">
                                        <div class="img-holder">
                                           <a href="{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}"> <img src="{{getfile($product['image'])}}" alt="{{$product->title}}"></a>
                                            <div class="overlay-style-one">
                                                <div class="box">
                                                    <div class="content">
                                                        <a class="thm-btn bgclr-1" href="{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}">{{__('front.details')}}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="title-holder">
                                            <div class="top clearfix">
                                                <div class="product-titl text-center">
                                                    <a href="{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}">
                                                    <h5>{{$product->title}}</h5>
                                                    </a>
                                                </div>
                                                <div class="review-box pull-right">
                                                    <ul>
                                                        <li><i class="fa fa-star"></i></li>
                                                        <li><i class="fa fa-star"></i></li>
                                                        <li><i class="fa fa-star"></i></li>
                                                        <li><i class="fa fa-star"></i></li>
                                                        <li><i class="fa fa-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="product-value">
                                                <h4>{{$product->price}} {{__('front.curency')}}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End single product item-->
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- :: Services -->
@endsection
<!-- Footer -->
@section("js")

@endsection
