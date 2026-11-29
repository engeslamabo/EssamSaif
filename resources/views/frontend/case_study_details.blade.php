@extends('frontend.layout.index')

@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';

        // المراحل الست الديناميكية من قاعدة البيانات
        $allStages = [
            [
                'num' => '01',
                'icon' => 'fas fa-exclamation-triangle',
                'title' => $isAr ? 'التحدي المؤسسي (Business Challenge)' : 'Business Challenge',
                'content' => $case->challenge ?? null
            ],
            [
                'num' => '02',
                'icon' => 'fas fa-search-dollar',
                'title' => $isAr ? 'منهجية العمل والتحليل (Our Approach)' : 'Our Approach',
                'content' => $case->approach ?? null
            ],
            [
                'num' => '03',
                'icon' => 'fas fa-lightbulb',
                'title' => $isAr ? 'الحل الاستراتيجي المقترح (The Solution)' : 'The Solution',
                'content' => $case->solution ?? null
            ],
            [
                'num' => '04',
                'icon' => 'fas fa-cogs',
                'title' => $isAr ? 'التنفيذ والتطبيق (Implementation)' : 'Implementation',
                'content' => $case->implementation ?? null
            ],
            [
                'num' => '05',
                'icon' => 'fas fa-chart-line',
                'title' => $isAr ? 'النتائج والأثر المحقق (Results & Impact)' : 'Results & Impact',
                'content' => $case->results ?? null
            ],
            [
                'num' => '06',
                'icon' => 'fas fa-award',
                'title' => $isAr ? 'الدروس المستفادة (Key Takeaways)' : 'Key Takeaways',
                'content' => $case->takeaways ?? null
            ],
        ];

        // تصفية المراحل التي تحتوي على محتوى فعلي فقط
        $stages = array_filter($allStages, function ($stage) {
            return !empty(trim(strip_tags($stage['content'] ?? '')));
        });
    @endphp

    <style>
        .case-overview-box {
            background: #fff;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 28px;
            border: 1px solid #eaecf0;
            box-shadow: 0 8px 25px rgba(16, 24, 40, 0.04);
        }
        .case-featured-img {
            width: 100%;
            max-height: 380px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 22px;
        }
        .stage-card {
            background: #fff;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 24px;
            border: 1px solid #eaecf0;
            border-{{ $isAr ? 'right' : 'left' }}: 4px solid #b5945b;
            box-shadow: 0 8px 25px rgba(16, 24, 40, 0.04);
        }
        .stage-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 14px;
        }
        .stage-icon-box {
            width: 46px;
            height: 46px;
            background: #1a2234;
            color: #d4af37;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .stage-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 20px;
            margin: 0;
        }
        .stage-body {
            color: #475467;
            font-size: 15.5px;
            line-height: 1.85;
        }
        .case-sidebar-box {
            background: #fff;
            border-radius: 14px;
            padding: 28px;
            border: 1px solid #eaecf0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: sticky;
            top: 100px;
        }
        .sidebar-scope-list {
            list-style: none;
            padding: 0;
            margin: 10px 0 0;
        }
        .sidebar-scope-list li {
            font-size: 13.5px;
            color: #344054;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sidebar-scope-list li i {
            color: #b5945b;
            font-size: 12px;
        }
    </style>

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2" id="page"
             style="background-image: url({{ getfile(!empty($case->image) ? $case->image : ($settings['Portfolio_image'] ?? $settings['contact_img'])) }}); {{ $dirStyle }}">
        <div class="overlay" style="background: linear-gradient(90deg, rgba(16, 24, 40, 0.92) 0%, rgba(16, 24, 40, 0.72) 100%) !important;"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-10">
                    <div class="banner">
                        <h1>{{ $case->title }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li><a href="{{ route('case_studies') }}">{{ $isAr ? 'دراسات الحالة' : 'Case Studies' }}</a></li>
                            @if(!empty($case->domain_name))
                                <li><i class="{{ $arrowIcon }}"></i></li>
                                <li>{{ $case->domain_name }}</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Case Study Dynamic Breakdown -->
    <section style="background: #f8f9fb; padding: 85px 0; {{ $dirStyle }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    {{-- الصورة والملخص التنفيذي للدراسة --}}
                    @if(!empty($case->image) || !empty($case->summary))
                        <div class="case-overview-box">
                            @if(!empty($case->image))
                                <img src="{{ getfile($case->image) }}" alt="{{ $case->title }}" class="case-featured-img">
                            @endif
                            @if(!empty($case->summary))
                                <h4 style="color: #1a2234; font-weight: 700; margin-bottom: 12px;">
                                    {{ $isAr ? 'نظرة عامة على الدراسة' : 'Executive Overview' }}
                                </h4>
                                <div class="stage-body">
                                    {!! nl2br(e($case->summary)) !!}
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- المراحل الديناميكية --}}
                    @foreach($stages as $stage)
                        <div class="stage-card">
                            <div class="stage-header">
                                <div class="stage-icon-box">
                                    <i class="{{ $stage['icon'] }}"></i>
                                </div>
                                <h3 class="stage-title">{{ $stage['title'] }}</h3>
                            </div>
                            <div class="stage-body">
                                {!! $stage['content'] !!}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- الشريط الجانبي -->
                <div class="col-lg-4">
                    <div class="case-sidebar-box">
                        @if(!empty($case->domain_name))
                            <span style="background: #1a2234; color: #d4af37; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-block;">
                                {{ $case->domain_name }}
                            </span>
                        @endif

                        <h4 class="mt-3 mb-3" style="color: #1a2234; font-weight: 700;">
                            {{ $isAr ? 'ملخص نطاق العمل' : 'Engagement Summary' }}
                        </h4>

                        <ul style="list-style: none; padding: 0; margin-bottom: 25px; color: #475467; font-size: 14px;">
                            @if(!empty($case->sector))
                                <li class="mb-2 pb-2 border-bottom">
                                    <strong>{{ $isAr ? 'القطاع:' : 'Sector:' }}</strong>
                                    {{ $case->sector }}
                                </li>
                            @endif
                            <li class="mb-2 pb-2 border-bottom">
                                <strong>{{ $isAr ? 'نوع الدراسة:' : 'Type:' }}</strong>
                                {{ $case->is_illustrative ? ($isAr ? 'نموذج استشاري توضيحي' : 'Illustrative Case Study') : ($isAr ? 'مشروع استشاري' : 'Client Engagement') }}
                            </li>
                            @if(count($case->scope_list) > 0)
                                <li class="pt-1">
                                    <strong>{{ $isAr ? 'مجالات العمل:' : 'Scope of Work:' }}</strong>
                                    <ul class="sidebar-scope-list">
                                        @foreach($case->scope_list as $scope)
                                            <li><i class="fas fa-check-circle"></i> <span>{{ $scope }}</span></li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endif
                        </ul>

                        <div style="background: #1a2234; padding: 22px; border-radius: 12px; color: #fff; text-align: center;">
                            <h5 style="color: #fff; font-weight: 700; margin-bottom: 10px;">
                                {{ $isAr ? 'تحتاج حلاً مشابهاً لشركتك؟' : 'Need a Similar Solution?' }}
                            </h5>
                            <p style="color: #d0d5dd; font-size: 13.5px; margin-bottom: 18px;">
                                {{ $isAr ? 'تواصل مع خبرائنا لوضع خطة عمل مخصصة لشركتك.' : 'Connect with our advisors to build a tailored roadmap.' }}
                            </p>
                            <a href="{{ route('contact_us') }}" style="background: #b5945b; color: #fff; padding: 11px 24px; border-radius: 6px; font-weight: 600; display: block; text-decoration: none;">
                                {{ __('front.request_now') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection