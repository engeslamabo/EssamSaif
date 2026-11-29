@extends('frontend.layout.index')
@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
    @endphp

    <style>
        /* تحسين تباين البانر العلوي */
        .contact-banner .overlay {
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.90) 0%, rgba(16, 24, 40, 0.72) 100%) !important;
        }

        /* بطاقات معلومات التواصل */
        .contact-cards-wrapper {
            margin-bottom: 50px;
        }
        .exec-contact-card {
            background: #fff;
            border-radius: 14px;
            padding: 28px 22px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
            border-bottom: 3px solid #b5945b;
            text-align: center;
            transition: all 0.3s ease;
        }
        .exec-contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(181, 148, 91, 0.15);
        }
        .exec-contact-icon {
            width: 58px;
            height: 58px;
            background: #1a2234;
            color: #d4af37;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 22px;
        }
        .exec-contact-card h5 {
            color: #1a2234;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .exec-contact-card a,
        .exec-contact-card p {
            color: #475467;
            font-size: 15px;
            font-weight: 500;
            margin: 0;
            display: block;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .exec-contact-card a:hover {
            color: #b5945b;
        }

        /* حاوية النموذج والخريطة */
        .contact-form-card {
            background: #fff;
            border-radius: 16px;
            padding: 38px 32px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
            height: 100%;
        }
        .contact-form-badge {
            display: inline-block;
            color: #b5945b;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .contact-form-title {
            color: #1a2234;
            font-weight: 700;
            font-size: 26px;
            margin-bottom: 10px;
        }
        .contact-form-subtitle {
            color: #667085;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 26px;
        }
        .contact-form-card .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #344054;
            margin-bottom: 6px;
            display: block;
        }
        .contact-form-card .form-control {
            height: 48px;
            border-radius: 8px;
            border: 1px solid #d0d5dd;
            padding: 10px 15px;
            font-size: 14px;
            color: #101828;
            background: #fcfcfd;
            box-shadow: none;
            transition: all 0.25s ease;
        }
        .contact-form-card .form-control:focus {
            border-color: #b5945b;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(181, 148, 91, 0.15);
        }
        .contact-form-card textarea.form-control {
            height: auto;
            resize: none;
        }
        .btn-send-inquiry {
            background: #b5945b;
            color: #fff !important;
            border: none;
            padding: 14px 36px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-send-inquiry:hover {
            background: #9c7d48;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(181, 148, 91, 0.28);
        }

        /* صندوق الخريطة ومواعيد العمل */
        .map-wrapper-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .map-wrapper-card iframe {
            width: 100% !important;
            height: 100% !important;
            min-height: 380px;
            border: 0;
            flex-grow: 1;
        }
        .office-hours-bar {
            background: #1a2234;
            color: #fff;
            padding: 20px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            border-top: 3px solid #b5945b;
        }
        .btn-whatsapp-direct {
            background: #25D366;
            color: #fff !important;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: opacity 0.2s ease;
        }
        .btn-whatsapp-direct:hover {
            opacity: 0.9;
        }
    </style>

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2 contact-banner" id="page"
             style="background-image: url({{ getfile($settings['contact_img']) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="banner">
                        <h1>{{ __('front.contact_us') }}</h1>
                        <ul>
                            <li><a href='/'>{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ __('front.contact_us') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Contact Us Section -->
    <section class="contact-us py-100" style="background-color: #f8f9fb; {{ $dirStyle }}">
        <div class="container">

            <!-- بطاقات التواصل السريع -->
            <div class="contact-cards-wrapper">
                <div class="row">
                    <!-- الهاتف -->
                    <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                        <div class="exec-contact-card">
                            <div class="exec-contact-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <h5>{{ $isAr ? 'الهاتف المباشر' : 'Direct Phone' }}</h5>
                            <a href="tel:{{ $settings['phone'] }}" dir="ltr">{{ $settings['sales'] ?? $settings['phone'] }}</a>
                        </div>
                    </div>

                    <!-- البريد الإلكتروني -->
                    <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                        <div class="exec-contact-card">
                            <div class="exec-contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h5>{{ $isAr ? 'البريد الإلكتروني' : 'Official Email' }}</h5>
                            <a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a>
                        </div>
                    </div>

                    <!-- المقر الرئيسي -->
                    @foreach($addresses as $address)
                        <div class="col-md-12 col-lg-6">
                            <div class="exec-contact-card">
                                <div class="exec-contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <h5>{{ $isAr ? 'مقر الشركة' : 'Headquarters' }}</h5>
                                <p>{{ $address['address'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- نموذج التواصل + الخريطة -->
            <div class="row">
                <!-- نموذج المراسلة -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="contact-form-card">
                        <span class="contact-form-badge">
                            {{ $isAr ? 'نحن هنا لمساعدتك' : 'GET IN TOUCH' }}
                        </span>
                        <h3 class="contact-form-title">
                            {{ $isAr ? 'ابدأ حواراً مع مستشارينا' : 'Start a Conversation with Our Advisors' }}
                        </h3>
                        <p class="contact-form-subtitle">
                            {{ $isAr
                                ? 'يسعد فريقنا باستقبال استفساراتكم باللغتين العربية والإنجليزية، وسنقوم بالرد عليكم في أقرب وقت لتحديد موعد مناسب.'
                                : 'Our advisory team welcomes your inquiries in both English and Arabic, and will respond promptly to assist you.' }}
                        </p>

                        <form class="inner-add-comments form-contact-2" method="post" action="{{ route('post_contact') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ $isAr ? 'الاسم بالكامل *' : 'Full Name *' }}</label>
                                    <input name="name" type="text" id="name" class="form-control" required
                                           placeholder="{{ $isAr ? 'أدخل اسمك الكريم' : 'e.g. Mohamed Ali' }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ $isAr ? 'اسم الشركة (اختياري)' : 'Company Name (Optional)' }}</label>
                                    <input name="company" type="text" id="company" class="form-control"
                                           placeholder="{{ $isAr ? 'اسم شركتك أو مؤسستك' : 'Your Organization' }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ $isAr ? 'رقم الهاتف / واتساب *' : 'Phone / WhatsApp *' }}</label>
                                    <input name="phone" type="tel" id="phone" required class="form-control"
                                           placeholder="{{ $isAr ? '+20 1X XXXX XXXX' : '+20 1X XXXX XXXX' }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ $isAr ? 'البريد الإلكتروني *' : 'Business Email *' }}</label>
                                    <input name="email" id="email" type="email" class="form-control" required
                                           placeholder="{{ $isAr ? 'name@company.com' : 'name@company.com' }}">
                                </div>

                                <div class="col-12 mb-4">
                                    <label class="form-label">{{ $isAr ? 'تفاصيل الاستفسار *' : 'Your Message / Inquiry *' }}</label>
                                    <textarea name="message" rows="4" id="message" class="form-control" required
                                              placeholder="{{ $isAr ? 'اكتب تفاصيل استفسارك أو الخدمة الاستشارية التي تبحث عنها...' : 'Tell us about your business goals or consulting needs...' }}"></textarea>
                                </div>

                                <div class="col-12">
                                    <button onclick="save_form($(this),event)" type="button" class="btn-send-inquiry">
                                        {{ __('front.contact_form') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- الخريطة + مواعيد العمل + واتساب -->
                <div class="col-lg-6">
                    <div class="map-wrapper-card">
                        {!! $settings['map'] !!}

                        <div class="office-hours-bar">
                            <div>
                                <div style="font-size: 13px; color: #d4af37; font-weight: 700;">
                                    <i class="far fa-clock"></i> {{ $isAr ? 'مواعيد العمل الرسمية' : 'Working Hours' }}
                                </div>
                                <div style="font-size: 13px; color: #e4e7ec; margin-top: 2px;">
                                    {{ $isAr ? 'الأحد - الخميس: 9:00 صباحاً - 5:00 مساءً' : 'Sun - Thu: 9:00 AM - 5:00 PM' }}
                                </div>
                            </div>

                            @if(!empty($settings['whatsapp']))
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp']) }}"
                                   target="_blank" class="btn-whatsapp-direct">
                                    <i class="fab fa-whatsapp" style="font-size: 16px;"></i>
                                    {{ $isAr ? 'تواصل عبر واتساب' : 'Chat on WhatsApp' }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection