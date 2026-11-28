@extends('frontend.layout.index')
@section("content")

    {{--    <div id="loading-area"></div>--}}

    <!-- Content -->
    <div class="page-content bg-white">
        <section class="">

            <div class="clearfix about_image_list" id="lightgallery">
                <ul id="masonry" class="gallery mfp-gallery text-center portfolio-bx p-l0">
                    <li data-category="abstract" class="card-container col-lg-3 col-md-4 col-sm-6 p-lr0 abstract  fadeIn" data-wow-duration="2s" data-wow-delay="0.2s">
                        <div class="dlab-media dlab-img-overlay1 dlab-img-effect portbox1">
                            <img src="{{getfile($bio['bio_image'])}}" alt="{{$settings['name']}}"/>
                            <div class="overlay-bx">
                                <div class="portinner" style="border-style: solid;padding-top: 5rem;border-color: white;padding-bottom: 5rem;padding-left: 2rem;padding-right: 2rem;"   >
                                    <h3 class="port-title"><a href="{{route('bio')}}">{{__('front.bio')}}</a></h3>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li data-category="food" class="card-container col-lg-3 col-md-4 col-sm-6 p-lr0 food  fadeIn" data-wow-duration="2s" data-wow-delay="0.4s">
                        <div class="dlab-media dlab-img-overlay1 dlab-img-effect portbox1">
                            <img src="{{getfile($settings['story_image'])}}" alt="{{$settings['name']}}"/>
                            <div class="overlay-bx">
                                <div class="portinner" style="border-style: solid;padding-top: 5rem;border-color: white;padding-bottom: 5rem;padding-left: 2rem;padding-right: 2rem;"   >
                                    <h3 class="port-title"><a href="{{route('story')}}">{{__('front.story')}}</a></h3>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li data-category="abstract" class="card-container col-lg-3 col-md-4 col-sm-6 p-lr0 abstract technology  fadeIn" data-wow-duration="2s" data-wow-delay="0.6s">
                        <div class="dlab-media dlab-img-overlay1 dlab-img-effect portbox1">
                            <img src="{{getfile($settings['factory_image'])}}" alt="{{$settings['name']}}"/>
                            <div class="overlay-bx">
                                <div class="portinner" style="border-style: solid;padding-top: 5rem;border-color: white;padding-bottom: 5rem;padding-left: 2rem;padding-right: 2rem;"   >
                                    <h3 class="port-title"><a href="{{route('factory')}}">{{__('front.factory')}}</a></h3>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li data-category="mockup" class="card-container col-lg-3 col-md-4 col-sm-6 p-lr0 food  fadeIn" data-wow-duration="2s" data-wow-delay="0.8s">
                        <div class="dlab-media dlab-img-overlay1 dlab-img-effect portbox1">
                            <img class="h100" src="{{getfile($settings['Portfolio_image'])}}" alt="{{$settings['name']}}"/>
                            <div class="overlay-bx">
                                <div class="portinner" style="border-style: solid;padding-top: 5rem;border-color: white;padding-bottom: 5rem;padding-left: 2rem;padding-right: 2rem;"   >
                                    <h3 class="port-title"><a href="{{route('portfolio')}}">{{__('front.portfolio')}}</a></h3>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

    </div>
    <!-- Content END-->
@endsection



