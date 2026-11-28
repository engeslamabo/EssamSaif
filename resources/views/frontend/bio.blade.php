@extends('frontend.layout.index')
@section("content")
    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2" id="page" style="background-image: url({{getfile($bio['bio_image'])}})" @if(app()->getLocale() == 'ar') style="direction: rtl;" @endif>
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>{{$bio->title}}</h1>
                        <ul>
                            <li><a href='/'>{{__('front.home')}}</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li>{{$bio->title}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- :: About Us -->
	   <section class="about-us py-100" id="start" @if(app()->getLocale() == 'ar') style="direction: rtl;" @endif>
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="about-us-img-box">
                            <div class="img-box" style="background-image: url({{getfile($bio['image'])}})"></div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="about-us-text-box">
                            <div class="sec-title">
                                <h3>{{$bio->title}}</h3>
                                <p class="sec-explain">{!! $bio->description !!}</p>
                            </div>
                                <div class="col-sm-12">
                                    <p class="providing">{{$bio->title_about}}</p>
                                    <p>{!! $bio->about !!}</p>
                                    <div class="img-person">
                                        <img class="img-fluid signature" src="/setting/request_image.webp" alt="Signature">
                                    </div>
                                </div> 
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
	<!-- :: Statistic -->
        <div class="statistic" >
            <div class="container">
                <div class="row">
                    <div class="col-sm-6 col-lg-3">
                        <div class="statistic-item">
                            <i class="ar-icons-conveyor-1"></i>
                            <div class="content">
                                <div class="counter statistic-counter">{{$settings->projects}}</div>
                                <div class="counter-name">{{__('front.Projects')}} </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="statistic-item">
                            <i class="ar-icons-employee"></i>
                            <div class="content">
                                <div class="counter statistic-counter">{{$settings->clients}}</div>
                                <div class="counter-name"> {{__('front.Satisfied')}} </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="statistic-item">
                            <i class=" ar-icons-computer"></i>
                            <div class="content">
                                <div class="counter statistic-counter">{{$settings->users}}</div>
                                <div class="counter-name"> {{__('front.Cosalting')}}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="statistic-item">
                            <i class="ar-icons-architect"></i>
                            <div class="content">
                                <div class="counter statistic-counter">{{$settings->employees}}</div>
                                <div class="counter-name">{{__('front.Employees')}}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    <!-- :: Vision -->
    <section class="about-us home-2 py-100" id="start" @if(app()->getLocale() == 'ar') style="direction: rtl;" @endif>
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="about-us-text-box">
                        <div class="sec-title home-2">
                            <h3>{{__('front.vision')}}</h3>
                            <p class="sec-explain">{!! $bio->vision !!}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="about-us-img-box">

                        <div class="img-box" style="background-image: url({{getfile($bio['image_vision'])}})"></div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- :: Mission -->
    <section class="about-us home-2 py-100" id="start" @if(app()->getLocale() == 'ar') style="direction: rtl;" @endif>
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="about-us-img-box">

                        <div class="img-box" style="background-image: url({{getfile($bio['image_mission'])}})"></div>

                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="about-us-text-box">
                        <div class="sec-title home-2">
                            <h3>{{__('front.mission')}}</h3>
                            <p class="sec-explain">{!! $bio->mission !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- :: Goal -->
    <section class="about-us home-2 py-100" id="start" @if(app()->getLocale() == 'ar') style="direction: rtl;" @endif>
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="about-us-text-box">
                        <div class="sec-title home-2">
                            <h3>{{__('front.goal')}}</h3>
                            <p class="sec-explain">{!! $bio->goal !!}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="about-us-img-box">
                        <div class="img-box" style="background-image: url({{getfile($bio['image_goal'])}})"></div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- :: Team -->
    <section class="team py-100-70" @if(app()->getLocale() == 'ar') style="direction: rtl;" @endif>
        <div class="container">
            <div class="sec-title home-3">
                <div class="row">
                    <div class="col-lg-5">
                        <h3>{{__('front.partners')}}</h3>
                        <h2></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($teams as $team)
                <div class="col-md-4 col-lg-4">
                    <div class="team-box">
                        <div class="img-box">
                            <img class="img-fluid" src="{{getfile($team['image'])}}" alt="{{$team->name}}">
                        </div>
                        <div class="text-box text-center">
                            <h5><a href='#'>{{$team->name}}</a></h5>
                            <span>{{$team->position}}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>



@endsection



