@extends('frontend.layout.index')

@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowDir = $isAr ? 'left' : 'right';
        $pageTitle = $isAr ? 'القطاعات' : 'Industries';
    @endphp

    <style>
        /* 1. البانر العلوي */
        .industries-hero {
            position: relative;
            background-size: cover;
            background-position: center;
            padding: 130px 0 110px;
            color: #ffffff;
        }
        .industries-hero .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.92) 0%, rgba(26, 34, 52, 0.72) 100%);
        }
        .industries-hero .container {
            position: relative;
            z-index: 2;
        }
        .industries-hero h1 {
            font-size: 42px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 16px;
        }
        .industries-hero p {
            font-size: 17px;
            line-height: 1.8;
            color: #e4e7ec;
            max-width: 580px;
            margin-bottom: 0;
        }

        /* 2. قسم شبكة القطاعات (مطابق لهيكل KPMG في الصورة) */
        .our-industries-sec {
            background: #ffffff;
            padding: 90px 0;
        }
        .industries-header-row {
            margin-bottom: 50px;
            align-items: center;
        }
        .industries-header-row h2 {
            color: #1a2234;
            font-size: 34px;
            font-weight: 700;
            margin: 0;
        }
        .industries-header-row p {
            color: #475467;
            font-size: 15.5px;
            line-height: 1.75;
            margin: 0;
        }

        .industries-grid-wrapper {
            border-top: 1px solid #d0d5dd;
            border-{{ $isAr ? 'right' : 'left' }}: 1px solid #d0d5dd;
        }
        .industry-grid-cell {
            border-bottom: 1px solid #d0d5dd;
            border-{{ $isAr ? 'left' : 'right' }}: 1px solid #d0d5dd;
            padding: 36px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #ffffff;
            transition: all 0.3s ease;
        }
        .industry-grid-cell:hover {
            background: #f8f9fb;
        }
        .industry-icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1.5px solid #1a2234;
            color: #1a2234;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .industry-grid-cell:hover .industry-icon-circle {
            background: #1a2234;
            color: #d4af37;
            border-color: #1a2234;
        }
        .industry-cell-title {
            color: #1a2234;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 14px;
            padding-{{ $isAr ? 'right' : 'left' }}: 12px;
            border-{{ $isAr ? 'right' : 'left' }}: 3px solid #b5945b;
        }
        .industry-cell-summary {
            color: #475467;
            font-size: 14px;
            line-height: 1.75;
            margin-bottom: 24px;
        }
        .industry-read-link {
            color: #1a2234;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.25s ease;
        }
        .industry-read-link i {
            color: #b5945b;
            font-size: 12px;
            transition: transform 0.25s ease;
        }
        .industry-grid-cell:hover .industry-read-link {
            color: #b5945b;
        }
        .industry-grid-cell:hover .industry-read-link i {
            transform: translateX({{ $isAr ? '-4px' : '4px' }});
        }

        /* 3. قسم Connect with us المتداخل مع الصورة */
        .connect-overlap-sec {
            background: #f8f9fb;
            padding: 85px 0 110px;
        }
        .connect-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .connect-img-box {
            width: 66%;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(16, 24, 40, 0.10);
        }
        .connect-img-box img {
            width: 100%;
            height: 410px;
            object-fit: cover;
            display: block;
        }
        .connect-card-box {
            width: 44%;
            background: #14223d;
            color: #ffffff;
            padding: 44px 40px;
            border-radius: 6px;
            margin-{{ $isAr ? 'right' : 'left' }}: -10%;
            margin-top: 90px;
            position: relative;
            z-index: 2;
            box-shadow: 0 20px 45px rgba(16, 24, 40, 0.22);
            border-top: 4px solid #b5945b;
        }
        .connect-card-box h3 {
            color: #ffffff;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .connect-card-box p {
            color: #e4e7ec;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 26px;
        }
        .btn-connect-white {
            display: inline-block;
            background: #ffffff;
            color: #14223d !important;
            padding: 11px 30px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            transition: all 0.3s ease;
        }
        .btn-connect-white:hover {
            background: #b5945b;
            color: #ffffff !important;
        }
        @media (max-width: 991px) {
            .connect-wrapper {
                flex-direction: column;
            }
            .connect-img-box {
                width: 100%;
            }
            .connect-card-box {
                width: 92%;
                margin: -45px auto 0;
            }
        }
    </style>

    <!-- :: 1. Hero Banner -->
    <section class="industries-hero" style="background-image: url({{ getfile($settings['Portfolio_image'] ?? ($settings['contact_img'] ?? 0)) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <h1>{{ $pageTitle }}</h1>
                    <p>
                        {{ $isAr
                            ? 'نوظف خبرتنا القطاعية العميقة لتحديد وتحليل التحديات الفريدة التي تواجه أعمال عملائنا وتقديم حلول استباقية تدعم النمو المستدام.'
                            : 'We harness our deep sector experience to proactively identify and analyze the unique business challenges of our clients.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- :: 2. Our Industries Grid -->
    <section class="our-industries-sec" style="{{ $dirStyle }}">
        <div class="container">
            <div class="row industries-header-row">
                <div class="col-lg-6 mb-3 mb-lg-0">
                    <h2>{{ $isAr ? 'القطاعات التي نخدمها' : 'Our Industries' }}</h2>
                </div>
                <div class="col-lg-6">
                    <p>
                        {{ $isAr
                            ? 'أدوات وموارد ورؤى استراتيجية متخصصة مصممة لتحسين الأداء المؤسسي ودفع عجلة النمو في مختلف القطاعات الحيوية.'
                            : 'Tools, resources and insights to help improve organizational performance and drive business growth.' }}
                    </p>
                </div>
            </div>

            @if(count($industries) > 0)
                <div class="row no-gutters industries-grid-wrapper">
                    @foreach($industries as $item)
                        <div class="col-md-6 col-lg-3 industry-grid-cell">
                            <div>
                                <div class="industry-icon-circle">
                                    <i class="{{ $item->icon ?: 'fas fa-chart-line' }}"></i>
                                </div>
                                <h3 class="industry-cell-title">{{ $item->title }}</h3>
                                <p class="industry-cell-summary">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->summary ?: $item->description), 145) }}
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('industry_details', $item->id) }}" class="industry-read-link">
                                    <span>{{ $isAr ? 'اقرأ المزيد' : 'Read more' }}</span>
                                    <i class="fas fa-chevron-{{ $arrowDir }}"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5 border rounded">
                    <p class="text-muted mb-0" style="font-size: 16px;">
                        {{ $isAr ? 'لم يتم إضافة قطاعات بعد من لوحة التحكم.' : 'No industries added yet.' }}
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- :: 3. Connect With Us Overlap Section -->
    <section class="connect-overlap-sec" style="{{ $dirStyle }}">
        <div class="container">
            <div class="connect-wrapper">
                <div class="connect-img-box">
                    <img src="{{ getfile($settings['contact_img'] ?? 0) }}" alt="Connect with us">
                </div>
                <div class="connect-card-box">
                    <h3>{{ $isAr ? 'تواصل معنا' : 'Connect with us' }}</h3>
                    <p>
                        {{ $isAr
                            ? 'تجمع ES Essam Saif Consulting بين المنهجية متعددة التخصصات والمعرفة العملية العميقة بالقطاعات لمساعدة العملاء على مواجهة التحديات واغتنام الفرص. تواصل مع فريقنا لبدء الحوار.'
                            : 'ES Essam Saif Consulting combines our multi-disciplinary approach with deep, practical industry knowledge to help clients meet challenges and respond to opportunities. Connect with our team to start the conversation.' }}
                    </p>
                    <a href="{{ route('contact_us') }}" class="btn-connect-white">
                        {{ __('front.contact_us') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection