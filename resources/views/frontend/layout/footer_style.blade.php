
<!-- JAVASCRIPT FILES ========================================= -->
<script src="{{my_asset('frontend/')}}/js/jquery.min.js"></script><!-- JQUERY.MIN JS -->
<script src="{{my_asset('frontend/')}}/vendor_style/wow/wow.js"></script><!-- WOW JS -->
<script src="{{my_asset('frontend/')}}/vendor_style/bootstrap/js/popper.min.js"></script><!-- POPPER.MIN JS -->
<script src="{{my_asset('frontend/')}}/vendor_style/bootstrap/js/bootstrap.min.js"></script><!-- BOOTSTRAP.MIN JS -->
<script src="{{my_asset('frontend/')}}/vendor_style/owl-carousel/owl.carousel.js"></script><!-- OWL-CAROUSEL JS -->
<script src="{{my_asset('frontend/')}}/vendor_style/magnific-popup/magnific-popup.js"></script><!-- MAGNIFIC-POPUP JS -->
<script src="{{my_asset('frontend/')}}/vendor_style/counter/waypoints-min.js"></script><!-- WAYPOINTS JS -->
<script src="{{my_asset('frontend/')}}/vendor_style/counter/counterup.min.js"></script><!-- COUNTERUP JS -->
<script src="{{my_asset('frontend/')}}/vendor_style/masonry/masonry-3.1.4.js"></script><!-- MASONRY -->
<script src="{{my_asset('frontend/')}}/vendor_style/masonry/masonry.filter.js"></script><!-- MASONRY -->
<script src="{{my_asset('frontend/')}}/vendor_style/lightgallery/js/lightgallery-all.min.js"></script><!-- LIGHTGALLERY -->
<script src="{{my_asset('frontend/')}}/vendor_style/bootstrap-select/bootstrap-select.min.js"></script><!-- BOOTSTRAP SELECT -->
<script src="{{my_asset('frontend/')}}/js/dz.carousel.js"></script><!-- OWL-CAROUSEL -->
<script src="{{my_asset('frontend/')}}/js/custom.js"></script><!-- CUSTOM JS -->

<!-- REVOLUTION JS FILES -->
<script src="{{my_asset('frontend/')}}/assets/js/jquery-3.6.0.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/bootstrap.bundle.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/owl.carousel.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/lity.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/jquery.nice-select.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/jquery.waypoints.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/jquery.counterup.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/jquery.magnific-popup.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/mixitup.min.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/ajax-script.js"></script>
<script src="{{my_asset('frontend/')}}/assets/js/main.js"></script>

<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" ></script>
<script>
    jQuery(document).ready(function() {
        'use strict';
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "3000",
            "hideDuration": "10000",
            "timeOut": "5000",
            "extendedTimeOut": "10000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }

        dz_rev_slider_3();
    });	/*ready*/
     function change_imge(element){
         alert('dwe')

     }

	 $('.owl-carousel_product').owlCarousel({
        loop:true,
        autoplay:true,

        nav:false,
        dotData: true,
        dotsData: true,
        responsive:{
            0:{
                items:1
            },
            600:{
                items:2
            },
            1000:{
                items:4
            }
        }
    })

    $('.owl-carousel_new').owlCarousel({
        loop:true,
        margin:10,
        nav:false,
        dotData: true,
        dotsData: true,
        responsive:{
            0:{
                items:2
            },
            600:{
                items:4
            },
            1000:{
                items:6
            }
        }
    })
     function show_slider(element,id){
         url="{{url()->current().'#lg=1&slide='}}"
         url=url+id
         url.replace('&','&amp;')
         window.location.replace(url);
         // window.location.reload();



     }
    function filter_section (element) {
        $(element).addClass("active")
        $(element).siblings().removeClass("active")
        const filter = $(element).data('filter')


        const items = $('.item-content');
        for (item of items) {

            if (filter == '') {

                $(item).addClass('animated zoomIn faster');
                $(item).parent().addClass('animated zoomIn faster');
                $(item).show()
                $(item).parent().show()



            }
            else if ($(item).attr('data-category') == filter) {

                $(item).addClass('animated zoomIn faster');
                $(item).parent().addClass('animated zoomIn faster');
                $(item).show()

                $(item).parent().show()
            }
            else {

                $(item).parent().hide()
                $(item).removeClass('animated zoomIn faster');

                $(item).parent().removeClass('animated zoomIn faster');
            }
        }
    }

    $(function() {
        $("input[type='tel']").on('input', function(e) {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });
    });
    function save_form(element,event) {

        event.preventDefault();
        var post=$(element).parents('form').attr('method');

        $('.textarea').each(function () {
            var ed = tinyMCE.get($(this).attr('id'));

            var text = ed.getContent();
            $(this).text(text)

        })

        var form=$(element).parents('form')[0];



        var data = new FormData(form);

        // var data=data.escape(text);
        // $(this).serialize();
        var url=$(element).parents('form').attr('action');


        $.ajax({
            type: post,
            url: url,
            data: data,
            dataty: "json",
            contentType: false,
            processData: false,
            success: function (data) {


                toastr["success"]("تم الحفظ بنجاح  سيتم التواصل معاك", "تم")


                location.reload()



            },
            error: function (error) {
                if (error.status === 422) {

                    const errors = error.responseJSON.errors
                    const first_item = Object.keys(errors)[0]
                    const first_dom = document.getElementById(first_item)
                    const first_message = errors[first_item][0]

                    toastr["error"](" " + first_message, "خطاء")


                    first_dom.scrollIntoView({behavior: "smooth"})
                    const error_message = document.querySelectorAll('.text-danger')
                    error_message.forEach((element) => element.textContent = '')
                    first_dom.insertAdjacentHTML('afterend', '<div class="text-danger">' + first_message + '</div>')
                    const dom_error = document.querySelectorAll('.form-control')
                    dom_error.forEach((element) => element.classList.remove('border', 'border-danger'))
                    first_dom.classList.add('border', 'border-danger')


                } else {
                    toastr["error"](" خطاء التاكد من جميع البيانات", "خطاء")
                }


            }
        });


    }
$('.owl-dot').html(' ')

</script>
@section('js')
<script>
    $(document).ready(function () {
        var isRtl = $('html').attr('dir') === 'rtl';

        if (isRtl) {
            // 1. إعادة تهيئة سلايدر الشركاء
            if ($('.sponsors-carousel').length) {
                $('.sponsors-carousel').trigger('destroy.owl.carousel').removeClass('owl-loaded');
                $('.sponsors-carousel').find('.owl-stage-outer').children().unwrap();
                $('.sponsors-carousel').owlCarousel({
                    rtl: true,
                    loop: true,
                    margin: 30,
                    nav: false,
                    dots: false,
                    autoplay: true,
                    autoplayTimeout: 3000,
                    responsive: {
                        0: { items: 2 },
                        600: { items: 3 },
                        1000: { items: 5 }
                    }
                });
            }

            // 2. إعادة تهيئة سلايدر الخدمات
            if ($('.services-carousel').length) {
                $('.services-carousel').trigger('destroy.owl.carousel').removeClass('owl-loaded');
                $('.services-carousel').find('.owl-stage-outer').children().unwrap();
                $('.services-carousel').owlCarousel({
                    rtl: true,
                    loop: true,
                    margin: 30,
                    nav: true,
                    dots: false,
                    autoplay: true,
                    autoplayTimeout: 4000,
                    navText: ["<i class='fas fa-angle-right'></i>", "<i class='fas fa-angle-left'></i>"],
                    responsive: {
                        0: { items: 1 },
                        768: { items: 2 },
                        992: { items: 3 }
                    }
                });
            }

            // 3. إعادة تهيئة سلايدر آراء العملاء
            if ($('.testimonial-carousel').length) {
                $('.testimonial-carousel').trigger('destroy.owl.carousel').removeClass('owl-loaded');
                $('.testimonial-carousel').find('.owl-stage-outer').children().unwrap();
                $('.testimonial-carousel').owlCarousel({
                    rtl: true,
                    loop: true,
                    margin: 30,
                    nav: false,
                    dots: true,
                    autoplay: true,
                    autoplayTimeout: 5000,
                    items: 1
                });
            }
        }
    });
</script>
@endsection
</body>
