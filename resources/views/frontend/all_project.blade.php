@extends('frontend.layout.index')
@section("content")



    <div class="page-content bg-white">
        <section class="px-3 mr-0" >

            <div class="row">
                <div class="col-lg-2 col-md-4 col-sm-12" style="margin-right: 0 !important;padding-right: 0 !important; background-color: #efefef;">
                    <aside class="sticky-top side_fixed " style="">

                        <div class="list-group  side_category bg-gray">

 						<h2 class="text-center my-2"> {{__('front.projects')}} </h2>
                            <div class="">
                                <div data-filter="" onclick="filter_section($(this))" class="item_side active  filter-button">
                                    @if(app()->getLocale()=='ar')
                                        <i class="fa fa-chevron-left"></i>
                                    @else
                                        <i class="fa fa-chevron-right"></i>
                                    @endif
                                    {{__('front.all')}}
                                </div>
                              
                                @foreach($projects as $key=>$project)
                                    <div data-filter="option_{{$project['id']}}" onclick="filter_section($(this))"
										 class="item_side   filter-button ">
                                        <i class="fa fa-chevron-right"></i>
                                        {{$project['title']}}
                                    </div>
                                @endforeach



                            </div>


                        </div>

                    </aside>
                </div>
                <div class="col-lg-10 col-lg-8 col-sm-12">
                    <section class="" data-content="Projects">
                        <div class="clearfix" id="lightgallery">
                            <ul id="" class="gallery mfp-gallery text-center portfolio-bx p-l0 row">
                                @foreach($projects as $product)
                                    @foreach($product['images'] as $image)
   										<div  class=" wow fadeIn col-md-3" data-wow-duration="2s" data-wow-delay="0.6s">
                                            <div data-category="option_{{$image['project_id']}}" class="dlab-box gallery-box-2 my-3 item-content ">
                                                <div class="dlab-media dlab-img-overlay1 dlab-img-effect gallery-box">
                                                    <a href="{{route('show_project',[$product['id'],$product['name']])}}"> <img  style="height: 175px;" class="image_{{$product['id']}}" src="{{getfile($image['image'])}}" alt="{{getfile_name($image['image'])}}"> </a>
                                                    <div class="overlay-bx hide_box" >
                                                        <span data-exthumbimage="{{getfile($image['image'])}}" data-src="{{getfile($image['image'])}}" class="lightimg" title="{{$product['description']}}"> <i class="ti-zoom-in icon-bx-xs"></i> </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @endforeach
                            </ul>
                        </div>
                    </section>
                </div>
            </div>

        </section>
    </div>


@endsection


@section("js")

    <script>
       
    </script>
@endsection
