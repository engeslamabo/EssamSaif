@extends('frontend.layout.index')
@section("content")
    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2" id="page" style="background-image: url(assets/images/header/02_breadcrumb-header.jpg)">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>Services 3</h1>
                        <ul>
                            <li><a href='index.html'>Home</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li>Services 3</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Provide 3 -->
    <section class="provide-3 py-100">
        <div class="bg-section-2">
            <div class="bg-section-2-left"></div>
            <div class="bg-section-2-right">
                <div class="overlay overlay-4"></div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="text-box">
                        <div class="sec-title home-2">
                            <h3>SEG® Software </h3>
                        </div>
                                <div class="statistic-item">
                                    <div class="counter-name">{!! $factory['about_factory'] !!}</div>
                                </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="img-box" style="background-image: url(assets/images/provide/01_provide-3.jpg)"></div>
                </div>
                <div class="col-lg-4 d-flex align-items-center justify-content-between">
                    <div class="text-box">
                        <div class="sec-title home-2">
                            <p class="sec-explain">Gazolin Are A Industry &amp; Manufacturing Services Provider Institutions. Suitable For Factory, Manufacturing, Industry, Engineering, Construction And Any Related Industry Care Field.</p>
                        </div>
                        <div class="skills">
                            <div class="skill-box">
                                <div class="skill-top">
                                    <span class="name">Best Of Services</span>
                                    <span class="number">98%</span>
                                </div>
                                <div class="skill-line">
                                    <div class="line" data-value="98%"></div>
                                </div>
                            </div>
                            <div class="skill-box">
                                <div class="skill-top">
                                    <span class="name">Leading Technology</span>
                                    <span class="number">85%</span>
                                </div>
                                <div class="skill-line">
                                    <div class="line" data-value="85%"></div>
                                </div>
                            </div>
                            <div class="skill-box">
                                <div class="skill-top">
                                    <span class="name">High Packages</span>
                                    <span class="number">95%</span>
                                </div>
                                <div class="skill-line">
                                    <div class="line" data-value="95%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col d-flex align-items-center justify-content-between">
                                <a class='btn-1 btn-3' href='02_about-us.html'><span>Discover provide More</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="page-content bg-white">
        <section class="content-inner exhibition-bx" data-content="Factory">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 wow fadeIn" data-wow-duration="2s" data-wow-delay="0.2s">
                        <div class="exhibition-carousel owl-carousel owl-none m-b30">
                            @foreach($about_images as $image)
                            <div class="item"><img src="{{getfile($image['image_id'])}}" alt="{{getfile_name($image['image_id'])}}"></div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-6 m-b30">
                        <div class="section-head dir_rtl">
                            <h2 class="title">{{__('front.about_factory')}} </h2>
                            <p>  {!! $factory['about_factory'] !!}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container dir_rtl">
                <div class="section-head">
                    <h4 class="title">{{__('front.creativity_and_manufacturing')}}</h4>
                </div>
                <p >
                    {!! $factory['creativity'] !!}
                </p>
            </div>
            <div class="section-full content-inner-2 wow fadeIn" data-wow-duration="2s" data-wow-delay="0.2s">
                <div class="container-fluid text-center">
                    @if(isset($factory['youtube']))
                        <div style="margin: auto;width: 75%">

                        <iframe src="https://www.youtube.com/embed/{{getvidio_id($factory['youtube'])}}" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen height="400px" width="100%"></iframe>
                        </div>
                    @else
                    <div class="project-carousel owl-btn-center-lr owl-carousel mfp-gallery">
                        @foreach($images as $image)
                        <div class="item">
                            <div class="dlab-box gallery-box-2">
                                <div class="dlab-media dlab-img-overlay1 dlab-img-effect">
                                    <a href="javascript:void(0);">
                                        <img style="height: 250px" src="{{getfile($image['image_id'])}}" alt="{{getfile_name($image['image_id'])}}"> </a>
                                    <div class="overlay-bx">
                                        <span data-exthumbimage="{{getfile($image['image_id'])}}"
                                              data-src="{{getfile($image['image_id'])}}" class="lightimg" title="{{getfile_name($image['image_id'])}}"> <i class="ti-zoom-in icon-bx-xs"></i> </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                        @endif
                </div>
            </div>
        </section>

    </div>

@endsection



