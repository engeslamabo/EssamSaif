@extends('frontend.layout.index')

@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
        $pageTitle = $isAr ? 'الوظائف والفرص المهنية' : 'Careers';
    @endphp

    <style>
        /* 1. البانر العلوي */
        .careers-hero {
            position: relative;
            background-size: cover;
            background-position: center;
            padding: 130px 0 110px;
            color: #ffffff;
        }
        .careers-hero .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.92) 0%, rgba(16, 24, 40, 0.68) 100%);
        }
        .careers-hero .container {
            position: relative;
            z-index: 2;
        }
        .careers-hero h1 {
            font-size: 42px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 18px;
        }
        .careers-hero p {
            font-size: 17px;
            line-height: 1.8;
            color: #e4e7ec;
            max-width: 580px;
            margin-bottom: 0;
        }

        /* 2. قسم جوهر العمل (People Business) */
        .people-business-sec {
            background: #ffffff;
            padding: 90px 0;
        }
        .people-business-sec h2 {
            color: #1a2234;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 28px;
        }
        .people-business-sec p {
            color: #475467;
            font-size: 15.5px;
            line-height: 1.85;
        }
        .btn-exec-gold {
            display: inline-block;
            background: #b5945b;
            color: #ffffff !important;
            padding: 12px 32px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 14.5px;
            text-decoration: none !important;
            margin-top: 22px;
            transition: all 0.3s ease;
        }
        .btn-exec-gold:hover {
            background: #9c7d48;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(181, 148, 91, 0.25);
        }

        /* 3. قسم الحياة في الشركة (الخلفية الكحلية + 3 صور) */
        .life-at-sec {
            background: linear-gradient(135deg, #141c2e 0%, #1f2b47 100%);
            padding: 90px 0;
            color: #ffffff;
        }
        .life-badge {
            color: #d4af37;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.8px;
            margin-bottom: 10px;
            display: block;
        }
        .life-at-sec h2 {
            color: #ffffff;
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .life-at-sec p {
            color: #d0d5dd;
            font-size: 15.5px;
            line-height: 1.85;
        }
        .life-gallery-card {
            border-radius: 12px;
            overflow: hidden;
            height: 250px;
            border: 1px solid rgba(181, 148, 91, 0.3);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }
        .life-gallery-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s ease;
        }
        .life-gallery-card:hover img {
            transform: scale(1.06);
        }

        /* 4. قسم التقديم والبحث عن الوظائف */
        .apply-now-sec {
            background: #f8f9fb;
            padding: 90px 0;
        }
        .apply-now-sec h2 {
            color: #1a2234;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .job-search-box {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #eaecf0;
            box-shadow: 0 8px 25px rgba(16, 24, 40, 0.04);
            margin: 30px 0 35px;
        }
        .job-card-item {
            background: #ffffff;
            border-radius: 14px;
            padding: 26px 28px;
            margin-bottom: 18px;
            border: 1px solid #eaecf0;
            border-{{ $isAr ? 'right' : 'left' }}: 4px solid #b5945b;
            box-shadow: 0 6px 20px rgba(16, 24, 40, 0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            transition: all 0.3s ease;
        }
        .job-card-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(26, 34, 52, 0.08);
        }
        .job-card-title {
            color: #1a2234;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .job-card-meta {
            color: #667085;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .job-card-meta i {
            color: #b5945b;
        }
        .btn-apply-job {
            background: #1a2234;
            color: #ffffff !important;
            padding: 10px 26px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none !important;
            transition: all 0.25s ease;
        }
        .btn-apply-job:hover {
            background: #b5945b;
        }
    </style>

    <!-- :: 1. Hero Banner -->
    <section class="careers-hero" style="background-image: url({{ getfile($settings['contact_img'] ?? 0) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <h1>{{ $pageTitle }}</h1>
                    <p>
                        {{ $isAr
                            ? 'في ES Essam Saif Consulting، ندعمك في رحلتك لبناء مسيرة مهنية استشارية مؤثرة. انضم إلينا وكن جزءاً من فريق يصنع فارقاً حقيقياً في عالم الأعمال.'
                            : 'At ES Essam Saif Consulting, we want to support you on your journey to create an impactful career. Join us and you too can do work that matters.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- :: 2. We are a people business at heart -->
    <section class="people-business-sec" style="{{ $dirStyle }}">
        <div class="container">
            <h2>
                {{ $isAr ? 'نحن نؤمن بأن الإنسان هو جوهر النجاح' : 'We are a people business at heart' }}
            </h2>
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p>
                        {{ $isAr
                            ? 'إن استقطاب الكفاءات المتميزة ودعمها بأحدث المنهجيات والأدوات الاستشارية هو أعظم أصولنا. في بيئة أعمال سريعة التغير، أصبحت العلاقات القوية والعمل الجماعي المتكامل أكثر أهمية من أي وقت مضى.'
                            : 'Bringing the right people, supported by the right technology to the table is our greatest asset. In a rapidly changing environment, strong relationships and connectivity are needed now more than ever.' }}
                    </p>
                </div>
                <div class="col-md-6">
                    <p>
                        {{ $isAr
                            ? 'يمكنك هنا التعرف أكثر على هويتنا وما نقدمه لعملائنا، واكتشاف بيئة العمل داخل شركتنا والفرص المهنية المتاحة للنمو والتطور.'
                            : 'Here you can learn more about who we are and what we do. You can discover more about what it’s like to be a part of ES Essam Saif Consulting, and access career opportunities.' }}
                    </p>
                </div>
            </div>

            <div>
                <a href="{{ route('bio') }}" class="btn-exec-gold">
                    {{ $isAr ? 'من نحن' : 'Who we are' }}
                </a>
            </div>
        </div>
    </section>

    <!-- :: 3. Our people / Life at ES Essam Saif Consulting -->
    <section class="life-at-sec" style="{{ $dirStyle }}">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-5 mb-3 mb-lg-0">
                    <span class="life-badge">
                        {{ $isAr ? 'فريقنا وثقافتنا' : 'Our people' }}
                    </span>
                    <h2>
                        {{ $isAr ? 'الحياة في عصام سيف للاستشارات' : 'Life at ES Essam Saif Consulting' }}
                    </h2>
                </div>
                <div class="col-lg-7">
                    <p class="mb-0">
                        {{ $isAr
                            ? 'هل تبحث عن فريق يُخرج أفضل ما لديك؟ نحن نؤمن بأن العمل الجماعي والتعاون البنّاء يحققان أفضل النتائج. ولهذا نحرص باستمرار على ترسيخ ثقافة مؤسسية قائمة على الاحترام المتبادل وتبادل الخبرات لإلهام بعضنا البعض.'
                            : 'Looking for a team that brings the best out of you? Experience firsthand that teamwork and collaboration can produce better results. And that’s how we continue to refine and nurture a culture where we respect and inspire one another.' }}
                    </p>
                </div>
            </div>

            <!-- 3 صور لبيئة العمل -->
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="life-gallery-card">
                        <img src="{{ getfile($settings['contact_img'] ?? 0) }}" alt="Team Collaboration">
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="life-gallery-card">
                        <img src="{{ getfile($settings['Portfolio_image'] ?? ($settings['contact_img'] ?? 0)) }}" alt="Executive Advisory">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="life-gallery-card">
                        <img src="{{ getfile($settings['blog_img'] ?? ($settings['contact_img'] ?? 0)) }}" alt="Strategic Planning">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: 4. Apply now & Job Search -->
    <section class="apply-now-sec" id="jobs-list" style="{{ $dirStyle }}">
        <div class="container">
            <h2>{{ $isAr ? 'قدّم الآن' : 'Apply now' }}</h2>
            <p style="color: #475467; font-size: 16px;">
                {{ $isAr
                    ? 'اكتشف الفرص الوظيفية المتاحة لدينا وانضم إلى نخبة المستشارين.'
                    : 'Find opportunity everywhere. Explore open roles and join our consulting team.' }}
            </p>

            <!-- شريط البحث الفوري -->
            <div class="job-search-box">
                <div class="row align-items-center">
                    <div class="col-md-9 mb-3 mb-md-0">
                        <input type="text" id="careerSearchInput" class="form-control" style="height: 48px; border-radius: 8px;"
                               placeholder="{{ $isAr ? 'ابحث بالمسمى الوظيفي أو التخصص...' : 'Search by job title or department...' }}">
                    </div>
                    <div class="col-md-3">
                        <button type="button" id="careerSearchBtn" class="btn-exec-gold w-100 text-center" style="margin-top: 0; height: 48px; line-height: 24px; border: none; cursor: pointer;">
                            <i class="fas fa-search"></i> {{ $isAr ? 'بحث عن وظيفة' : 'Job search' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- قائمة الوظائف المتاحة من قاعدة البيانات -->
<div id="jobsContainer">
    @forelse($rows as $job)
        @php
            $jobTitle = $job->title ?? ($isAr ? 'وظيفة استشارية' : 'Consulting Role');
            $jobSlug = \Illuminate\Support\Str::slug($jobTitle) ?: 'job-' . $job->id;
        @endphp
        <div class="job-card-item job-filter-item">
            <div class="d-flex align-items-center" style="gap: 18px; flex: 1;">
                @if(!empty($job->image))
                    <img src="{{ getfile($job->image) }}" alt="{{ $jobTitle }}"
                         style="width: 72px; height: 72px; border-radius: 12px; object-fit: cover; border: 1px solid #eaecf0; flex-shrink: 0;">
                @endif
                <div>
                    <h4 class="job-card-title">{{ $jobTitle }}</h4>
                    @if(!empty($job->description))
                        <p style="color: #475467; font-size: 14px; line-height: 1.65; margin-bottom: 8px; max-width: 680px;">
                            {{ \Illuminate\Support\Str::limit(strip_tags($job->description), 140) }}
                        </p>
                    @endif
                    <div class="job-card-meta">
                        <span><i class="fas fa-map-marker-alt"></i> {{ $isAr ? 'القاهرة، مصر' : 'Cairo, Egypt' }}</span>
                        @if(!empty($job->created_at))
                            <span><i class="far fa-clock"></i> {{ $job->created_at->diffForHumans() }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div>
                <a href="{{ route('show_jobs', [$job->id, $jobSlug]) }}" class="btn-apply-job">
                    {{ $isAr ? 'تفاصيل الوظيفة والتقديم' : 'View & Apply' }}
                </a>
            </div>
        </div>
    @empty
        <div class="text-center py-5 bg-white rounded border">
            <p class="text-muted mb-3" style="font-size: 16px;">
                {{ $isAr
                    ? 'لا توجد شواغر معلنة حالياً، يمكنك إرسال سيرتك الذاتية وسنتواصل معك عند توفر فرصة مناسبة.'
                    : 'No open positions listed at the moment. Feel free to reach out and share your profile with our HR team.' }}
            </p>
            <a href="{{ route('contact_us') }}" class="btn-exec-gold" style="margin-top: 0;">
                {{ __('front.contact_us') }}
            </a>
        </div>
    @endforelse
</div>
        </div>
    </section>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        function filterJobs() {
            var keyword = $('#careerSearchInput').val().toLowerCase().trim();
            $('.job-filter-item').each(function () {
                var text = $(this).text().toLowerCase();
                $(this).toggle(text.indexOf(keyword) > -1);
            });
        }
        $('#careerSearchInput').on('keyup', filterJobs);
        $('#careerSearchBtn').on('click', filterJobs);
    });
</script>
@endsection