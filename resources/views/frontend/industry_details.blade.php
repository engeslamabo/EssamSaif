@extends('frontend.layout.index')

@section("content")
    @php
        $isAr = app()->getLocale() == 'ar';
        $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
        $arrowIcon = $isAr ? 'fas fa-angle-left' : 'fas fa-angle-right';
    @endphp

    <section class="breadcrumb-header style-2" id="page"
             style="background-image: url({{ getfile(!empty($industry->image) ? $industry->image : ($settings['Portfolio_image'] ?? ($settings['contact_img'] ?? 0))) }}); {{ $dirStyle }}">
        <div class="overlay" style="background: linear-gradient(90deg, rgba(16, 24, 40, 0.92) 0%, rgba(16, 24, 40, 0.72) 100%) !important;"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-10">
                    <div class="banner">
                        <h1>{{ $industry->title }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li><a href="{{ route('industries') }}">{{ $isAr ? 'القطاعات' : 'Industries' }}</a></li>
                            <li><i class="{{ $arrowIcon }}"></i></li>
                            <li>{{ $industry->title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="background: #f8f9fb; padding: 85px 0; {{ $dirStyle }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div style="background: #fff; border-radius: 16px; padding: 38px; border: 1px solid #eaecf0; box-shadow: 0 12px 35px rgba(16, 24, 40, 0.05);">
                        @if(!empty($industry->image))
                            <img src="{{ getfile($industry->image) }}" alt="{{ $industry->title }}"
                                 style="width: 100%; max-height: 380px; object-fit: cover; border-radius: 12px; margin-bottom: 26px;">
                        @endif

                        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 20px;">
                            <span style="width: 48px; height: 48px; border-radius: 50%; background: #1a2234; color: #d4af37; display: inline-flex; align-items: center; justify-content: center; font-size: 18px;">
                                <i class="{{ $industry->icon ?: 'fas fa-chart-line' }}"></i>
                            </span>
                            <h2 style="color: #1a2234; font-weight: 700; font-size: 28px; margin: 0;">{{ $industry->title }}</h2>
                        </div>

                        @if(!empty($industry->summary))
                            <p style="color: #1a2234; font-weight: 600; font-size: 17px; line-height: 1.8; margin-bottom: 20px;">
                                {{ $industry->summary }}
                            </p>
                        @endif

                        <div style="color: #475467; font-size: 16px; line-height: 1.9;">
                            {!! $industry->description !!}
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div style="background: #fff; border-radius: 16px; padding: 28px; border: 1px solid #eaecf0; box-shadow: 0 10px 30px rgba(16, 24, 40, 0.04); margin-bottom: 26px;">
                        <h4 style="color: #1a2234; font-weight: 700; font-size: 18px; padding-bottom: 14px; margin-bottom: 18px; border-bottom: 2px solid #f2f4f7;">
                            {{ $isAr ? 'قطاعات أخرى' : 'Other Industries' }}
                        </h4>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach($relatedIndustries as $rel)
                                <li class="mb-2 pb-2 border-bottom">
                                    <a href="{{ route('industries.show', $rel->id) }}" style="color: #1a2234; font-weight: 600; font-size: 14.5px; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                                        <i class="{{ $rel->icon ?: 'fas fa-chart-line' }}" style="color: #b5945b;"></i>
                                        <span>{{ $rel->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div style="background: #1a2234; border-radius: 16px; padding: 28px; color: #fff; text-align: center; border-top: 4px solid #b5945b;">
                        <h4 style="color: #fff; font-weight: 700; margin-bottom: 10px;">
                            {{ $isAr ? 'تحتاج استشارة في هذا القطاع؟' : 'Need Sector-Specific Advice?' }}
                        </h4>
                        <p style="color: #d0d5dd; font-size: 14px; margin-bottom: 20px;">
                            {{ $isAr ? 'تواصل مع مستشارينا المتخصصين لمناقشة احتياجات شركتك.' : 'Connect with our industry specialists to discuss your business needs.' }}
                        </p>
                        <a href="{{ route('contact_us') }}" style="background: #b5945b; color: #fff; padding: 12px 28px; border-radius: 8px; font-weight: 600; display: inline-block; text-decoration: none;">
                            {{ __('front.contact_us') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection