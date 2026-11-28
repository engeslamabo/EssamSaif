@extends('frontend.layout.index')
@section("content")
    <section class="breadcrumb-header style-2" id="page" style="background-image: url({{ getfile($settings['blog_img']) }})">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>Our Blog </h1>
                        <ul>
                            <li><a href='\'>Home</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li>Our Blog </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Blog -->
    <section class="blog py-100-70">
        <div class="container">
    <div class="row">
        @foreach($blogs as $blog)
            <div class="col-md-6 col-lg-4">
                <div class="blog-item">
                    <div class="img-box">
                        <a class='open-post' href='{{route('show_blog',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}'>
                            <img class="img-fluid" src="{{getfile($blog['image'])}}" alt="{{$blog->title}}">
                        </a>
                    </div>
                    <div class="text-box">
                        <a class='title-blog' href='{{route('show_blog',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}'>
                            <h5>{{$blog->title}}</h5>
                        </a>
                        <p>{!!mb_substr(strip_tags($blog['description']),0,100) !!}</p>
                        <a class='btn-1 btn-3 link' href='{{route('show_blog',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}'><span>Read More</span></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
        </div>
    </section>
    <!-- Content END-->
@endsection



