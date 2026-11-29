@extends('frontend.layout.index')
@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
    @endphp
<!-- :: Why Choose Us (Modern Executive Design) -->
<style>
    .why-choose-pro {
        background-color: #f8f9fb;
        padding: 95px 0;
        position: relative;
    }
    .why-choose-header {
        margin-bottom: 55px;
    }
    .why-choose-badge {
        display: inline-block;
        color: #b5945b;
        font-weight: 700;
        font-size: 13px;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    .why-choose-title {
        color: #1a2234;
        font-weight: 700;
        font-size: 32px;
        margin-bottom: 12px;
    }
    .why-choose-subtitle {
        color: #667085;
        font-size: 16px;
        max-width: 650px;
        margin: 0 auto;
    }
    .why-card-executive {
        background: #ffffff;
        border-radius: 16px;
        padding: 32px 26px;
        height: 100%;
        position: relative;
        overflow: hidden;
        border: 1px solid #eaecf0;
        box-shadow: 0 10px 30px rgba(16, 24, 40, 0.04);
        transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .why-card-executive::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1a2234 0%, #b5945b 100%);
        transform: scaleX(0);
        transform-origin: {{ $isAr ? 'right' : 'left' }};
        transition: transform 0.35s ease;
    }
    .why-card-executive:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(26, 34, 52, 0.10);
        border-color: rgba(181, 148, 91, 0.4);
    }
    .why-card-executive:hover::before {
        transform: scaleX(1);
    }
    .why-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .why-icon-wrapper {
        width: 64px;
        height: 64px;
        border-radius: 14px;
        background: #f8f6f2;
        border: 1px solid rgba(181, 148, 91, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        transition: all 0.35s ease;
    }
    .why-card-executive:hover .why-icon-wrapper {
        background: #1a2234;
        border-color: #1a2234;
    }
    .why-icon-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .why-step-number {
        font-size: 32px;
        font-weight: 800;
        color: #f2f4f7;
        line-height: 1;
        user-select: none;
        transition: color 0.35s ease;
    }
    .why-card-executive:hover .why-step-number {
        color: rgba(181, 148, 91, 0.25);
    }
    .why-card-title {
        color: #1a2234;
        font-weight: 700;
        font-size: 19px;
        margin-bottom: 12px;
        line-height: 1.4;
    }
    .why-card-desc {
        color: #475467;
        font-size: 14.5px;
        line-height: 1.75;
        margin-bottom: 22px;
    }
    .why-card-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #b5945b;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
        transition: all 0.25s ease;
    }
    .why-card-link i {
        font-size: 12px;
        transition: transform 0.25s ease;
    }
    .why-card-executive:hover .why-card-link {
        color: #1a2234;
    }
    .why-card-executive:hover .why-card-link i {
        transform: translateX({{ $isAr ? '-5px' : '5px' }});
    }
</style>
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
    <section class="why-choose-pro" style="{{ $dirStyle }}">
    <div class="container">
        <div class="why-choose-header text-center">
            <span class="why-choose-badge">
                {{ $isAr ? 'قيمتنا المضافة' : 'OUR COMPETITIVE EDGE' }}
            </span>
            <h2 class="why-choose-title">
                {{ $isAr ? 'لماذا يختار القادة عصام سيف للاستشارات؟' : 'Why Leaders Choose Us' }}
            </h2>
            <p class="why-choose-subtitle">
                {{ $isAr
                    ? 'نجمع بين الرؤية الاستراتيجية العميقة والخبرة التنفيذية لضمان تحقيق نتائج ملموسة ومستدامة لشركتك.'
                    : 'We combine deep strategic insight with hands-on executive expertise to deliver measurable, sustainable results for your organization.' }}
            </p>
        </div>

        <div class="row">
            @foreach($why as $index => $item)
                <div class="col-md-6 {{ count($why) == 4 ? 'col-lg-3' : 'col-lg-4' }} mb-4">
                    <div class="why-card-executive">
                        <div>
                            <div class="why-card-top">
                                <div class="why-icon-wrapper">
                                    <img src="{{ getfile($item['image']) }}" alt="{{ $item->title }}">
                                </div>
                                <span class="why-step-number">0{{ $index + 1 }}</span>
                            </div>

                            <h4 class="why-card-title">{{ $item->title }}</h4>
                            <p class="why-card-desc">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->description), 115) }}
                            </p>
                        </div>

                        <div>
                            <a class="why-card-link" href="{{ route('show_products', [$item['id'], \Illuminate\Support\Str::slug($item['title'])]) }}">
                                <span>{{ __('front.read_more') }}</span>
                                <i class="fas fa-arrow-{{ $isAr ? 'left' : 'right' }}"></i>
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