@extends('frontend.layout.index')
@section("content")
    <!--=================================     banner -->
    <section class="inner-intro bg bg-fixed bg-overlay-black-70" style="background-image:url('{{getfile($bio['bio_image'])}}');">
        <div class="container">
            <div class="row intro-title text-center">
                <div class="col-sm-12">
                    <div class="section-title"><h1 class="title text-white">Our Services </h1></div>
                </div>
                <div class="col-sm-12">
                    <ul class="page-breadcrumb">
                        <li><a href="/"><i class="fa fa-home"></i> Home</a> <i class="fa fa-angle-double-right"></i></li>
                        <li><span>Our Services </span> </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!--=================================     Page Section -->

    <section class="content-box3 page-section-ptb">
        <div class="container">
            <div class="row">
                @foreach($teams as $team)
                <div class="col-md-4">
                    <div class="about mb-3 mb-md-0">
                        <div class="about-image clearfix"><img class="img-fluid" src="{{getfile($team['image'])}}" alt="{{$team->name}}"></div>
                        <div class="about-details">
                            <h4 class="title">{{$team->name}}</h4>
                            <div class="about-des">{!! $team->position !!}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection



