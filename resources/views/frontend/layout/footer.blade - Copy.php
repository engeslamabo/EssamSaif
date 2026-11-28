<!-- :: Footer -->
<footer class="footer page-section-pt dark-bg"><div class="container"><div class="row">
            <div class="col-md-5 mb-30">
                <div class="section-title"><h4 class="title">{{__('front.location')}}</h4></div>
                <div class="footer-about">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d341964.242078418!2d30.974248634932724!3d30.362513690111413!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1458230a151d5103%3A0xf92a34297432d38a!2z2KfZhNi02LHZg9ipINin2YTZh9mG2K_Ys9mK2Kkg2YTZhNmF2LXYp9i52K8g2KfZhNmD2YfYsdio2KfYptmK2Kkg2LPZhdin2LHYqiDZhNmB2Ko!5e1!3m2!1sen!2seg!4v1771752395483!5m2!1sen!2seg" width="400" height="225" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <div class="col-md-4 mb-30">
                <div class="footer-usefull">
                    <div class="section-title"><h4 class="title">{{__('front.links')}}</h4></div>
                    <ul class="list-mark list-2">
                        <li><a href="{{route('bio')}}">{{__('front.about')}} </a></li>
                        <li><a href="/products/2/products"> {{__('front.our_products')}}</a></li>
                        <li><a href="{{route('service')}}">{{__('front.services')}}</a></li>
                    </ul>
                    <ul class="list-mark list-2">
                        <li><a href="/previous_work/45/previous_work">{{__('front.previous')}}</a></li>
                        <li><a href="{{route('all_blog')}}"> {{__('front.blog')}} </a></li>
                        <li><a href="{{route('contact_us')}}"> {{__('front.contact_us')}} </a></li>
                    </ul>
                </div>
                <div class="social-icons social-white color-hover mt-20">
                    <ul>
                        @if(isset($settings['facebook']))
                        <li class="social-facebook"><a href="{{$settings->facebook}}"><i class="fa fa-facebook"></i></a></li>
                        @endif
                        @if(isset($settings['youtube']))
                        <li class="social-youtube"><a href="{{$settings->youtube}}"><i class="fa fa-youtube"></i></a></li>
                        @endif
                        @if(isset($settings['whatsapp']))
                        <li class="social-android"><a href="https://wa.me/{{ ltrim($settings['whatsapp'], '+') }}" target="_blank"><i class="fa fa-whatsapp"></i></a></li>
                        @endif
                        @if(isset($settings['instagram']))
                        <li class="social-instagram"><a href="{{$settings->instagram}}"><i class="fa fa-instagram"></i></a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-address">
                    <div class="section-title"><h4 class="title">{{__('front.contact_us')}}</h4></div>
                    <ul class="list-inline">
                        @foreach($addresses as $address)
                        <li><i class="fa fa-map-marker"></i> <span>{{$address['name']}} {{$address['address']}}</span></li>
                            @if(isset($address['phone']))
                                <li><i class="fa fa-phone"></i>
                                    <span><a href="tel:{{$address['phone']}}">{{$address['phone']}}</a></span>
                                </li>
                            @endif
                            @if(isset($address['phone2']))
                                <li><i class="fa fa-phone"></i>
                                    <span><a href="tel:{{$address['phone2']}}">{{$address['phone2']}}</a></span>
                                </li>
                            @endif
                        @endforeach

                            <li>
                                <h6>WhatsApp</h6>
                                <i class="fa fa-whatsapp"></i>
                                <span>
                                    <a href="https://wa.me/{{ ltrim($settings['whatsapp'], '+') }}" target="_blank">
                                        {{ $settings['whatsapp'] }}
                                    </a>
                                </span>
                            </li>
                        <li><i class="fa fa-envelope"></i> <span><a href="mailto:{{$settings['email']}}">{{$settings['email']}}</a></span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-widget mt-20">
        <div class="container"><div class="row">
                <div class="col-md-8">
                    <p class="text-white"> &copy;Copyright <span id="copyright"> <script>document.getElementById('copyright').appendChild(document.createTextNode(new Date().getFullYear()))</script></span> <a href="#"> Smartlift </a> All Rights Reserved  </p>
                </div>
                <div class="col-md-4">
                    <p>Made with <i class="fa fa-heart"></i> by <a href="http://touch-corp.com">Touch-Corp</a></p>
                </div>
            </div>
        </div></div>
</footer>
