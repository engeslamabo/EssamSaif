@extends('frontend.layout.index')
@section("content")

    {{--    <div id="loading-area"></div>--}}

    <!-- Content -->
    <div class="page-content bg-white">
        <!-- Slider -->
        <section class="content-inner exhibition-bx" data-content="Career">
            <div class="container">
                <div class="row mt-5 dark min-vh-50 dir_rtl">
                    @foreach($rows as $blog)

                        <div class="col-md-6 col-lg-4 col-sm-4 mb-5">
                            <div class="dlab-card blog-grid">
                                <div class="dlab-media" style="padding-left: 5px;">
                                    <img src="{{getfile($blog['image'])}}" alt="{{$blog['title']}}}">
                                </div>
                                <div class="dlab-info">

                                    <h3 class="dlab-title">
                                        <a href="{{route('show_jobs',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}">{{$blog['title']}}</a>
                                    </h3>
                                    <p>{!!mb_substr(strip_tags($blog['description']),0,100) !!}</p>
                                    <div class="dlab-readmore">
                                        <a href="{{route('show_jobs',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}" class="readmore"><i class="las la-plus"></i>{{__('front.read_more')}}</a>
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



