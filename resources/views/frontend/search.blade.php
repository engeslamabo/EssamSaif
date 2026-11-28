@extends('frontend.layout.index')
@section("content")

    <div class="page-content bg-white">
        <section class="px-3 mr-0" >
@if(count($products)==0)
			<h2 class="text-center my-5">
				
				No Product Found
				<br>
				<br>
				<a class="button button-circle nott fw-normal" href="{{route('ourproduct')}}">Explore Our Products</a>
			</h2>
			
			@endif
							<div class="clearfix" id="lightgallery">
	                            <ul id="" class="gallery mfp-gallery text-center portfolio-bx p-l0 row">
                                @foreach($products as $product)
									<div  class=" wow fadeIn col-md-3" data-wow-duration="2s" data-wow-delay="0.6s">
                                   <div data-category="option_{{$product['category_id']}}" class="dlab-media dlab-img-overlay1 item-content dlab-img-effect portbox1 my-3 ">
                                            <img height="200px" style="padding-right: .5rem;" src="{{getfile($product['image'])}}" alt="{{$product['title']}}"/>
                                            <div class="overlay-bx">
                                                <div class="portinner">
                                                    <h3 class="port-title"><a href="{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}">{{$product['title']}}</a></h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </ul>
						</div>

        </section>
    </div>

@endsection



