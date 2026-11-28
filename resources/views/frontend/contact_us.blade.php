@extends('frontend.layout.index')
@section("content")
    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2" id="page" style="background-image: url({{getfile($settings['contact_img'])}})">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>contact US</h1>
                        <ul>
                            <li><a href='/'>Home</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li>contact US</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: contact us -->
    <div class="contact-us py-100">
        <div class="container">
            <div class="contact-info-content">
                <div class="row">
                    <div class="col-md-6 col-lg-3">
                        <div class="contact-box">
                            <i class="ar-icons-call"></i>
                            <div class="box">
                                <a class="phone" href="tel:{{$settings['phone']}}">{{$settings['sales']}}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="contact-box">
                            <i class="ar-icons-email"></i>
                            <div class="box">
                                <a class="mail" href="mailto:{{$settings['email']}}">{{$settings['email']}}</a>
                            </div>
                        </div>
                    </div>
                    @foreach($addresses as $address)
                    <div class="col-md-6 col-lg-6">
                        <div class="contact-box">
                            <i class="ar-icons-location"></i>
                            <div class="box">
                                <p>{{$address['address']}}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <!-- :: Map -->
                    <div class="map-box">
                        {!! $settings['map'] !!}
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="add-comments">
                            <form class="inner-add-comments form-contact-2" method="post" action="{{route('post_contact')}}">
                                @csrf
                                <h3 class="title-box">{{$settings['contact_text']}}</h3>
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 inner-add-comments-box">
                                                <input name="name" type="text" id="name"  class="form-control" placeholder="{{__('front.yname')}}">

                                    </div>

                                    <div class="col-lg-6 col-md-6 inner-add-comments-box">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input name="phone" type="tel" id="phone" required="" class="form-control" placeholder="{{__('front.Phone')}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 inner-add-comments-box">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input name="email" id="email" type="email" class="form-control" required="" placeholder="{{__('front.ymail')}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 inner-add-comments-box">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <textarea name="message" rows="4" id="message" class="form-control" required="" placeholder="{{__('front.message')}}"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 inner-add-comments-box last">
                                        <button onclick="save_form($(this),event)"  style="color: #fff;"  class="btn-1 btn-3 submit">{{__('front.contact_form')}} </button>
                                    </div>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection



