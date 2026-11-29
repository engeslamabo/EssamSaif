@extends('frontend.layout.index')

@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';

        $defaultCategories = [
            ['slug' => 'restructuring', 'title' => $isAr ? 'إعادة الهيكلة المالية والإدارية' : 'Financial & Corporate Restructuring'],
            ['slug' => 'strategic-planning', 'title' => $isAr ? 'التخطيط الاستراتيجي' : 'Strategic Planning'],
            ['slug' => 'feasibility', 'title' => $isAr ? 'دراسات الجدوى والاستثمار' : 'Investment & Feasibility'],
            ['slug' => 'governance', 'title' => $isAr ? 'الحوكمة وإدارة المخاطر' : 'Governance & Risk Management'],
            ['slug' => 'ma', 'title' => $isAr ? 'الاندماج والاستحواذ' : 'Mergers & Acquisitions'],
            ['slug' => 'operational-excellence', 'title' => $isAr ? 'تطوير الأداء التشغيلي' : 'Operational Excellence'],
        ];
    @endphp

    <style>
        .case-banner .overlay {
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.92) 0%, rgba(16, 24, 40, 0.72) 100%) !important;
        }
        .case-studies-section {
            background-color: #f8f9fb;
            padding: 90px 0;
        }
        .case-intro-box {
            max-width: 820px;
            margin: 0 auto 45px;
            text-align: center;
        }
        .case-intro-badge {
            display: inline-block;
            color: #b5945b;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .case-intro-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 32px;
            margin-bottom: 16px;
        }
        .case-intro-desc {
            color: #475467;
            font-size: 16px;
            line-height: 1.85;
        }

        .case-filter-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 45px;
        }
        .case-filter-btn {
            background: #ffffff;
            color: #344054;
            border: 1px solid #d0d5dd;
            padding: 10px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .case-filter-btn:hover,
        .case-filter-btn.active {
            background: #1a2234;
            color: #ffffff;
            border-color: #1a2234;
            box-shadow: 0 6px 16px rgba(26, 34, 52, 0.15);
        }

        .case-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            border: 1px solid #eaecf0;
            border-top: 4px solid #b5945b;
            box-shadow: 0 12px 32px rgba(16, 24, 40, 0.05);
            transition: all 0.35s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .case-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 22px 45px rgba(26, 34, 52, 0.10);
            border-color: #b5945b;
        }
        .case-card-img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-bottom: 1px solid #eaecf0;
        }
        .case-card-body {
            padding: 28px 28px 0;
        }
        .case-card-badges {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .badge-domain {
            background: #1a2234;
            color: #d4af37;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 6px;
        }
        .badge-illustrative {
            background: #f8f6f2;
            color: #8c6d3b;
            border: 1px solid rgba(181, 148, 91, 0.4);
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .case-card-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 20px;
            line-height: 1.45;
            margin-bottom: 12px;
        }
        .case-card-summary {
            color: #475467;
            font-size: 14.5px;
            line-height: 1.75;
            margin-bottom: 20px;
        }
        .case-scope-box {
            background: #f9fafb;
            border-radius: 10px;
            padding: 16px 18px;
            margin-bottom: 22px;
            border-{{ $isAr ? 'right' : 'left' }}: 3px solid #b5945b;
        }
        .case-scope-title {
            font-size: 13px;
            font-weight: 700;
            color: #1a2234;
            margin-bottom: 10px;
            display: block;
        }
        .case-scope-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .case-scope-list li {
            font-size: 13.5px;
            color: #344054;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .case-scope-list li:last-child {
            margin-bottom: 0;
        }
        .case-scope-list li i {
            color: #b5945b;
            font-size: 12px;
        }
        .case-card-footer {
            padding: 16px 28px 24px;
            border-top: 1px solid #f2f4f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .case-read-btn {
            color: #1a2234;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.25s ease;
        }
        .case-read-btn:hover {
            color: #b5945b;
        }
        .case-disclaimer-note {
            margin-top: 45px;
            padding: 16px 24px;
            background: #fff;
            border: 1px dashed #d0d5dd;
            border-radius: 10px;
            text-align: center;
            color: #667085;
            font-size: 13.5px;
        }
    </style>

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2 case-banner" id="page"
             style="background-image: url({{ getfile($settings['Portfolio_image'] ?? $settings['contact_img']) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="banner">
                        <h1>{{ $isAr ? 'دراسات الحالة والنجاحات الاستشارية' : 'Case Studies & Business Transformation' }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ $isAr ? 'دراسات الحالة' : 'Case Studies' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Case Studies Section -->
    <section class="case-studies-section" style="{{ $dirStyle }}">
        <div class="container">

            <!-- المقدمة التعريفية -->
            <div class="case-intro-box">
                <span class="case-intro-badge">
                    {{ $isAr ? 'منهجيتنا في صناعة الأثر' : 'PROVEN ADVISORY METHODOLOGY' }}
                </span>
                <h2 class="case-intro-title">
                    {{ $isAr ? 'دراسات الحالة والنجاحات الاستشارية' : 'Case Studies & Business Transformation' }}
                </h2>
                <p class="case-intro-desc">
                    {{ $isAr
                        ? 'نؤمن بأن القيمة الحقيقية للاستشارات لا تكمن فقط في تقديم التوصيات، بل في تحويل التحديات إلى فرص للنمو والنجاح. نستعرض من خلال دراسات الحالة منهجيتنا في تحليل التحديات المؤسسية، وتطوير الحلول الاستراتيجية والمالية، ومساعدة الشركات على تحقيق نتائج مستدامة وقابلة للقياس.'
                        : 'We believe the true value of consulting lies not merely in offering recommendations, but in transforming challenges into sustainable growth opportunities. Through our case studies, we showcase our methodology in diagnosing corporate challenges, crafting financial and strategic solutions, and delivering measurable results.' }}
                </p>
            </div>

            <!-- شريط التصنيفات الستة -->
            <div class="case-filter-bar">
                <button type="button" class="case-filter-btn active" data-filter="all">
                    {{ $isAr ? 'جميع المجالات' : 'All Domains' }}
                </button>
                @foreach($defaultCategories as $cat)
                    <button type="button" class="case-filter-btn" data-filter="{{ $cat['slug'] }}">
                        {{ $cat['title'] }}
                    </button>
                @endforeach
            </div>

            <!-- شبكة بطاقات دراسات الحالة الديناميكية -->
            <div class="row" id="caseStudiesGrid">
                @forelse($caseStudies as $case)
                    <div class="col-md-6 col-lg-6 mb-4 case-item" data-category="{{ $case->category_slug ?? 'restructuring' }}">
                        <div class="case-card">
                            <div>
                                @if(!empty($case->image))
                                    <a href="{{ route('case_studies.show', $case->id) }}">
                                        <img src="{{ getfile($case->image) }}" alt="{{ $case->title }}" class="case-card-img">
                                    </a>
                                @endif

                                <div class="case-card-body">
                                    <div class="case-card-badges">
                                        @if(!empty($case->domain_name))
                                            <span class="badge-domain">{{ $case->domain_name }}</span>
                                        @endif
                                        @if($case->is_illustrative)
                                            <span class="badge-illustrative">
                                                {{ $isAr ? 'نموذج استشاري توضيحي' : 'Illustrative Case Study' }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="case-card-title">
                                        <a href="{{ route('case_studies.show', $case->id) }}" style="color: inherit; text-decoration: none;">
                                            {{ $case->title }}
                                        </a>
                                    </h3>

                                    @if(!empty($case->summary))
                                        <p class="case-card-summary">{{ \Illuminate\Support\Str::limit(strip_tags($case->summary), 180) }}</p>
                                    @endif

                                    @if(count($case->scope_list) > 0)
                                        <div class="case-scope-box">
                                            <span class="case-scope-title">{{ $isAr ? 'مجالات العمل:' : 'Scope of Work:' }}</span>
                                            <ul class="case-scope-list">
                                                @foreach($case->scope_list as $scope)
                                                    <li><i class="fas fa-check-circle"></i> <span>{{ $scope }}</span></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="case-card-footer">
                                <a href="{{ route('case_studies.show', $case->id) }}" class="case-read-btn">
                                    <span>{{ $isAr ? 'استعراض تفاصيل الدراسة الكاملة' : 'Explore Full Case Study' }}</span>
                                    <i class="fas fa-arrow-{{ $isAr ? 'left' : 'right' }}"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted" style="font-size: 16px;">
                            {{ $isAr ? 'لا توجد دراسات حالة منشورة حالياً.' : 'No case studies published yet.' }}
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- تنويه الشفافية والاحترافية -->
            <div class="case-disclaimer-note">
                <i class="fas fa-info-circle" style="color: #b5945b;"></i>
                {{ $isAr
                    ? 'ملاحظة: النماذج التوضيحية المعروضة تهدف إلى بيان منهجية العمل الاستشارية وأطر التحليل المتبعة لدينا، مع الالتزام التام بسرية بيانات عملائنا.'
                    : 'Note: Illustrative case studies demonstrate our consulting frameworks and analytical methodology while strictly preserving client confidentiality.' }}
            </div>
        </div>
    </section>

    <!-- :: Executive CTA -->
    <section style="background: linear-gradient(135deg, #1a2234 0%, #26334d 100%); padding: 65px 0; color: #fff; text-align: center; {{ $dirStyle }}">
        <div class="container">
            <h2 style="color: #fff; font-weight: 700; margin-bottom: 14px;">
                {{ $isAr ? 'هل تواجه شركتك تحدياً مشابهاً؟' : 'Is Your Organization Facing a Similar Challenge?' }}
            </h2>
            <p style="color: #d0d5dd; max-width: 640px; margin: 0 auto 28px; font-size: 16px;">
                {{ $isAr
                    ? 'دعنا نناقش كيف يمكن لمنهجيتنا الاستشارية مساعدة شركتك على تجاوز التحديات وتحقيق نتائج ملموسة.'
                    : 'Let’s discuss how our advisory framework can help your company overcome obstacles and achieve measurable outcomes.' }}
            </p>
            <a href="{{ route('contact_us') }}" style="background: #b5945b; color: #fff; padding: 14px 36px; border-radius: 6px; font-weight: 600; display: inline-block; text-decoration: none;">
                {{ __('front.contact_us') }}
            </a>
        </div>
    </section>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        $('.case-filter-btn').on('click', function () {
            $('.case-filter-btn').removeClass('active');
            $(this).addClass('active');

            var selectedFilter = $(this).data('filter');
            if (selectedFilter === 'all') {
                $('.case-item').fadeIn(250);
            } else {
                $('.case-item').hide();
                $('.case-item[data-category="' + selectedFilter + '"]').fadeIn(250);
            }
        });
    });
</script>
@endsection