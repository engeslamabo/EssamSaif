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
    <!-- :: Services -->
    <section class="services home-2 home-3 py-100-70">
        <div class="container">
            <div class="sec-title home-2">
                <div class="row">
                    <div class="col-lg-5">
                        <h2>Services we offer</h2>
                        <h3>High quality services of multiple Industries</h3>
                    </div>
                    <div class="col-lg-5 d-flex align-items-center">
                        <p class="sec-explain">Gazolin Are A Industry &amp; Manufacturing Services Provider Institutions. Suitable For Factory, Manufacturing, Industry, Engineering, Construction And Any Related Industry Care Field.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="item-box">
                        <span></span>
                        <i class="ar-icons-tank"></i>
                        <div class="content-box">
                            <h4>Petroleum &amp; Gas <br>Energy</h4>
                            <p>Lorem Ipsum is simply text of the printing and typesetting industry. consectetur adipiscing.</p>
                            <a class='more' href='03_services.html'>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="item-box">
                        <span></span>
                        <i class="ar-icons-worker"></i>
                        <div class="content-box">
                            <h4>Constraction of <br>Engineering</h4>
                            <p>Lorem Ipsum is simply text of the printing and typesetting industry. consectetur adipiscing.</p>
                            <a class='more' href='03_services.html'>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="item-box">
                        <span></span>
                        <i class="ar-icons-factory"></i>
                        <div class="content-box">
                            <h4>Basic &amp; Industrial <br>Chemicals</h4>
                            <p>Lorem Ipsum is simply text of the printing and typesetting industry. consectetur adipiscing.</p>
                            <a class='more' href='03_services.html'>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="item-box">
                        <span></span>
                        <i class="ar-icons-factory-machine"></i>
                        <div class="content-box">
                            <h4>Mechanical <br>Engineering</h4>
                            <p>Lorem Ipsum is simply text of the printing and typesetting industry. consectetur adipiscing.</p>
                            <a class='more' href='03_services.html'>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="item-box">
                        <span></span>
                        <i class="ar-icons-conveyor"></i>
                        <div class="content-box">
                            <h4>Automotive <br>Manufacturing</h4>
                            <p>Lorem Ipsum is simply text of the printing and typesetting industry. consectetur adipiscing.</p>
                            <a class='more' href='03_services.html'>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="item-box">
                        <span></span>
                        <i class="ar-icons-conveyor-1"></i>
                        <div class="content-box">
                            <h4>Bridge <br>Constraction</h4>
                            <p>Lorem Ipsum is simply text of the printing and typesetting industry. consectetur adipiscing.</p>
                            <a class='more' href='03_services.html'>Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="page-content bg-white">
        <section class="">
            <div class="clearfix about_image_list" id="lightgallery">
            <div class="client-logo owl-carousel owl-carousel_product owl-none">
                @foreach($categories as $category)
                    <div data-category="abstract" class="item card-container abstract  fadeIn" data-wow-duration="3s" data-wow-delay="0.4s">
                        <div class="dlab-media dlab-img-overlay1 dlab-img-effect portbox1">
                            <img src="{{getfile($category['image'])}}" alt="{{$category['name']}}"/>
                            <div class="overlay-bx">
                                <div class="portinner" style="border-style: solid;padding-top: 5rem;border-color: white;padding-bottom: 5rem;padding-left: 2rem;padding-right: 2rem;"   >
                                    <h3 class="port-title"><a href="{{route('products',[$category['id'],\Illuminate\Support\Str::slug($category['name'])])}}">{{$category['name']}}</a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            </div>




        </section>
    </div>
    <!-- Content END-->
@endsection



