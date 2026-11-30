@extends('frontend.layout.index')

@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
        $jobTitle = $row['title'] ?? ($isAr ? 'تفاصيل الوظيفة' : 'Job Details');
    @endphp

    <style>
        .job-detail-banner .overlay {
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.92) 0%, rgba(16, 24, 40, 0.72) 100%) !important;
        }
        .job-details-section {
            background-color: #f8f9fb;
            padding: 85px 0;
        }
        .job-description-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eaecf0;
            box-shadow: 0 12px 35px rgba(16, 24, 40, 0.05);
        }
        .job-cover-img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-bottom: 3px solid #b5945b;
        }
        .job-content-body {
            padding: 38px 36px;
        }
        .job-meta-bar {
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
        .job-meta-bar i {
            color: #b5945b;
        }
        .job-main-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 28px;
            margin-bottom: 20px;
        }
        .job-rich-desc {
            color: #344054;
            font-size: 16px;
            line-height: 1.9;
        }
        .job-rich-desc h3,
        .job-rich-desc h4 {
            color: #1a2234;
            font-weight: 700;
            margin-top: 24px;
            margin-bottom: 12px;
        }
        .job-rich-desc ul {
            padding-{{ $isAr ? 'right' : 'left' }}: 22px;
            margin-bottom: 18px;
        }
        .job-rich-desc li {
            margin-bottom: 8px;
        }

        /* بطاقة نموذج التقديم الجانبية */
        .job-apply-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 34px 28px;
            border: 1px solid #eaecf0;
            border-top: 4px solid #b5945b;
            box-shadow: 0 15px 40px rgba(16, 24, 40, 0.06);
            position: sticky;
            top: 100px;
        }
        .apply-badge {
            display: inline-block;
            color: #b5945b;
            font-weight: 700;
            font-size: 12.5px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .apply-card-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 10px;
        }
        .apply-card-sub {
            color: #667085;
            font-size: 14px;
            line-height: 1.65;
            margin-bottom: 24px;
        }
        .job-apply-card .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #344054;
            margin-bottom: 7px;
        }
        .job-apply-card .form-control {
            height: 48px;
            border-radius: 8px;
            border: 1px solid #d0d5dd;
            padding: 10px 14px;
            font-size: 14px;
            color: #101828;
            background: #fcfcfd;
            box-shadow: none;
            transition: all 0.25s ease;
        }
        .job-apply-card .form-control:focus {
            border-color: #b5945b;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(181, 148, 91, 0.15);
        }

        /* تصميم مخصص لحقل رفع السيرة الذاتية */
        .cv-upload-zone {
            border: 2px dashed #d0d5dd;
            border-radius: 10px;
            padding: 22px 16px;
            text-align: center;
            background: #f9fafb;
            cursor: pointer;
            transition: all 0.25s ease;
            position: relative;
        }
        .cv-upload-zone:hover,
        .cv-upload-zone.has-file {
            border-color: #b5945b;
            background: #f8f6f2;
        }
        .cv-upload-zone i {
            font-size: 26px;
            color: #b5945b;
            margin-bottom: 8px;
            display: block;
        }
        .cv-upload-text {
            font-size: 13.5px;
            font-weight: 600;
            color: #1a2234;
            display: block;
        }
        .cv-upload-hint {
            font-size: 12px;
            color: #667085;
            margin-top: 4px;
            display: block;
        }
        .cv-upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .btn-submit-application {
            background: #1a2234;
            color: #ffffff !important;
            border: none;
            width: 100%;
            padding: 14px 24px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
        }
        .btn-submit-application:hover {
            background: #b5945b;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(181, 148, 91, 0.25);
        }
        @media (max-width: 767px) {
            .job-content-body {
                padding: 26px 20px;
            }
            .job-main-title {
                font-size: 22px;
            }
        }
    </style>

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2 job-detail-banner" id="page"
             style="background-image: url({{ getfile(!empty($row['image']) ? $row['image'] : ($settings['contact_img'] ?? 0)) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-10">
                    <div class="banner">
                        <h1>{{ $jobTitle }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li><a href="{{ route('all_jobs') }}">{{ $isAr ? 'الوظائف' : 'Careers' }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ $jobTitle }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Job Details & Application Form -->
    <section class="job-details-section" style="{{ $dirStyle }}">
        <div class="container">
            <div class="row">
                <!-- العمود الأيمن/الأيسر: تفاصيل الوظيفة -->
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <div class="job-description-card">
                        @if(!empty($row['image']))
                            <img class="job-cover-img" src="{{ getfile($row['image']) }}" alt="{{ $jobTitle }}">
                        @endif

                        <div class="job-content-body">
                            <div class="job-meta-bar">
                                <span style="background: #1a2234; color: #d4af37; padding: 4px 12px; border-radius: 6px; font-weight: 700; font-size: 12px;">
                                    {{ $isAr ? 'فرصة وظيفية' : 'Open Position' }}
                                </span>
                                <span><i class="fas fa-map-marker-alt"></i> {{ $isAr ? 'القاهرة، مصر' : 'Cairo, Egypt' }}</span>
                                @if(!empty($row['created_at']))
                                    <span><i class="far fa-calendar-alt"></i> {{ $row['created_at']->format('d M, Y') }}</span>
                                @endif
                            </div>

                            <h2 class="job-main-title">{{ $jobTitle }}</h2>

                            <div class="job-rich-desc">
                                {!! $row['description'] !!}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- العمود الجانبي: نموذج التقديم -->
                <div class="col-lg-5">
                    <div class="job-apply-card">
                        <span class="apply-badge">
                            {{ $isAr ? 'انضم إلى فريقنا' : 'JOIN OUR TEAM' }}
                        </span>
                        <h3 class="apply-card-title">
                            {{ $isAr ? 'التقديم على هذه الوظيفة' : 'Apply for this Position' }}
                        </h3>
                        <p class="apply-card-sub">
                            {{ $isAr
                                ? 'يرجى إدخال اسمك وإرفاق سيرتك الذاتية المحدثة، وسيقوم فريق الموارد البشرية بمراجعة طلبك والتواصل معك.'
                                : 'Please enter your full name and attach your updated CV. Our HR team will review your application promptly.' }}
                        </p>

                        <form class="comment-form" enctype="multipart/form-data" action="{{ route('save_job') }}" id="commentform" method="post">
                            @csrf
                            <input type="hidden" name="job_id" value="{{ $row['id'] }}">

                            <div class="mb-3">
                                <label class="form-label" for="name">
                                    {{ $isAr ? 'الاسم بالكامل *' : 'Full Name *' }}
                                </label>
                                <input type="text" name="name" id="name" class="form-control" required
                                       placeholder="{{ $isAr ? 'أدخل اسمك بالكامل' : 'Enter your full name' }}">
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="cv">
                                    {{ $isAr ? 'السيرة الذاتية (CV) *' : 'Resume / CV *' }}
                                </label>
                                <div class="cv-upload-zone" id="cvDropZone">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span class="cv-upload-text" id="cvFileName">
                                        {{ $isAr ? 'اضغط هنا لاختيار ملف السيرة الذاتية' : 'Click to upload your CV' }}
                                    </span>
                                    <span class="cv-upload-hint">PDF, DOC, DOCX</span>
                                    <input type="file" name="cv" id="cv" accept=".pdf,.doc,.docx" required>
                                </div>
                            </div>

                            <button onclick="save_form($(this),event)" type="button" class="btn-submit-application" id="submit">
                                {{ $isAr ? 'إرسال طلب التوظيف' : 'Submit Application' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        // إظهار اسم ملف السيرة الذاتية فور اختياره
        $('#cv').on('change', function () {
            var fileName = $(this).val().split('\\').pop();
            if (fileName) {
                $('#cvFileName').text(fileName);
                $('#cvDropZone').addClass('has-file');
            }
        });
    });
</script>
@endsection