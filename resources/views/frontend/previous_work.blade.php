@extends('frontend.layout.index')
@section("content")
    <!-- :: Breadcrumb Header -->
    <section class="inner-intro bg bg-fixed bg-overlay-black-70" style="background-image:url('{{getfile($settings['story_image'])}}');">
        <div class="container">
            <div class="row intro-title text-center">
                <div class="col-sm-12">
                    <div class="section-title"><h1 class="title text-white">{{__('front.previous')}} </h1></div>
                </div>
                <div class="col-sm-12">
                    <ul class="page-breadcrumb">
                        <li><a href="/"><i class="fa fa-home"></i> {{__('front.home')}}</a> <i class="fa fa-angle-double-right"></i></li>
                        <li><span>{{__('front.previous')}}</span> </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- :: Previous work -->
    <section class="portfolio-page page-section-ptb pb-50">
        <div class="container">
            <div class="row no-gutter">
                <div class="col-sm-12">
                    <div class="popup-gallery columns-4">
                        @foreach($products as $item)
                        <div class="project-info">
                            <img class="img-fluid" src="{{getfile($item['image'])}}" alt="{{$item->title}}">
                            <div class="overlay">
                                <div class="overlay-content">
                                    <h3><a href="{{route('show_products',[$item['id'],\Illuminate\Support\Str::slug($item['title'])])}} ">{{$item->title}}</a></h3><div class="hr"></div>
                                    <a href="{{route('show_products',[$item['id'],\Illuminate\Support\Str::slug($item['title'])])}}" class="button border small animated middle-fill">
                                        <span>{{__('front.details')}}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
<!-- Footer -->
@section("js")

@endsection
