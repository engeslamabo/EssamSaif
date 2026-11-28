@extends('frontend.layout.index')
@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
    @endphp

    <!-- :: Hero / Provide Section -->
    <section class="provide-3 py-100" id="page" style="{{ $dirStyle }}">
        <div class="bg-section-2">
            <div class="bg-section-2-left"></div>
            <div class="bg-section-2-right"></div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="text-box">
                        <div class="sec-title home-2">
                            <h3>{{ $settings->about_title2 }}</h3>
                            <p>{!! $settings->about_sub !!}</p>
                        </div>
                        <div class="row">
                            <div class="col d-flex align-items-center justify-content-between">
                                <a class="btn-1 btn-3" href="{{ route('contact_us') }}">
                                    <span>{{ $isAr ? 'احجز استشارة' : 'Book Appointment' }}</span>
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="statistic-item">
                                    <div class="counter statistic-counter">{{ $settings->block1_c }}</div>
                                    <div class="counter-name">{{ $settings->block1_t }}</div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="statistic-item">
                                    <div class="counter statistic-counter">{{ $settings->block2_c }}</div>
                                    <div class="counter-name">{{ $settings->block2_t }}</div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="statistic-item">
                                    <div class="counter statistic-counter">{{ $settings->block3_c }}</div>
                                    <div class="counter-name">{{ $settings->block3_t }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="img-box" style="background-image: url({{ getfile($settings['background_image']) }})"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Partners / Sponsors -->
    @if(!empty($prteners) && count($prteners) > 0)
        <div class="sponsors">
            <div class="container">
                <div class="sponsors-carousel owl-carousel owl-theme">
                    @foreach($prteners as $partener)
                        <div class="sponsors-box-item">
                            <img class="img-fluid" src="{{ getfile($partener['image']) }}" alt="Partner">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- :: About US -->
    <section class="about-us py-100" id="start" style="{{ $dirStyle }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="about-us-text-box">
                        <div class="sec-title">
                            <h3>{{ $settings->about_title }}</h3>
                            <p class="providing">{!! $settings->about !!}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="about-us-img-box">
                        <div class="img-box" style="background-image: url({{ getfile($settings['home_image']) }})"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Services -->
    <section class="services" style="{{ $dirStyle }}">
        <div class="bg-section">
            <div class="overlay overlay-2"></div>
        </div>
        <div class="container">
            <div class="sec-title">
                <div class="row">
                    <div class="col-lg-5">
                        <h2>{{ $isAr ? 'الخدمات التي نقدمها' : 'Services We Offer' }}</h2>
                        <h3>{{ $settings->wwh }}</h3>
                    </div>
                    <div class="col-lg-6 d-flex align-items-center">
                        <p class="sec-explain">{{ $settings->wwhc }}</p>
                    </div>
                </div>
            </div>
            <div class="services-carousel owl-carousel owl-theme">
                @foreach($products as $product)
                    <div class="services-carousel-item">
                        <img style="width: 3rem;" class="img-fluid" src="{{ getfile($product['image']) }}" alt="{{ $product->title }}">
                        <h4>{{ $product->title }}</h4>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($product->description), 115) }}</p>
                        <a class="btn-1 btn-3 open-link" href="{{ route('show_products', [$product['id'], \Illuminate\Support\Str::slug($product['title'])]) }}">
                            <span>{{ __('front.read_more') }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- :: Why Choose Us -->
    <section class="services home-2 home-3 py-100-70" style="{{ $dirStyle }}">
        <div class="container">
            <div class="sec-title home-2">
                <div class="row">
                    <div class="col-lg-5">
                        <h3>{{ $isAr ? 'لماذا تختارنا' : 'Why Choose Us' }}</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($why as $item)
                    <div class="col-md-6 col-lg-4 {{ $loop->count == 4 && $loop->last ? 'offset-lg-4' : '' }}">
                        <div class="item-box">
                            <span></span>
                            <i><img style="width: 5rem;" src="{{ getfile($item['image']) }}" alt="{{ $item->title }}"></i>
                            <div class="content-box">
                                <h4>{{ $item->title }}</h4>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 100) }}</p>
                                <a class="more" href="{{ route('show_products', [$item['id'], \Illuminate\Support\Str::slug($item['title'])]) }}">
                                    {{ __('front.read_more') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- :: How It Works -->
    <section class="how-it-work py-100-70" style="{{ $dirStyle }}">
        <div class="container">
            <div class="sec-title home-2">
                <div class="row">
                    <div class="col-lg-5">
                        <h2>{{ $isAr ? 'خطوات واضحة' : 'Clear Methodology' }}</h2>
                        <h3>{{ $isAr ? 'كيف نعمل مع عملائنا' : 'See How It Works' }}</h3>
                    </div>
                    <div class="col-lg-6 d-flex align-items-center">
                        <p class="sec-explain">
                            {{ $isAr
                                ? 'نتبع منهجية استشارية دقيقة تبدأ بتشخيص الواقع المالي والإداري لشركتك، مروراً بتصميم الاستراتيجيات القابلة للتنفيذ، وصولاً إلى تحقيق نمو مستدام.'
                                : 'We follow a structured consulting methodology starting with comprehensive financial and operational diagnostics, designing actionable strategies, and driving sustainable corporate growth.' }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($howitworks as $work)
                    <div class="col-md-6 col-lg-3">
                        <div class="work-item">
                            <i class="icon"><img style="width: 5rem;" src="{{ getfile($work['image']) }}" alt="{{ $work->title }}"></i>
                            <span></span>
                            <h4>{{ $work->title }}</h4>
                            <p>{{ $work->desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- :: Testimonials -->
    @if(!empty($testimonials) && count($testimonials) > 0)
        <section class="testimonial py-100" style="{{ $dirStyle }}">
            <div class="container">
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="testimonial-carousel owl-carousel owl-theme">
                            @foreach($testimonials as $testimonial)
                                <div class="item-box">
                                    <div class="text-box">{!! $testimonial->testimonial !!}</div>
                                    <div class="item-name text-center">
                                        <i class="ar-icons-right-quote"></i>
                                        <h5>{{ $testimonial->name }}</h5>
                                        <span>{{ $testimonial->position }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- :: Latest Blog -->
    @if(!empty($blogs) && count($blogs) > 0)
        <section class="blog py-100-20" style="{{ $dirStyle }}">
            <div class="container">
                <div class="sec-title home-3">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3>{{ $isAr ? 'أحدث المقالات والرؤى' : 'Latest Insights & Blog' }}</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach($blogs as $blog)
                        <div class="col-md-6 col-lg-4">
                            <div class="blog-item">
                                <div class="img-box">
                                    <a class="open-post" href="{{ route('show_blog', [$blog['id'], \Illuminate\Support\Str::slug($blog['title'])]) }}">
                                        <img class="img-fluid" src="{{ getfile($blog['image']) }}" alt="{{ $blog->title }}">
                                    </a>
                                </div>
                                <div class="text-box">
                                    <a class="title-blog" href="{{ route('show_blog', [$blog['id'], \Illuminate\Support\Str::slug($blog['title'])]) }}">
                                        <h5>{{ $blog->title }}</h5>
                                    </a>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog['description']), 100) }}</p>
                                    <a class="btn-1 btn-3 link" href="{{ route('show_blog', [$blog['id'], \Illuminate\Support\Str::slug($blog['title'])]) }}">
                                        <span>{{ __('front.read_more') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- :: CTA -->
    <section class="provide-2 py-100" style="{{ $dirStyle }}">
        <div class="bg-section">
            <div class="overlay overlay-2"></div>
        </div>
        <div class="container">
            <div class="get-update">
                <div class="row align-items-center">
                    <div class="col-lg-4">
                        <h5>{{ $settings->request_title }}</h5>
                    </div>
                    <div class="col-lg-4 d-flex justify-content-center align-items-center">
                        <div class="phone">
                            <a href="tel:{{ $settings->sales }}" class="pulse">
                                <i class="ar-icons-phone"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 d-flex align-items-center justify-content-between">
                        <div>
                            <a class="phone-mail" href="tel:{{ $settings->sales }}">{{ $settings->sales }}</a>
                            <a class="phone-mail" href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection