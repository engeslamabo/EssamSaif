@extends('frontend.layout.index')
@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
    @endphp

    <style>
        .service-detail-banner .overlay {
            background: linear-gradient(90deg, rgba(16, 24, 40, 0.90) 0%, rgba(16, 24, 40, 0.72) 100%) !important;
        }
        .service-main-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
        }
        .service-main-card .img-box img {
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .service-cta-box {
            background: linear-gradient(135deg, #1a2234 0%, #26334d 100%);
            border-radius: 12px;
            padding: 25px 30px;
            margin-top: 30px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            border-{{ $isAr ? 'right' : 'left' }}: 4px solid #b5945b;
        }
        .btn-request-service {
            background: #b5945b;
            color: #fff !important;
            padding: 12px 28px;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-request-service:hover {
            background: #9c7d48;
            transform: translateY(-2px);
        }
        .sidebar-shop .widget {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
        }
        .sidebar-shop .news-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.25s ease;
            margin-bottom: 10px;
        }
        .sidebar-shop .news-item:hover,
        .sidebar-shop .news-item.active-service {
            background: #f8f6f2;
            border-{{ $isAr ? 'right' : 'left' }}: 3px solid #b5945b;
        }
        .sidebar-shop .news-item img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
        }
        .custom-service-tabs .nav-link {
            color: #1a2234;
            font-weight: 600;
            border: none;
            border-bottom: 3px solid transparent;
            padding: 12px 20px;
        }
        .custom-service-tabs .nav-link.active {
            color: #b5945b;
            border-bottom-color: #b5945b;
            background: transparent;
        }
        /* تصميم المودال العصري */
.consulting-modal .modal-dialog {
    max-width: 540px;
}
.consulting-modal .modal-content {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    background: #ffffff;
}
.consulting-modal .modal-header-custom {
    background: linear-gradient(135deg, #1a2234 0%, #26334d 100%);
    padding: 24px 28px;
    color: #fff;
    position: relative;
    border-bottom: 3px solid #b5945b;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.consulting-modal .modal-header-custom .service-badge {
    display: inline-block;
    background: rgba(181, 148, 91, 0.2);
    color: #e0c084;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 6px;
}
.consulting-modal .modal-header-custom h4 {
    color: #fff;
    font-weight: 700;
    margin: 0;
    font-size: 20px;
}
.consulting-modal .btn-close-modal {
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: #fff;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    font-size: 20px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.25s ease;
}
.consulting-modal .btn-close-modal:hover {
    background: #b5945b;
    transform: rotate(90deg);
}
.consulting-modal .modal-body {
    padding: 28px;
}
.consulting-modal .form-group {
    margin-bottom: 16px;
}
.consulting-modal .form-label {
    font-size: 13px;
    font-weight: 600;
    color: #344054;
    margin-bottom: 6px;
    display: block;
}
.consulting-modal .form-control {
    height: 46px;
    border-radius: 8px;
    border: 1px solid #d0d5dd;
    padding: 10px 14px;
    font-size: 14px;
    color: #101828;
    transition: all 0.2s ease;
    box-shadow: none;
}
.consulting-modal .form-control:focus {
    border-color: #b5945b;
    box-shadow: 0 0 0 3px rgba(181, 148, 91, 0.15);
}
.consulting-modal textarea.form-control {
    height: auto;
    resize: none;
}
.consulting-modal .btn-submit-modal {
    width: 100%;
    background: #b5945b;
    color: #fff;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 8px;
}
.consulting-modal .btn-submit-modal:hover {
    background: #9c7d48;
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(181, 148, 91, 0.25);
}
    </style>

    <!-- :: Breadcrumb Header -->
    <section class="breadcrumb-header style-2 service-detail-banner" id="page"
             style="background-image: url({{ getfile($row['banner']) }}); {{ $dirStyle }}">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="banner">
                        <h1>{{ $row['title'] }}</h1>
                        <ul>
                            <li><a href='/'>{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            @if($row->category_id == 44)
                                <li><a href='/solutions/44'>{{ $isAr ? 'لماذا تختارنا' : 'Why Choose Us' }}</a></li>
                            @else
                                <li><a href='/solutions/2/Services'>{{ __('front.Services') }}</a></li>
                            @endif
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ $row['title'] }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- :: Service Details -->
    <section class="products-details py-100-70" style="{{ $dirStyle }}">
        <div class="container">
            <div class="row">
                <!-- المحتوى الرئيسي للخدمة -->
                <div class="col-lg-8 mb-4">
                    <div class="service-main-card">
                        <div class="row align-items-center">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="img-box">
                                    <img class="img-fluid w-100" src="{{ getfile($row['image']) }}" alt="{{ $row['title'] }}">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="text-box">
                                    <span style="color: #b5945b; font-weight: 700; font-size: 13px;">
                                        {{ $isAr ? 'خدماتنا الاستشارية' : 'OUR CONSULTING SERVICES' }}
                                    </span>
                                    <h2 class="title-product mt-1 mb-3" style="font-weight: 700; color: #1a2234;">
                                        {{ $row['title'] }}
                                    </h2>
                                    <div class="item-explain" style="line-height: 1.9; color: #475467; font-size: 16px;">
                                        {!! $row['description'] !!}
                                    </div>
                                </div>

                                @if(!empty($row['pdf']) || !empty($row['url']))
                                    <div class="row mt-3">
                                        @if(!empty($row['pdf']))
                                            <div class="col-md-6 mb-2">
                                                <a class="btn-1 btn-3 submit w-100 text-center" href="{{ getfile($row['pdf']) }}" target="_blank">
                                                    <span><i class="fa fa-file-pdf"></i> {{ $isAr ? 'تحميل ملف الخدمة (PDF)' : 'Download Brochure (PDF)' }}</span>
                                                </a>
                                            </div>
                                        @endif
                                        @if(!empty($row['url']))
                                            <div class="col-md-6 mb-2">
                                                <a class="btn-1 btn-3 submit w-100 text-center" href="{{ $row['url'] }}" target="_blank">
                                                    <span><i class="fa fa-external-link-alt"></i> {{ $isAr ? 'رابط الخدمة' : 'Service Link' }}</span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- صندوق طلب الخدمة المباشر -->
                        <div class="service-cta-box">
                            <div>
                                <h5 class="mb-1" style="color: #fff; font-weight: 700;">
                                    {{ $isAr ? 'هل تحتاج إلى تطبيق هذه الخدمة في شركتك؟' : 'Need this service tailored for your business?' }}
                                </h5>
                                <p class="mb-0" style="color: #d0d5dd; font-size: 14px;">
                                    {{ $isAr ? 'تواصل مع مستشارينا الآن للحصول على تقييم مبدئي وخطة عمل.' : 'Connect with our consultants now for an initial assessment.' }}
                                </p>
                            </div>
                            <button type="button" class="btn-request-service" onclick="openInquiryModal()">
                                {{ __('front.request_now') }}
                            </button>
                        </div>
                    </div>

                    <!-- التبويبات الإضافية (تظهر فقط في حال وجود بيانات) -->
                    @if(!empty($row['options']) && count($row['options']) > 0)
                        <div class="service-main-card mt-4">
                            <ul class="nav nav-tabs custom-service-tabs" id="descriptionTab" role="tablist">
                                @foreach($row['options'] as $index => $option)
                                    @php $tabId = 'tab-' . $index; @endphp
                                    <li class="nav-item" role="presentation">
                                        <button
                                            class="nav-link {{ $index == 0 ? 'active' : '' }}"
                                            id="{{ $tabId }}-tab"
                                            data-toggle="tab"
                                            data-bs-toggle="tab"
                                            data-target="#{{ $tabId }}"
                                            data-bs-target="#{{ $tabId }}"
                                            type="button"
                                            role="tab">
                                            {{ $option['title'] }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="tab-content mt-4" id="descriptionTabContent">
                                @foreach($row['options'] as $index => $option)
                                    @php $tabId = 'tab-' . $index; @endphp
                                    <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="{{ $tabId }}" role="tabpanel">
                                        <div class="row align-items-center">
                                            <div class="{{ !empty($option['image']) ? 'col-md-8' : 'col-12' }}">
                                                <h4 class="mb-3" style="color: #1a2234; font-weight: 700;">{{ $option['title'] }}</h4>
                                                <div style="line-height: 1.8; color: #475467;">{!! $option['value'] !!}</div>
                                            </div>
                                            @if(!empty($option['image']))
                                                <div class="col-md-4">
                                                    <img class="img-fluid rounded" src="{{ getfile($option['image']) }}" alt="{{ $option['title'] }}">
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- المعرض الإضافي (يظهر فقط إذا وجدت صور) -->
                    @if(!empty($row['images']) && count($row['images']) > 0)
                        <div class="row mt-4">
                            @foreach($row['images'] as $image)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="team-box">
                                        <div class="img-box">
                                            <img class="img-fluid rounded" src="{{ getfile($image['image']) }}" alt="{{ $row['title'] }}">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- توضيح المصطلحات / الأسئلة الشائعة (يظهر فقط إذا وجدت عناصر) -->
                    @if(!empty($row->items) && count($row->items) > 0)
                        <div class="service-main-card mt-4">
                            <div class="sec-title mb-4">
                                <h3>{{ $isAr ? 'محاور ومصطلحات رئيسية' : 'Key Concepts & Terminology' }}</h3>
                            </div>
                            @foreach($row->items as $item)
                                <div class="inner-comments mb-3 pb-3 border-bottom">
                                    <div class="comments-box d-flex align-items-start gap-3">
                                        @if(!empty($item->image))
                                            <div class="img-box">
                                                <img class="img-fluid rounded" style="width: 60px;" src="{{ getfile($item->image) }}" alt="{{ $item->title }}">
                                            </div>
                                        @endif
                                        <div class="text-box">
                                            <h5 style="color: #1a2234; font-weight: 700;">{{ $item->title }}</h5>
                                            <p class="mb-0 text-muted">{{ $item->value }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- القائمة الجانبية (خدمات ذات صلة) -->
                <div class="col-lg-4">
                    <div class="sidebar-shop">
                        <div class="widget">
                            <div class="widget-title mb-3">
                                <h4 style="font-weight: 700; color: #1a2234;">
                                    {{ $isAr ? 'خدمات استشارية أخرى' : 'Related Services' }}
                                </h4>
                            </div>
                            <div class="news-box">
                                @foreach($products as $product)
                                    <div class="news-item {{ $product['id'] == $row['id'] ? 'active-service' : '' }}">
                                        <img class="img-fluid" src="{{ getfile($product['image']) }}" alt="{{ $product->title }}">
                                        <div class="item-content">
                                            <a href="{{ route('show_products', [$product['id'], \Illuminate\Support\Str::slug($product['title'])]) }}" class="title-blog">
                                                <h6 class="mb-0" style="font-weight: 600; color: #1a2234;">{{ $product['title'] }}</h6>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- :: Sponsors (يظهر فقط إذا وجد شركاء) -->
            @if(!empty($prteners) && count($prteners) > 0)
                <div class="sponsors mt-5">
                    <div class="sponsors-carousel owl-carousel owl-theme">
                        @foreach($prteners as $partener)
                            <div class="sponsors-box-item">
                                <img class="img-fluid" src="{{ getfile($partener['image']) }}" alt="Partner">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Modal طلب الخدمة بتصميم احترافي -->
<div class="modal fade consulting-modal" id="myModal" tabindex="-1" role="dialog" aria-hidden="true" style="{{ $dirStyle }}">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header-custom">
                <div>
                    <span class="service-badge">{{ $row['title'] }}</span>
                    <h4>{{ $isAr ? 'طلب استشارة متخصصة' : 'Request Consultation' }}</h4>
                </div>
                <button type="button" class="btn-close-modal" onclick="closeInquiryModal()" aria-label="Close">
                    &times;
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('new_request') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $row['id'] ?? 0 }}">

                    <div class="form-group">
                        <label class="form-label">{{ $isAr ? 'الاسم بالكامل *' : 'Full Name *' }}</label>
                        <input name="name" id="name" type="text" class="form-control"
                               placeholder="{{ $isAr ? 'أدخل اسمك الكريم' : 'e.g. Ahmed Mohamed' }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">{{ $isAr ? 'رقم الهاتف / واتساب *' : 'Phone / WhatsApp *' }}</label>
                                <input name="phone" type="tel" id="phone" class="form-control"
                                       placeholder="{{ $isAr ? '+20 1X XXXX XXXX' : '+20 1X XXXX XXXX' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">{{ $isAr ? 'البريد الإلكتروني *' : 'Business Email *' }}</label>
                                <input name="email" id="email" type="email" class="form-control"
                                       placeholder="{{ $isAr ? 'name@company.com' : 'name@company.com' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ $isAr ? 'تفاصيل الطلب أو التحدي الحالي' : 'Project / Inquiry Details' }}</label>
                        <textarea class="form-control" name="notes" id="notes" rows="3"
                                  placeholder="{{ $isAr ? 'اشرح لنا باختصار احتياج شركتك...' : 'Briefly describe your business needs...' }}"></textarea>
                    </div>

                    <button onclick="save_form($(this),event)" type="button" class="btn-submit-modal">
                        {{ __('front.submit') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script>
        function show_image(element) {
            $('.show_single_imgae').attr('src', element.attr('src'));
        }

        function openInquiryModal() {
            var modalEl = document.getElementById('myModal');
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                myModal.show();
            } else if (typeof $ !== 'undefined' && $.fn.modal) {
                $('#myModal').modal('show');
            }
        }

        function closeInquiryModal() {
            var modalEl = document.getElementById('myModal');
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var myModal = bootstrap.Modal.getInstance(modalEl);
                if (myModal) myModal.hide();
            } else if (typeof $ !== 'undefined' && $.fn.modal) {
                $('#myModal').modal('hide');
            }
        }
    </script>
@endsection