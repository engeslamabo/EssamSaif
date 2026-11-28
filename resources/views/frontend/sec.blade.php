@extends('frontend.layout.index')
@section("content")

    <div class="page-content bg-white">
        <section class="content-inner" data-content="Our STORY">
            <div class="container">
                <div class="col-md-12 section-head text-center">
                    <div class="animation-jet">
                        <img src="{{my_asset('/')}}images/idea.png" alt="{{$settings['name']}}">
                    </div>
                    <h4 class="title">{{__('front.ideas_come_truth')}} </h4>
                </div>
                <div class="row">
                    @foreach($stories as $key=>$story)
                    <div class="col-md-12 wow {{$key%2==0?'fadeInRight':'fadeInLeft'}} " data-wow-duration="2s" data-wow-delay="0.2s">
                        <div class="history-box {{$key%2==0?'right':'left'}}">
                            <div class="history-details">
                                <div class="history-head">
                                    <h2 class="dir_rtl">{{$story['year']}}</h2>
                                    <h3 class="dir_rtl">{{$story['title']}}</h3>
                                </div>
                                <p class="dir_rtl">{{$story['description']}} </p>
                            </div>
                            <div class="history-media">
                                <img src="{{getfile($story['image'])}}" alt="{{$story['title']}}">
                            </div>
                        </div>
                    </div>

                    @endforeach
                </div>
                <div class="col-md-12 section-head text-center">
                    <div class="animation-jet">
                        <img src="{{my_asset('/')}}images/achive.png" alt="{{$settings['name']}}">
                    </div>
                    <h4 class="title">{{__('front.end_more_is_coming')}}  </h4>
                </div>
            </div>
        </section>
    </div>
@endsection



