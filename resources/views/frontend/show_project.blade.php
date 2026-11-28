@extends('frontend.layout.index')
@section("content")

    {{--    <div id="loading-area"></div>--}}

    <!-- Content -->
    <div class="page-content bg-white">

        <div class="" id="lightgallery">

            <div class=" row list_image mfp-gallery" style="padding: 0">
                <div class=" wow fadeIn col-md-3" data-wow-duration="2s" data-wow-delay="0.6s">
                    <div class="dlab-box gallery-box-2 my-3 ">
                        <div class="dlab-media dlab-img-overlay1 dlab-img-effect gallery-box">
                            <a href="javascript:void(0);"> <img src="{{getfile($row['image'])}}" alt="{{$row['title']}}"> </a>
                            <div class="overlay-bx">
                                <span data-exthumbimage="{{getfile($row['image'])}}" data-src="{{getfile($row['image'])}}" class="lightimg" title="{{$row['description']}}"> <i class="ti-zoom-in icon-bx-xs"></i> </span>
                            </div>
                        </div>
                    </div>
                </div>
                @foreach($row['images'] as $image)
                    <div class=" wow fadeIn col-md-3" data-wow-duration="2s" data-wow-delay="0.6s">
                        <div class="dlab-box gallery-box-2 my-3 ">
                            <div class="dlab-media dlab-img-overlay1 dlab-img-effect gallery-box">
                                <a href="javascript:void(0);"> <img src="{{getfile($image['image'])}}" alt="{{$row['title']}}"> </a>
                                <div class="overlay-bx">
                                    <span data-exthumbimage="{{getfile($image['image'])}}" data-src="{{getfile($image['image'])}}" class="lightimg" title="{{$row['description']}}"> <i class="ti-zoom-in icon-bx-xs"></i> </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>

    </div>
    <!-- Content END-->
@endsection








