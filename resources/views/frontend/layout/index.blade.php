<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

@include('frontend.layout.header')

@yield('content')

@include("frontend.layout.footer")

@include('frontend.layout.footer_style')
<!-- Content END-->
<div class="modal fade inquiry-modal" id="news_Modal" tabindex="-1" role="dialog" aria-labelledby="news_Modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="inquiry-adv">
            <img src="{{getfile($settings['request_image'])}}" alt="{{$settings['name']}}"/>
        </div>
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">{!! $settings['request_news'] !!}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{route('save_subscribe')}}">
                    @csrf


                    <div class="form-group">
                        <input name="email" id="email" type="email" class="form-control" placeholder="Enter Email Address">
                    </div>

                    <button onclick="save_form($(this),event)" type="button" class="button button-circle nott fw-normal btn-block">SUBMIT</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Footer -->
@yield('js')

</html>
