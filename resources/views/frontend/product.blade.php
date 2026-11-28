@extends('frontend.layout.index')
@section("content")

    <!-- :: Breadcrumb Header -->	
@if($row->category_id == 44)
	<section class="breadcrumb-header style-2" id="page" style="background-image: url({{getfile($row['banner'])}})">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="banner">
                        <h1>{{$row['title']}}</h1>
                        <ul>
                            <li><a href='/'>Home</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li><a href='/solutions/44'>Why Choose Us</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li>{{$row['title']}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
<section class="breadcrumb-header style-2" id="page" style="background-image: url({{getfile($row['banner'])}})">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="banner">
                        <h1>{{$row['title']}}</h1>
                        <ul>
                            <li><a href='/'>Home</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li><a href='/solutions/2'> Services we offer </a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li>{{$row['title']}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
    <!-- :: Products Details -->
    <section class="products-details py-100-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="sidebar-shop mr-20">
                        <div class="widget">
                            <div class="widget-title">
                                <h3>Related Software</h3>
                            </div>
                            <div class="news-box">
                                @foreach($products as $product)
                                <div class="news-item">
                                    <img class="img-fluid" src="{{getfile($product['image'])}}" alt="{{$product->title}}">
                                    <div class="item-content">
                                        <a href="{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}" class="title-blog">
                                            <h5>{{$product['title']}}</h5>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="products-details-content">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="img-box">
                                    <img class="img-fluid gallery-item-img" src="{{getfile($row['image'])}}" alt="{{$row['title']}}">
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="text-box">
                                    <h3 class="title-product">{{$row['title']}}</h3>
                                    <p class="item-explain">{!! $row['description'] !!}</p>

                                </div>
							@if(!empty($row['pdf']) || !empty($row['url']))
    <div class="row">

        @if(!empty($row['pdf']))
            <div class="col-md-6 inner-add-comments-box">
                <a class="btn-1 btn-3 submit"
                   href="{{ getfile($row['pdf']) }}"
                   target="_blank">
                    <span><i class="fa fa-file"></i> Download PDF</span>
                </a>
            </div>
        @endif

        @if(!empty($row['url']))
            <div class="col-md-6 inner-add-comments-box">
                <a class="btn-1 btn-3 submit"
                   href="{{ $row['url'] }}">
                    <span><i class="fa fa-download"></i> Download App</span>
                </a>
            </div>
        @endif

    </div>
@endif
                            </div>
                        </div>
                        </div>
                </div>
            </div>
	 
    @if($row->id == 61)

    {{-- Section product 61 only --}}
	@foreach($row['options'] as $index => $option)
<div class="single-services-content-box">
    <div class="row align-items-center">

        @if($index % 2 == 0)
            {{-- Text Left - Image Right --}}
		<div class="row align-items-center" style="background-color: #4e79ac;">
            <div class="col-lg-6" >
                <h2>{{ $option['title'] }}</h2>
                <p>{!! $option['value'] !!}</p>
            </div>

            <div class="col-lg-6" >
                <div class="single-services-img-box">
                    <img class="img-fluid" src="{{ getfile($option['image']) }}" alt="{{ $option['title'] }}">
                </div>
            </div>
		</div>
        @else
            {{-- Image Left - Text Right --}}		
		<div class="row align-items-center" style="background-color: #92422a;">
            <div class="col-lg-6 order-lg-1 order-2">
                <div class="single-services-img-box">
                    <img class="img-fluid" src="{{ getfile($option['image']) }}" alt="{{ $option['title'] }}">
                </div>
            </div>

            <div class="col-lg-6 order-lg-2 order-1">
                <h2 style="color: #fff;">{{ $option['title'] }}</h2>
                <p style="color: #fff;">{!! $option['value'] !!}</p>
            </div>
		</div>
        @endif

    </div>
</div>
@endforeach	
  <!--  <section class="testimonial home-2 py-20">
        <div class="testimonial-carousel owl-carousel owl-theme">
		@foreach($row['options'] as $index => $option)
            <div class="item">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="img-box" style="background-image: url({{getfile($option['image'])}})"></div>
                        </div>
                        <div class="col-lg-7 d-flex align-items-center justify-content-between">
                            <div class="box">								
                                <div class="item-name text-center">
                                    <h2>{{ $option['title'] }}</h2>
                                </div>
                                <i class="ar-icons-right-quote quote"></i>
                                <div class="text-box">
                                    {!! $option['value'] !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		@endforeach
        </div>
    </section>-->

@else

    {{-- Tabs Nav --}}
    <ul class="nav nav-tabs mt-4" id="descriptionTab" role="tablist">
        @foreach($row['options'] as $index => $option)
            @php $tabId = 'tab-' . $index; @endphp
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link {{ $index == 0 ? 'active' : '' }}"
                    id="{{ $tabId }}-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#{{ $tabId }}"
                    type="button"
                    role="tab">
                    {{ $option['title'] }}
                </button>
            </li>
        @endforeach
    </ul>

    {{-- Tabs Content --}}
    <div class="tab-content mt-3" id="descriptionTabContent">
        @foreach($row['options'] as $index => $option)
            @php $tabId = 'tab-' . $index; @endphp
            <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="{{ $tabId }}">
                <h3 class="title-tab">{{ $option['title'] }}</h3>
                <p class="explain">
				<div class="row">
					<div class="col-8">
						{!! $option['value'] !!}
					</div>
					<div class="col-4 single-services-img-box">
	                    <img class="img-fluid" src="{{ getfile($option['image']) }}" alt="{{ $option['title'] }}">
	                </div>
				</div>
				</p>				
            </div>
        @endforeach
    </div>

@endif

            <!-- :: Images -->
                <div class="row">
                    @foreach($row['images'] as $image)
                    <div class="col-md-6 col-lg-4">
                        <div class="team-box">
                            <div class="img-box">
                                <img class="img-fluid" src="{{getfile($image['image'])}}" alt="SECad">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
			<!-- Items -->
			
			<div class="item-comments">
                            <div class=" sec-title">
                                <h3>Terminology Clarification</h3>
                            </div>
							@foreach($row->items as $item)
							    <div class="inner-comments">
							        <div class="comments-box">
							            <div class="img-box">
							                <img class="img-fluid" src="{{ getfile($item->image) }}" alt="{{ $item->title }}">
							            </div>
							            <div class="text-box">
							                <h5>{{ $item->title }}</h5>
							                <p>{{ $item->value }}</p>                                        
							            </div>
							        </div>
							    </div>
							@endforeach
				</div>
				
				  <!-- :: Sponsors -->
			    <div class="sponsors">
			        <div class="container">
			            <div class="sponsors-carousel owl-carousel owl-theme">
			                @foreach($prteners as $partener)
			                <div class="sponsors-box-item">
			                    <img class="img-fluid" src="{{getfile($partener['image'])}}" alt="01 Sponsors">
			                </div>
			                @endforeach
			            </div>
			        </div>
			    </div>
        </div>
    </section>



@endsection


<!-- Content END-->
<div class="modal fade inquiry-modal" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="inquiry-adv">
            <img src="{{getfile($settings['request_image'])}}" alt="{{$settings['name']}}"/>
        </div>
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">{!! $settings['request_title'] !!}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{route('new_request')}}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{$row['id']??0}}">
                    <div class="form-group">
                        <input name="name" id="name" type="text" class="form-control" placeholder="Enter Name">
                    </div>
                    <div class="form-group">
                        <input name="phone"  type="tel" id="phone" class="form-control" placeholder="Enter Phone No.">
                    </div>
                    <div class="form-group">
                        <input name="email" id="email" type="email" class="form-control" placeholder="Enter Email Address">
                    </div>
                    <div class="form-group">
                        <textarea class="form-control"  name="notes" id="notes" placeholder="Write Your Needs"></textarea>
                    </div>
                    <button onclick="save_form($(this),event)" type="button" class="button button-circle nott fw-normal btn-block">SUBMIT</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Footer -->


@section('js')
    <script>

        function show_image(element) {

            $('.show_single_imgae').attr('src', element.attr('src'))
        }
    </script>

@endsection
