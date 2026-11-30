@php
    $isAr = app()->getLocale() == 'ar';
    $dirStyle = $isAr ? 'direction: rtl; text-align: right;' : '';
@endphp

<!-- :: Footer -->
<footer class="footer" style="{{ $dirStyle }}">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-6 col-lg-3">
                <div class="logo">
                    <a href="{{ route('home') }}">
                        <img class="img-fluid" src="{{ my_asset('frontend/') }}/assets/images/logo1.png" alt="{{ $settings['name'] }} Logo">
                    </a>
                    <p>{{ $settings['short_description'] }}</p>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-2">
                <div class="footer-title">
                    <h4>{{ __('front.quick_links') }}</h4>
                </div>
                <ul class="links">
                    <li><a href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                    <li><a href="{{ route('bio') }}">{{ __('front.bio') }}</a></li>
                    <li><a href="{{ route('solutions', [44, 'Why-Choose-Us']) }}">{{ __('front.why_choose_us') }}</a></li>
                    <li><a href="{{ route('all_blog') }}">{{ __('front.blog') }}</a></li>
                    <li><a href="{{ route('contact_us') }}">{{ __('front.contact_us') }}</a></li>
                </ul>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-2">
                <div class="footer-title">
                    <h4>{{ __('front.other_links') }}</h4>
                </div>
                <ul class="links">
                    <li><a href="{{ route('solutions', [2, 'Services']) }}">{{ __('front.Services') }}</a></li>
                    <li><a href="{{ route('industries') }}">{{ __('front.industries') }}</a></li>
                    <li><a href="{{ route('case_studies') }}">{{ __('front.case') }}</a></li>
                    <li><a href="{{ route('all_jobs') }}">{{ __('front.Carrer') }}</a></li>
                </ul>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-2">
                <div class="footer-title">
                    <h4>{{ __('front.keep_touch') }}</h4>
                </div>
                <ul class="icon">
                    @if(!empty($settings['facebook']))
                        <li><a href="{{ $settings['facebook'] }}" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                    @endif
                    @if(!empty($settings['linkein']))
                        <li><a href="{{ $settings['linkein'] }}" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                    @endif
                    @if(!empty($settings['youtube']))
                        <li><a href="{{ $settings['youtube'] }}" target="_blank"><i class="fab fa-youtube"></i></a></li>
                    @endif
                    @if(!empty($settings['instgram']))
                        <li><a href="{{ $settings['instgram'] }}" target="_blank"><i class="fab fa-instagram"></i></a></li>
                    @endif
                </ul>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-3">
                <div class="footer-title">
                    <h4>{{ __('front.our_location') }}</h4>
                </div>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3454.315905257208!2d31.4768027!3d30.027793599999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1458230503cb6359%3A0xe4392b72f6ce97b0!2sTrivium%20Square!5e0!3m2!1sen!2seg!4v1783506837181!5m2!1sen!2seg" width="100%" height="220" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>
    </div>
    <div class="copyright" style="direction: ltr; text-align: center;">
        <div class="container">
            <p>All Copyrights 2026 reserved to Essam Saif ES. With <i class="fa fa-heart"></i> by <a href="https://touch-corp.com">Touch-corp</a></p>
        </div>
    </div>
</footer>