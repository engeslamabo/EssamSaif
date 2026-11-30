<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">


    <title>{{$settings['name']}} | {{$title??''}}</title>
    <!-- Meta tag Keywords -->

    <link rel="shortcut icon" href="{{getfile($row['image']??$settings['icon'])}}" type="image/x-icon">
    <meta property="og:title" content="{{$settings['name']}}| {{$title??''}}" />
    <meta property="og:image" content="{{getfile($row['image']??$settings['icon'])}}" />
    <meta name="description" content= "{{$description??$settings['short_description']}}">
    <meta name="keywords" content="
@foreach($settings['keywords'] as $key=> $keywords)
    @if($key>0) , @endif {{$keywords['tag']}}
    @endforeach
        ,
        {{$tages??''}}

        " />

    <!-- :: Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&amp;family=Heebo:wght@400;500;600;700&amp;display=swap">

    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/bootstrap.min.css">
    <link rel="icon" type="image/png" href="{{getfile($settings['logo'])}}">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/fonts/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/fonts/flaticon/style.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/animate.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/lity.min.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/nice-select.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/style.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/assets/css/responsive.css">
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    @if(app()->getLocale()=='ar')
        <link rel="stylesheet" href="{{my_asset('frontend/style_ar/')}}/style_ar.css">
    @endif

</head>
<!-- header -->
<body>


<!-- :: All Navbar -->
<header class="all-navbar home-2">

    <!-- :: Top Navbar -->
    <div class="top-navbar">
        <div class="container">
            <div class="content-box d-flex align-items-center justify-content-between">
                <ul class="website-info">
                    <li>
                        <i class="far fa-envelope"></i>
                        <a href="mailto:{{$settings['email']}}">{{$settings['email']}}</a>
                    </li>
					<li>
                        <i class="fa fa-phone"></i>
                        {{$settings['whatsapp']}}
                    </li>
                    <li>
                        <i class="ar-icons-call"></i>
                        {{$settings['phone']}}
                    </li>
                </ul>
                <ul class="website-icon-social">
                    @if(isset($settings['facebook']))
                        <li><a href="{{$settings['facebook']}}"><i class="fab fa-facebook-f"></i></a></li>
                    @endif
                    @if(isset($settings['linkein']))
                        <li><a href="{{$settings['linkein']}}"><i class="fab fa-linkedin-in"></i></a></li>
                    @endif
                    @if(isset($settings['youtube']))
                        <li><a href="{{$settings['youtube']}}"><i class="fab fa-youtube"></i></a></li>
                    @endif
                    @if(isset($settings['instgram']))
                        <li><a href="{{$settings['instgram']}}"><i class="fab fa-instgram"></i></a></li>
                    @endif
                    @if(isset($settings['twitter']))
                        <li><a href="{{$settings['twitter']}}"><i class="fab fa-youtube"></i></a></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <!-- :: Navbar -->
    <nav class="nav-bar" @if(app()->getLocale() == 'ar') style="direction: rtl;" @endif>
        <div class="container">
            <div class="content-box d-flex align-items-center justify-content-between">
                <div class="logo">
                    <a class='logo-nav' href='/'>
                        <img class="img-fluid one" src="{{getfile($settings['logo'])}}" alt="{{$settings['name']}} logo">
                        <img class="img-fluid two" src="{{getfile($settings['logo'])}}" alt="{{$settings['name']}} Logo">
                    </a>
                    <a href="#open-nav-bar-menu" class="open-nav-bar">
                        <span></span>
                        <span></span>
                        <span></span>
                    </a>
                </div>
                <div class="nav-bar-links" id="open-nav-bar-menu">
                    <ul class="level-1">
                        <li class="item-level-1 "><a href="/" class="link-level-1 {{in_array(\Request::route()->getName(),["home"])?"color-active":""}}">{{__('front.home')}}</a></li>
                        <li class="item-level-1"><a href="/bio" class="link-level-1 {{in_array(\Request::route()->getName(),["about"])?"color-active":""}}">{{__('front.bio')}}</a></li>
                        <li class="item-level-1 "><a href="/solutions/2/Services" class="link-level-1 {{in_array(\Request::route()->getName(),["ourproduct"])?"color-active":""}}">{{__('front.Services')}}</a></li>
                        <li class="item-level-1">
                            <a href="{{ route('case_studies') }}" class="link-level-1 {{ in_array(\Request::route()->getName(), ['case_studies', 'case_studies.show']) ? 'color-active' : '' }}">
                                {{ __('front.case') }}
                            </a>
                        </li>
                        <li class="item-level-1">
                            <a href="{{ route('industries') }}" class="link-level-1 {{ in_array(\Request::route()->getName(), ['industries', 'industries.show']) ? 'color-active' : '' }}">
                                {{ __('front.industries') }}
                            </a>
                        </li>
                        <li class="item-level-1">
                            <a href="{{ route('all_jobs') }}" class="link-level-1 {{ in_array(\Request::route()->getName(), ['all_jobs', 'show_jobs']) ? 'color-active' : '' }}">
                                {{ __('front.Carrer') }}
                            </a>
                        </li>
                        <li class="item-level-1 "><a href="{{route('all_blog')}}" class="link-level-1 {{in_array(\Request::route()->getName(),["all_blog"])?"color-active":""}}">{{__('front.blog')}}</a></li>
                        <li class="item-level-1">
                            <a href="{{ route('contact_us') }}" class="link-level-1 {{ in_array(\Request::route()->getName(), ['contact_us']) ? 'color-active' : '' }}">
                                {{ __('front.contact_us') }}
                            </a>
                        </li>
                        <li></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

