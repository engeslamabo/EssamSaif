@extends('frontend.layout.index')
@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
    @endphp

    <style>
        /* تحسين تباين البانر العلوي */
        .bio-banner .overlay {
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.90) 0%, rgba(16, 24, 40, 0.72) 100%) !important;
        }

        /* قسم المؤسس */
        .founder-section {
            padding: 90px 0;
            background: #fff;
        }
        .founder-photo-wrapper {
            position: relative;
            padding: 15px;
        }
        .founder-photo-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            {{ $isAr ? 'right' : 'left' }}: 0;
            width: 75%;
            height: 75%;
            border: 3px solid #b5945b;
            border-radius: 14px;
            z-index: 0;
        }
        .founder-photo-wrapper img {
            position: relative;
            z-index: 1;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            width: 100%;
            object-fit: cover;
        }
        .founder-badge {
            display: inline-block;
            color: #b5945b;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .founder-title {
            font-size: 32px;
            font-weight: 700;
            color: #1a2234;
            margin-bottom: 20px;
        }
        .founder-bio-text {
            color: #475467;
            line-height: 1.9;
            font-size: 16px;
            margin-bottom: 25px;
        }

        /* رسالة المؤسس كاقتباس تنفيذي */
        .founder-message-box {
            background: #f8f6f2;
            border-{{ $isAr ? 'right' : 'left' }}: 4px solid #b5945b;
            padding: 25px 28px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .founder-message-box h5 {
            color: #1a2234;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .founder-message-box h5 i {
            color: #b5945b;
        }
        .founder-message-box p {
            color: #344054;
            font-style: italic;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        .founder-signature {
            max-height: 55px;
            opacity: 0.9;
        }

        /* شريط الإحصائيات الكحلي الفخم */
        .executive-stats {
            background: linear-gradient(135deg, #161d2d 0%, #232e47 100%);
            padding: 65px 0;
            color: #fff;
        }
        .exec-stat-card {
            text-align: center;
            padding: 20px 15px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(181, 148, 91, 0.25);
            transition: transform 0.3s ease;
        }
        .exec-stat-card:hover {
            transform: translateY(-5px);
            border-color: #b5945b;
        }
        .exec-stat-icon {
            width: 52px;
            height: 52px;
            background: rgba(181, 148, 91, 0.15);
            color: #d4af37;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 22px;
        }
        .exec-stat-num {
            font-size: 36px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }
        .exec-stat-label {
            color: #d0d5dd;
            font-size: 15px;
            margin-top: 6px;
        }

        /* شبكة الرؤية والرسالة والقيم */
        .pillars-section {
            padding: 90px 0;
            background: #f8f9fb;
        }
        .pillar-card {
            background: #fff;
            border-radius: 14px;
            padding: 35px 28px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border-top: 4px solid #b5945b;
            transition: all 0.35s ease;
        }
        .pillar-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(26, 34, 52, 0.09);
        }
        .pillar-icon {
            width: 60px;
            height: 60px;
            background: #1a2234;
            color: #d4af37;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 22px;
        }
        .pillar-card h3 {
            color: #1a2234;
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 15px;
        }
        .pillar-card .pillar-text {
            color: #475467;
            line-height: 1.85;
            font-size: 15px;
        }

        /* قسم الشركاء التنفيذيين */
        .partners-exec-section {
            padding: 90px 0;
            background: #fff;
        }
        .partner-horizontal-card {
            background: #fff;
            border: 1px solid #eaecf0;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            gap: 28px;
            transition: all 0.3s ease;
        }
        .partner-horizontal-card:hover {
            border-color: #b5945b;
            box-shadow: 0 15px 35px rgba(181, 148, 91, 0.12);
        }
        .partner-avatar {
            width: 140px;
            height: 140px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #b5945b;
        }
        .partner-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        @media (max-width: 767px) {
            .partner-horizontal-card {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2 bio-banner" id="page"
             style="background-image: url({{ getfile($bio['bio_image']) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>{{ $bio->title }}</h1>
                        <ul>
                            <li><a href='/'>{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ $bio->title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: About Founder & Message -->
    <section class="founder-section" id="start" style="{{ $dirStyle }}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="founder-photo-wrapper">
                        <img src="{{ getfile($bio['image']) }}" alt="{{ $bio->title }}">
                    </div>
                </div>
                <div class="col-lg-7">
                    <span class="founder-badge">
                        {{ $isAr ? 'القيادة والخبرة الاستشارية' : 'LEADERSHIP & EXECUTIVE ADVISORY' }}
                    </span>
                    <h2 class="founder-title">{{ $bio->title }}</h2>
                    <div class="founder-bio-text">
                        {!! $bio->description !!}
                    </div>

                    @if(!empty($bio->about))
                        <div class="founder-message-box">
                            <h5>
                                <i class="fas fa-quote-{{ $isAr ? 'right' : 'left' }}"></i>
                                {{ $bio->title_about }}
                            </h5>
                            <div>{!! $bio->about !!}</div>
                            <div class="mt-3">
                                <img class="img-fluid founder-signature" src="/setting/request_image.webp" alt="Essam Saif Signature">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- :: Executive Statistics -->
    <section class="executive-stats" style="{{ $dirStyle }}">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
                    <div class="exec-stat-card">
                        <div class="exec-stat-icon"><i class="fas fa-briefcase"></i></div>
                        <div class="counter exec-stat-num">{{ $settings->projects }}</div>
                        <div class="exec-stat-label">{{ __('front.Projects') }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
                    <div class="exec-stat-card">
                        <div class="exec-stat-icon"><i class="fas fa-handshake"></i></div>
                        <div class="counter exec-stat-num">{{ $settings->clients }}</div>
                        <div class="exec-stat-label">{{ __('front.Satisfied') }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-4 mb-sm-0">
                    <div class="exec-stat-card">
                        <div class="exec-stat-icon"><i class="fas fa-chart-line"></i></div>
                        <div class="counter exec-stat-num">{{ __('front.Consulting') ? $settings->users : $settings->users }}</div>
                        <div class="exec-stat-label">{{ __('front.Consulting') }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="exec-stat-card">
                        <div class="exec-stat-icon"><i class="fas fa-users"></i></div>
                        <div class="counter exec-stat-num">{{ $settings->employees }}</div>
                        <div class="exec-stat-label">{{ __('front.Employees') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Vision, Mission & Values (3-Column Pillars) -->
    <section class="pillars-section" style="{{ $dirStyle }}">
        <div class="container">
            <div class="text-center mb-5">
                <span style="color: #b5945b; font-weight: 700;">
                    {{ $isAr ? 'مبادئنا المؤسسية' : 'OUR CORPORATE PILLARS' }}
                </span>
                <h2 class="mt-2" style="color: #1a2234; font-weight: 700;">
                    {{ $isAr ? 'الرؤية، الرسالة، والقيم الجوهرية' : 'Vision, Mission & Core Values' }}
                </h2>
            </div>

            <div class="row">
                <!-- Vision -->
                <div class="col-lg-4 mb-4">
                    <div class="pillar-card">
                        <div class="pillar-icon"><i class="fas fa-eye"></i></div>
                        <h3>{{ __('front.vision') }}</h3>
                        <div class="pillar-text">{!! $bio->vision !!}</div>
                    </div>
                </div>

                <!-- Mission -->
                <div class="col-lg-4 mb-4">
                    <div class="pillar-card">
                        <div class="pillar-icon"><i class="fas fa-bullseye"></i></div>
                        <h3>{{ __('front.mission') }}</h3>
                        <div class="pillar-text">{!! $bio->mission !!}</div>
                    </div>
                </div>

                <!-- Values / Goal -->
                <div class="col-lg-4 mb-4">
                    <div class="pillar-card">
                        <div class="pillar-icon"><i class="fas fa-gem"></i></div>
                        <h3>{{ $isAr ? 'قيمنا' : 'Our Values' }}</h3>
                        <div class="pillar-text">{!! $bio->goal !!}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Partners -->
    @if(!empty($teams) && count($teams) > 0)
        <section class="partners-exec-section" style="{{ $dirStyle }}">
            <div class="container">
                <div class="mb-5">
                    <span style="color: #b5945b; font-weight: 700;">
                        {{ $isAr ? 'فريق القيادة' : 'LEADERSHIP & PARTNERS' }}
                    </span>
                    <h2 class="mt-2" style="color: #1a2234; font-weight: 700;">{{ __('front.partners') }}</h2>
                </div>

                <div class="row">
                    @foreach($teams as $team)
                        <div class="{{ count($teams) == 1 ? 'col-lg-10 mx-auto' : 'col-lg-6 mb-4' }}">
                            <div class="partner-horizontal-card">
                                <div class="partner-avatar">
                                    <img src="{{ getfile($team['image']) }}" alt="{{ $team->name }}">
                                </div>
                                <div>
                                    <h4 style="color: #1a2234; font-weight: 700; margin-bottom: 6px;">{{ $team->name }}</h4>
                                    <div style="color: #475467; line-height: 1.8; font-size: 15px;">{!! $team->position !!}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- :: Executive CTA -->
    <section style="background: linear-gradient(135deg, #1a2234 0%, #26334d 100%); padding: 65px 0; color: #fff; text-align: center; {{ $dirStyle }}">
        <div class="container">
            <h2 style="color: #fff; font-weight: 700; margin-bottom: 15px;">
                {{ $isAr ? 'هل ترغب في العمل مباشرة مع فريقنا الاستشاري؟' : 'Ready to Work Directly with Our Advisory Team?' }}
            </h2>
            <p style="color: #d0d5dd; max-width: 620px; margin: 0 auto 28px; font-size: 16px;">
                {{ $isAr ? 'تواصل معنا اليوم لترتيب اجتماع استشاري ومناقشة أهداف النمو والهيكلة الخاصة بشركتك.' : 'Get in touch today to schedule an executive consultation and discuss your company’s growth and restructuring goals.' }}
            </p>
            <a href="{{ route('contact_us') }}" style="background: #b5945b; color: #fff; padding: 14px 36px; border-radius: 6px; font-weight: 600; display: inline-block;">
                {{ __('front.contact_us') }}
            </a>
        </div>
    </section>
@endsection