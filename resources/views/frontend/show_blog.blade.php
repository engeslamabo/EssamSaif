@extends('frontend.layout.index')
@section("content")

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2" id="page" style="background-image: url({{getfile($row['image'])}})">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>{{$row['title']}}</h1>
                        <ul>
                            <li><a href='/'>Home</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li><a href='/blogs'>Blog</a></li>
                            <li><i class="fas fa-angle-right"></i></li>
                            <li>{{$row['title']}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Single Blog -->
    <div class="single-blog-page py-100-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="blog-item">
                        <div class="img-box">
                            <a class='open-post' href='#'>
                                <img class="img-fluid" src="{{getfile($row['image'])}}" alt="{{$row['title']}}">
                            </a>
                        </div>
                        <div class="text-box">
                            <h5>{{$row['title']}}</h5>
                            <p>{!! $row['description'] !!}</p>

                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="sidebar-blog ml-20">
                        <div class="widget">
                            <div class="widget-title">
                                <h3>Follow Us</h3>
                            </div>
                            <div class="widget-body">
                                <div class="follow">
                                    <ul class="icon">
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-dribbble"></i></a></li>
                                        <li><a href="#"><i class="fab fa-behance"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="widget">
                            <div class="widget-title">
                                <h3>Other Blogs:</h3>
                            </div>
                            <div class="news-box">
                                @foreach($relateds as $blog)
                                <div class="news-item">
                                    <img class="img-fluid" src="{{getfile($blog['image'])}}" alt="{{$blog['title']}}}">
                                    <div class="item-content">
                                        <a href="{{route('show_blog',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}" class="title-blog">
                                            <h5>{{$blog['title']}}</h5>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Content END-->
@endsection



