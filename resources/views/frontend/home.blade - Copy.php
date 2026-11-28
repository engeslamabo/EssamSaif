@extends('frontend.layout.index')
@section("content")
    <div id="rev_slider_11_1_wrapper" class="rev_slider_wrapper fullwidthbanner-container" data-alias="construction-slider7" data-source="gallery" style="margin:0px auto;background-color:transparent;padding:0px;margin-top:0px;margin-bottom:0px;">
                        <!-- START REVOLUTION SLIDER 5.3.0.2.1 fullwidth mode -->
                        <div id="rev_slider_11_1" class="rev_slider fullwidthabanner" style="display:none;" data-version="5.3.0.2.1">
                            <ul>
                                @foreach($sliders as $slider)
                                <li data-index="rs-31" data-transition="random-static,random-premium,random" data-slotamount="default,default,default,default" data-hideafterloop="0" data-hideslideonmobile="off"  data-randomtransition="on" data-easein="default,default,default,default" data-easeout="default,default,default,default" data-masterspeed="default,default,default,default"  data-thumb="{{getfile($slider['image'])}}"  data-rotate="0,0,0,0"  data-saveperformance="off"  data-title="Slide" data-param1="" data-param2="" data-param3="" data-param4="" data-param5="" data-param6="" data-param7="" data-param8="" data-param9="" data-param10="" data-description="">
                                    <!-- MAIN IMAGE -->
                                    <img src="{{getfile($slider['image'])}}"  alt="{{$slider['text']}}"  data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" class="rev-slidebg" data-no-retina>
                                    <!-- LAYERS -->


                                    <!-- LAYER NR. 2 -->
                                    <div class="tp-caption   tp-resizeme"
                                         id="{{$slider['text']}}"
                                         data-x="970"
                                         data-y="center" data-voffset="-135"
                                         data-width="['auto']"
                                         data-height="['auto']"

                                         data-type="text"
                                         data-responsive_offset="on"

                                         data-frames='[{"delay":1720,"speed":1000,"frame":"0","from":"x:-50px;opacity:0;","to":"o:1;","ease":"Power1.easeOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                                         data-textAlign="['inherit','inherit','inherit','inherit']"
                                         data-paddingtop="[0,0,0,0]"
                                         data-paddingright="[0,0,0,0]"
                                         data-paddingbottom="[0,0,0,0]"
                                         data-paddingleft="[0,0,0,0]"

                                         style="z-index: 6; white-space: nowrap; font-size: 73px; line-height: 73px; font-weight: 900; color: #e74125;font-family:Roboto;text-transform:uppercase;">
                                    </div>

                                    <!-- LAYER NR. 3 -->
                                    <div class="tp-caption  text-yellow tp-resizeme"
                                         id="{{$slider['text']}}"
                                         data-x="970"
                                         data-y="center" data-voffset="-65"
                                         data-width="['auto']"
                                         data-height="['auto']"

                                         data-type="text"
                                         data-responsive_offset="on"

                                         data-frames='[{"delay":2430,"speed":1000,"frame":"0","from":"x:-50px;opacity:0;","to":"o:1;","ease":"Power1.easeOut"},{"delay":"wait","speed":300,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]'
                                         data-textAlign="['inherit','inherit','inherit','inherit']"
                                         data-paddingtop="[0,0,0,0]"
                                         data-paddingright="[0,0,0,0]"
                                         data-paddingbottom="[0,0,0,0]"
                                         data-paddingleft="[0,0,0,0]"

                                         style="z-index: 7; white-space: nowrap; font-size: 73px; line-height: 73px; font-weight: 900;font-family:Roboto; text-transform:uppercase;">{!! $slider['text'] !!}
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                            <div class="tp-bannertimer tp-bottom" style="visibility: hidden !important;"></div>	</div>
                    </div>
    <!-- :: Features -->
    <section class="action-box small yellow-bg">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-md-10 text-start"><h2 class="m-0">{!! $settings->cta !!}</h2></div>
                <div class="col-md-2 text-start text-md-end"><a href="/contact_us" class="button border animated middle-fill"><span>{{__('front.request_now')}}</span></a></div>
            </div>
        </div>
    </section>
    <!-- :: About US -->
    <section class="our-sercive page-section-ptb">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0"><img class="img-fluid" src="{{getfile($settings['home_image'])}}" alt="{{$settings->about_title}}"></div>
                <div class="col-lg-6"><div class="content-block pl-10">
                        <div class="section-title"><h2 class="title">{{$settings->about_title}}</h2></div>
                        <p>{!! $settings->short_description !!}</p>
                        <div class="row mt-30">
                            <div class="col-sm-12 mb-4 mb-sm-0">
                                <div class="feature-box left_bor left_pos ex-small mb-0">
                                    <i class="glyph-icon flaticon-projection-screen-with-bar-chart"></i>
                                    <h3 class="title">{{$settings->title_about}}</h3>
                                    <p>{!! $settings->about !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- :: Services -->
    <section class="about page-section-ptb pb-30">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="title">{{__('front.services')}}</h2>
            </div>
            <div class="row">
            @foreach($teams as $team)
                <div class="col-lg-4 col-md-6">
                    <div class="feature-box left_pos">
                        <i class="glyph-icon"><img class="img-fluid" src="{{getfile($team['image'])}}" alt="{{$team['name']}}" style="max-width: 23%;"></i>
                        <h4 class="title">{{$team['name']}}</h4>
                        <p>{{$team['position']}}</p>
                    </div>
                </div>
            @endforeach
            </div>
        </div>
    </section>
    <!-- Counter -->
    <section class="counter-section page-section-ptb dark-bg bg fixed text-white gradient-overlay" style="background-image:url('{{getfile($settings['home_image'])}}');">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h1 class="title title2">{{ $settings['request_title'] }}</h1>
                    </div>
                    <div class="row mt-60">
                        <div class="col-lg-3 col-md-3 col-sm-6">
                            <div class="counter left_icn">
                                <i class="glyph-icon flaticon-projection-screen-with-bar-chart"></i>
                                <span class="timer" data-to="1520" data-speed="10000"></span>
                                <label>Project</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 mt-2 mt-sm-0">
                            <div class="counter left_icn">
                                <i class="glyph-icon flaticon-management"></i>
                                <span class="timer" data-to="3500" data-speed="10000"></span>
                                <label>Elevator Car</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6">
                            <div class="counter left_icn">
                                <i class="glyph-icon flaticon-trophy"></i>
                                <span class="timer" data-to="900" data-speed="10000"></span>
                                <label>Features</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6">
                            <div class="counter left_icn">
                                <i class="glyph-icon flaticon-like"></i>
                                <span class="timer" data-to="2100" data-speed="10000"></span>
                                <label>Likes</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Products -->
    <section class="page-section-ptb">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="title">{{__('front.our_products')}}</h2>
            </div>
            <div class="row">
                @foreach($categories as $product)
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="team boxed">
                        <div class="team-images"> <img class="img-fluid" src="{{getfile($product['image'])}}" alt="{{$product->name}}"> </div>
                        <div class="team-description">
                            <h4 class="title">
                                <a href="{{ route('one_products', [$product->id, \Illuminate\Support\Str::slug($product->name)]) }}">
                                    {{$product->name}}
                                </a>
                            </h4>
                            <p>{!! \Illuminate\Support\Str::limit(strip_tags($product->description), 100) !!}</p>
                            <a class="button animated right-icn" href="{{ route('workshop', [$product->id, \Illuminate\Support\Str::slug($product->name)]) }}"><span>{{__('front.details')}}<i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- blog -->
    <section class="page-section-ptb">
        <div class="container" style="direction: ltr;">
            <div class="row">
                <div class="col-sm-12"><div class="section-title text-center">
                        <h2 class="title">{{__('front.blog')}}</h2>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="owl-carousel owl-theme" data-nav-arrow="true" data-items="2" data-md-items="2" data-sm-items="2" data-xs-items="1">
                        @foreach($blogs as $blog)
                        <div class="item">
                            <div class="post left_pos clearfix">
                                <div class="post-image clearfix">
                                    <img class="img-fluid w-100" src="{{getfile($blog['image'])}}" alt="{{$blog['title']}}">
                                </div>
                                <div class="post-details">
                                    <div class="post-title"><h4 class="title"><a href="{{route('show_blog',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}">{{$blog['title']}}</a></h4></div>
                                    <div class="post-content"><p>{!!mb_substr(strip_tags($blog['description']),0,100) !!}</p></div>
                                    <a class="button animated right-icn" href="{{route('show_blog',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}"><span>{{__('front.read_more')}}<i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA -->
    <section class="action-box yellow-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <h3 class="text-uppercase">{{$settings['request_news']}}</h3>
                </div>
                <div class="col-md-3 text-start text-md-end mt-2 mt-md-0"><a href="/contact_us" class="button big border animated middle-fill"><span>{{__('front.contact_us')}}</span></a></div>
            </div>
        </div>
    </section>
@endsection
