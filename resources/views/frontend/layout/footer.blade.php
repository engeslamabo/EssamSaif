<!-- :: Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-6 col-lg-3">
                <div class="logo">
                    <img class="img-fluid" src="{{my_asset('frontend/')}}/assets/images/logo1.png" alt="{{$settings['name']}} Logo">
                    <p>{{$settings['short_description']}}</p>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-2">
                <div class="footer-title">
                    <h4>Quick Link</h4>
                </div>
                <ul class="links">
                    <li><a href='/#'>About Us</a></li>
					<li><a href='/solutions/44'>Why Choose us</a></li>
                    <li><a href='/blogs'>Blog</a></li>
                    <li><a href='/contact_us'>Contact</a></li>
                </ul>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-2">
                <div class="footer-title">
                    <h4>Other Links</h4>
                </div>
                <ul class="links">
                    <li><a href='/solutions/2/Services'>Services</a></li>
                    <li><a href="#">Case Studies</a></li>
                    <li><a href='#'>Our Clients</a></li>
					<li><a href='#'>Carrer</a></li>
                </ul>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-2">
                <div class="footer-title">
                    <h4>Keep Touch</h4>
                </div>
 				<ul class="icon">
                    @if(isset($settings['facebook']))
                        <li><a href="{{$settings['facebook']}}"><i class="fab fa-facebook-f"></i></a></li>
                    @endif
                    @if(isset($settings['linkein']))
                        <li><a href="{{$settings['linkein']}}"><i class="fab fa-linkedin-in"></i></a></li>
                    @endif
                    @if(isset($settings['youtube']))
                        <li><a href="{{$settings['youtube']}}"><i class="fab fa-youtube"></i></a></li>
                    @endif
                    @if(isset($settings['instgram']))
                        <li><a href="{{$settings['instgram']}}"><i class="fab fa-instgram"></i></a></li>
                    @endif
                    @if(isset($settings['twitter']))
                        <li><a href="{{$settings['twitter']}}"><i class="fab fa-youtube"></i></a></li>
                    @endif
                </ul>
            </div>
			<div class="col-sm-12 col-md-6 col-lg-3">
					<div class="footer-title">
                    <h4>Our Location</h4>					
                	</div>
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3454.315905257208!2d31.4768027!3d30.027793599999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1458230503cb6359%3A0xe4392b72f6ce97b0!2sTrivium%20Square!5e0!3m2!1sen!2seg!4v1783506837181!5m2!1sen!2seg" width="300" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
			</div>
        </div>
    </div>
    <div class="copyright">
        <div class="container">
            <p>All Copyrights 2026 reserved to Essam Saif ES. With <i class="fa fa-heart"></i> by <a href="https://touch-corp.com">Touch-corp</a></p>

        </div>
    </div>
</footer>
<!-- :: Scroll UP -->
<div class="scroll-up">
    <a class="move-section" href="#page">
        <i class="fas fa-long-arrow-alt-up"></i>
    </a>
</div>