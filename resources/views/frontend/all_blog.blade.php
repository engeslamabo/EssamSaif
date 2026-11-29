@extends('frontend.layout.index')
@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
        $pageTitle = $isAr ? 'التحليلات الاستراتيجية' : 'Insights';
    @endphp

    <style>
        .insights-banner .overlay {
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.92) 0%, rgba(16, 24, 40, 0.72) 100%) !important;
        }
        .insights-section {
            background-color: #f8f9fb;
            padding: 90px 0;
        }
        .insights-intro-box {
            max-width: 780px;
            margin: 0 auto 55px;
            text-align: center;
        }
        .insights-badge {
            display: inline-block;
            color: #b5945b;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .insights-heading {
            color: #1a2234;
            font-weight: 700;
            font-size: 32px;
            margin-bottom: 14px;
        }
        .insights-subtext {
            color: #475467;
            font-size: 16px;
            line-height: 1.8;
        }
        .insight-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            border: 1px solid #eaecf0;
            box-shadow: 0 10px 30px rgba(16, 24, 40, 0.04);
            transition: all 0.35s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .insight-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 22px 45px rgba(26, 34, 52, 0.10);
            border-color: rgba(181, 148, 91, 0.5);
        }
        .insight-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 230px;
        }
        .insight-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .insight-card:hover .insight-img-wrapper img {
            transform: scale(1.06);
        }
        .insight-category-tag {
            position: absolute;
            top: 16px;
            {{ $isAr ? 'right' : 'left' }}: 16px;
            background: rgba(26, 34, 52, 0.92);
            color: #d4af37;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 6px;
            backdrop-filter: blur(4px);
        }
        .insight-body {
            padding: 26px 26px 15px;
        }
        .insight-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #667085;
            font-size: 13px;
            margin-bottom: 12px;
        }
        .insight-meta i {
            color: #b5945b;
        }
        .insight-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 19px;
            line-height: 1.5;
            margin-bottom: 12px;
            display: block;
            text-decoration: none !important;
            transition: color 0.25s ease;
        }
        .insight-title:hover {
            color: #b5945b;
        }
        .insight-excerpt {
            color: #475467;
            font-size: 14.5px;
            line-height: 1.75;
            margin-bottom: 0;
        }
        .insight-footer {
            padding: 16px 26px 24px;
            border-top: 1px solid #f2f4f7;
            margin-top: 18px;
        }
        .insight-read-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1a2234;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            transition: all 0.25s ease;
        }
        .insight-read-more i {
            color: #b5945b;
            font-size: 12px;
            transition: transform 0.25s ease;
        }
        .insight-card:hover .insight-read-more {
            color: #b5945b;
        }
        .insight-card:hover .insight-read-more i {
            transform: translateX({{ $isAr ? '-5px' : '5px' }});
        }
    </style>

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2 insights-banner" id="page"
             style="background-image: url({{ getfile($settings['blog_img'] ?? $settings['contact_img']) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>{{ $pageTitle }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ $pageTitle }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Strategic Insights Grid -->
    <section class="insights-section" style="{{ $dirStyle }}">
        <div class="container">
            <div class="insights-intro-box">
                <span class="insights-badge">
                    {{ $isAr ? 'رؤى وقيادة فكرية' : 'THOUGHT LEADERSHIP & PERSPECTIVES' }}
                </span>
                <h2 class="insights-heading">
                    {{ $isAr ? 'التحليلات الاستراتيجية والرؤى المالية' : 'Strategic Insights & Market Perspectives' }}
                </h2>
                <p class="insights-subtext">
                    {{ $isAr
                        ? 'مقالات وتحليلات معمقة يقدمها خبراؤنا حول الحوكمة، التخطيط الاستراتيجي، إدارة المخاطر، واتجاهات الاستثمار والنمو المؤسسي.'
                        : 'In-depth articles and executive perspectives from our advisors on corporate governance, strategic planning, risk management, and sustainable growth.' }}
                </p>
            </div>

            <div class="row">
                @forelse($blogs as $blog)
                    @php
                        $blogSlug = \Illuminate\Support\Str::slug($blog->title) ?: 'insight-' . $blog->id;
                        $blogUrl = route('show_blog', [$blog->id, $blogSlug]);
                    @endphp
                    <div class="col-md-6 col-lg-4 mb-4">
                        <article class="insight-card">
                            <div>
                                <div class="insight-img-wrapper">
                                    <a href="{{ $blogUrl }}">
                                        <img src="{{ getfile($blog->image) }}" alt="{{ $blog->title }}">
                                    </a>
                                    <span class="insight-category-tag">
                                        {{ $isAr ? 'تحليل استراتيجي' : 'Insight' }}
                                    </span>
                                </div>

                                <div class="insight-body">
                                    @if(!empty($blog->created_at))
                                        <div class="insight-meta">
                                            <span><i class="far fa-calendar-alt"></i> {{ $blog->created_at->format('d M, Y') }}</span>
                                        </div>
                                    @endif

                                    <a class="insight-title" href="{{ $blogUrl }}">
                                        {{ $blog->title }}
                                    </a>

                                    <p class="insight-excerpt">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($blog->description), 120) }}
                                    </p>
                                </div>
                            </div>

                            <div class="insight-footer">
                                <a class="insight-read-more" href="{{ $blogUrl }}">
                                    <span>{{ $isAr ? 'قراءة التحليل كاملاً' : 'Read Full Insight' }}</span>
                                    <i class="fas fa-arrow-{{ $isAr ? 'left' : 'right' }}"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted" style="font-size: 16px;">
                            {{ $isAr ? 'لا توجد تحليلات منشورة حالياً.' : 'No strategic insights published yet.' }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection