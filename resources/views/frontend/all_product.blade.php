@extends('frontend.layout.index')

@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
    @endphp

    <style>
        /* تحسين تباين الهيدر لقراءة واضحة */
        .breadcrumb-header.style-2 .overlay {
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.88) 0%, rgba(16, 24, 40, 0.65) 100%) !important;
        }
        /* تحسين بطاقات الخدمات وتوحيد ارتفاعها */
        .service-card-pro {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
            transition: all 0.35s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .service-card-pro:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 40px rgba(181, 148, 91, 0.18);
            border-color: #b5945b;
        }
        .service-card-pro .text-box {
            padding: 25px 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
        }
        .service-card-pro .text-box p {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 72px;
            margin-bottom: 20px;
        }
        /* قسم منهجية العمل */
        .process-section {
            background-color: #f8f9fb;
            padding: 80px 0;
        }
        .process-step-box {
            background: #fff;
            padding: 30px 22px;
            border-radius: 12px;
            position: relative;
            border-bottom: 3px solid #b5945b;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            height: 100%;
        }
        .process-step-num {
            width: 42px;
            height: 42px;
            background: #1a2234;
            color: #d4af37;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            font-size: 18px;
        }
        /* بانر الدعوة لاتخاذ إجراء CTA */
        .consulting-cta {
            background: linear-gradient(135deg, #161d2d 0%, #232e47 100%);
            padding: 70px 0;
            color: #fff;
            position: relative;
        }
        .consulting-cta h2 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .consulting-cta p {
            color: #d0d5dd;
            font-size: 17px;
            max-width: 650px;
            margin: 0 auto 30px;
        }
        .btn-gold-cta {
            background-color: #b5945b;
            color: #fff !important;
            padding: 14px 36px;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-gold-cta:hover {
            background-color: #9c7d48;
            transform: translateY(-2px);
        }
    </style>

    <!-- :: Breadcrumb Header -->
    @if($row->id == 44)
    <section class="breadcrumb-header style-2" id="page"
             style="background-image: url({{ getfile($settings['factory_image']) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>{{ $isAr ? 'لماذا يختار القادة خدماتنا الاستشارية؟' : 'Why Leaders Choose Our Consulting Services?' }}</h1>
                        <ul>
                            <li><a href='/'>{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ __('front.why_choose_us') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @else
    <section class="breadcrumb-header style-2" id="page"
             style="background-image: url({{ getfile($settings['Portfolio_image']) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>{{ $isAr ? 'خدمات استشارية متميزة' : 'Elite Consulting Services' }}</h1>
                        <ul>
                            <li><a href='/'>{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ $isAr ? 'الخدمات التي نقدمها' : 'Services we offer' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- :: Services -->
    <section class="services home-2 home-3 py-100-70" style="{{ $dirStyle }}">
        <div class="container">
            <!-- مقدمة تعريفية للقسم -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <p class="lead text-muted">{{ __('front.services_subtitle') }}</p>
                </div>
            </div>

            <div class="row">
                @foreach($products as $product)
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="blog-item service-card-pro">
                        <div class="img-box">
                            <a class='open-post' href='{{ route('show_products', [$product['id'], \Illuminate\Support\Str::slug($product['title'])]) }}'>
                                <img class="img-fluid w-100" src="{{ getfile($product['image']) }}" alt="{{ $product->title }}">
                            </a>
                        </div>
                        <div class="text-box">
                            <div>
                                <a class='title-blog' href='{{ route('show_products', [$product['id'], \Illuminate\Support\Str::slug($product['title'])]) }}'>
                                    <h5>{{ $product->title }}</h5>
                                </a>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($product['description']), 120) }}</p>
                            </div>
                            <div>
                                <a class='btn-1 btn-3 link' href='{{ route('show_products', [$product['id'], \Illuminate\Support\Str::slug($product['title'])]) }}'>
                                    <span>{{ __('front.read_more') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- :: Our Process (منهجية العمل) -->
    <section class="process-section" style="{{ $dirStyle }}">
        <div class="container">
            <div class="text-center mb-5">
                <span style="color: #b5945b; font-weight: 700;">{{ __('front.process_badge') }}</span>
                <h2 class="mt-2" style="font-weight: 700; color: #1a2234;">{{ __('front.process_title') }}</h2>
            </div>
            <div class="row">
                @for($i = 1; $i <= 4; $i++)
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="process-step-box">
                        <div class="process-step-num">0{{ $i }}</div>
                        <h5 style="font-weight: 700; color: #1a2234;">{{ __('front.step_'.$i.'_title') }}</h5>
                        <p class="text-muted mb-0" style="font-size: 14px;">{{ __('front.step_'.$i.'_desc') }}</p>
                    </div>
                </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- :: Call To Action (طلب استشارة) -->
    <section class="consulting-cta text-center" style="{{ $dirStyle }}">
        <div class="container">
            <h2>{{ __('front.cta_title') }}</h2>
            <p>{{ __('front.cta_desc') }}</p>
            <a href="{{ route('contact_us') }}" class="btn-gold-cta">
                {{ __('front.cta_btn') }}
            </a>
        </div>
    </section>
@endsection

@section("js")
@endsection