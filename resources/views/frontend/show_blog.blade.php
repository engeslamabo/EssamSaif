@extends('frontend.layout.index')
@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
        $sectionTitle = $isAr ? 'التحليلات الاستراتيجية' : 'Insights';
        $currentUrl = urlencode(url()->current());
        $shareTitle = urlencode($row->title);
    @endphp

    <style>
        .insight-detail-banner .overlay {
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.92) 0%, rgba(16, 24, 40, 0.72) 100%) !important;
        }
        .single-insight-wrapper {
            background-color: #f8f9fb;
            padding: 85px 0;
        }
        .insight-article-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eaecf0;
            box-shadow: 0 12px 35px rgba(16, 24, 40, 0.05);
        }
        .insight-cover-img {
            width: 100%;
            max-height: 440px;
            object-fit: cover;
            border-bottom: 3px solid #b5945b;
        }
        .insight-article-content {
            padding: 40px 38px;
        }
        .insight-article-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            padding-bottom: 18px;
            margin-bottom: 24px;
            border-bottom: 1px solid #f2f4f7;
            color: #667085;
            font-size: 14px;
        }
        .insight-article-meta i {
            color: #b5945b;
        }
        .insight-article-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 28px;
            line-height: 1.45;
            margin-bottom: 24px;
        }
        .insight-rich-body {
            color: #344054;
            font-size: 16.5px;
            line-height: 1.95;
        }
        .insight-rich-body h2,
        .insight-rich-body h3,
        .insight-rich-body h4 {
            color: #1a2234;
            font-weight: 700;
            margin-top: 28px;
            margin-bottom: 14px;
        }
        .insight-rich-body p {
            margin-bottom: 18px;
        }
        .insight-rich-body ul,
        .insight-rich-body ol {
            padding-{{ $isAr ? 'right' : 'left' }}: 22px;
            margin-bottom: 20px;
        }
        .insight-rich-body li {
            margin-bottom: 8px;
        }

        /* شريط المشاركة أسفل المقال */
        .insight-share-bar {
            margin-top: 38px;
            padding-top: 24px;
            border-top: 1px solid #eaecf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        .share-buttons-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .share-btn {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #f2f4f7;
            color: #1a2234;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            transition: all 0.25s ease;
        }
        .share-btn:hover {
            background: #1a2234;
            color: #d4af37;
        }

        /* الشريط الجانبي */
        .insight-sidebar {
            position: sticky;
            top: 100px;
        }
        .sidebar-widget-box {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 28px;
            border: 1px solid #eaecf0;
            box-shadow: 0 10px 30px rgba(16, 24, 40, 0.04);
        }
        .sidebar-widget-heading {
            color: #1a2234;
            font-weight: 700;
            font-size: 18px;
            padding-bottom: 14px;
            margin-bottom: 20px;
            border-bottom: 2px solid #f2f4f7;
            position: relative;
        }
        .sidebar-widget-heading::after {
            content: '';
            position: absolute;
            bottom: -2px;
            {{ $isAr ? 'right' : 'left' }}: 0;
            width: 50px;
            height: 2px;
            background: #b5945b;
        }
        .related-insight-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid #f2f4f7;
        }
        .related-insight-item:last-child {
            padding-bottom: 0;
            margin-bottom: 0;
            border-bottom: none;
        }
        .related-insight-thumb {
            width: 78px;
            height: 68px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .related-insight-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 14.5px;
            line-height: 1.45;
            text-decoration: none !important;
            display: block;
            transition: color 0.2s ease;
        }
        .related-insight-title:hover {
            color: #b5945b;
        }
        .social-follow-grid {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .social-follow-link {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #1a2234;
            color: #fff !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            text-decoration: none !important;
            transition: all 0.25s ease;
        }
        .social-follow-link:hover {
            background: #b5945b;
            transform: translateY(-3px);
        }
        @media (max-width: 767px) {
            .insight-article-content {
                padding: 26px 20px;
            }
            .insight-article-title {
                font-size: 22px;
            }
        }
    </style>

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2 insight-detail-banner" id="page"
             style="background-image: url({{ getfile($row->image) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-10">
                    <div class="banner">
                        <h1>{{ $row->title }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li><a href="{{ route('all_blog') }}">{{ $sectionTitle }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ \Illuminate\Support\Str::limit($row->title, 40) }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Single Insight Content -->
    <section class="single-insight-wrapper" style="{{ $dirStyle }}">
        <div class="container">
            <div class="row">
                <!-- محتوى المقال -->
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <article class="insight-article-card">
                        @if(!empty($row->image))
                            <img class="insight-cover-img" src="{{ getfile($row->image) }}" alt="{{ $row->title }}">
                        @endif

                        <div class="insight-article-content">
                            <div class="insight-article-meta">
                                <span style="background: #1a2234; color: #d4af37; padding: 4px 12px; border-radius: 6px; font-weight: 700; font-size: 12px;">
                                    {{ $sectionTitle }}
                                </span>
                                @if(!empty($row->created_at))
                                    <span><i class="far fa-calendar-alt"></i> {{ $row->created_at->format('d M, Y') }}</span>
                                @endif
                                <span><i class="fas fa-building"></i> ES Essam Saif Consulting</span>
                            </div>

                            <h2 class="insight-article-title">{{ $row->title }}</h2>

                            <div class="insight-rich-body">
                                {!! $row->description !!}
                            </div>

                            <!-- مشاركة التحليل -->
                            <div class="insight-share-bar">
                                <span style="color: #1a2234; font-weight: 700; font-size: 14px;">
                                    {{ $isAr ? 'مشاركة هذا التحليل:' : 'Share this Insight:' }}
                                </span>
                                <div class="share-buttons-group">
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $currentUrl }}" target="_blank" class="share-btn" title="LinkedIn">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                    <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $currentUrl }}" target="_blank" class="share-btn" title="WhatsApp">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" target="_blank" class="share-btn" title="Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- الشريط الجانبي -->
                <div class="col-lg-4">
                    <aside class="insight-sidebar">
                        <!-- تحليلات ذات صلة -->
                        @if(isset($relateds) && count($relateds) > 0)
                            <div class="sidebar-widget-box">
                                <h3 class="sidebar-widget-heading">
                                    {{ $isAr ? 'تحليلات استراتيجية أخرى' : 'More Strategic Insights' }}
                                </h3>
                                <div>
                                    @foreach($relateds as $relBlog)
                                        @php
                                            $relSlug = \Illuminate\Support\Str::slug($relBlog->title) ?: 'insight-' . $relBlog->id;
                                        @endphp
                                        <div class="related-insight-item">
                                            <img class="related-insight-thumb" src="{{ getfile($relBlog->image) }}" alt="{{ $relBlog->title }}">
                                            <div>
                                                <a href="{{ route('show_blog', [$relBlog->id, $relSlug]) }}" class="related-insight-title">
                                                    {{ $relBlog->title }}
                                                </a>
                                                @if(!empty($relBlog->created_at))
                                                    <small style="color: #667085; font-size: 12px;">
                                                        {{ $relBlog->created_at->format('d M, Y') }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- بطاقة طلب استشارة -->
                        <div style="background: linear-gradient(135deg, #1a2234 0%, #26334d 100%); border-radius: 16px; padding: 30px 25px; color: #fff; text-align: center; margin-bottom: 28px; border-top: 4px solid #b5945b;">
                            <h4 style="color: #fff; font-weight: 700; font-size: 20px; margin-bottom: 12px;">
                                {{ $isAr ? 'تبحث عن استشارة متخصصة؟' : 'Looking for Executive Advisory?' }}
                            </h4>
                            <p style="color: #d0d5dd; font-size: 14px; line-height: 1.7; margin-bottom: 20px;">
                                {{ $isAr
                                    ? 'تواصل مع فريقنا الاستشاري لمناقشة تحديات شركتك ووضع خطة نمو مستدامة.'
                                    : 'Connect with our advisory team to discuss your business challenges and craft a growth roadmap.' }}
                            </p>
                            <a href="{{ route('contact_us') }}" style="background: #b5945b; color: #fff; padding: 12px 28px; border-radius: 8px; font-weight: 600; display: inline-block; text-decoration: none;">
                                {{ __('front.contact_us') }}
                            </a>
                        </div>

                        <!-- تابعنا -->
                        <div class="sidebar-widget-box">
                            <h3 class="sidebar-widget-heading">
                                {{ $isAr ? 'تابعنا على المنصات الرسمية' : 'Follow Us' }}
                            </h3>
                            <div class="social-follow-grid">
                                @if(!empty($settings['facebook']))
                                    <a href="{{ $settings['facebook'] }}" target="_blank" class="social-follow-link"><i class="fab fa-facebook-f"></i></a>
                                @endif
                                @if(!empty($settings['linkedin']))
                                    <a href="{{ $settings['linkedin'] }}" target="_blank" class="social-follow-link"><i class="fab fa-linkedin-in"></i></a>
                                @endif
                                @if(!empty($settings['twitter']))
                                    <a href="{{ $settings['twitter'] }}" target="_blank" class="social-follow-link"><i class="fab fa-twitter"></i></a>
                                @endif
                                @if(!empty($settings['instagram']))
                                    <a href="{{ $settings['instagram'] }}" target="_blank" class="social-follow-link"><i class="fab fa-instagram"></i></a>
                                @endif
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection