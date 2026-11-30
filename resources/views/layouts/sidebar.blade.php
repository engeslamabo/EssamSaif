<?php
$url=Url()->current();

?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{route('dashboard')}}" class="brand-link text-center d-block">
        <img src="{{getfile($settings['logo']??0)}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <br>
        <span class="brand-text font-weight-light">{{$settings['name']??''}}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{getfile(auth()->user()['image'])}}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{auth()->user()['name']}}</a>
            </div>
        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                <li class="nav-item menu-open">
                    <a href="{{route('dashboard')}}" class="nav-link @if($url==asset('/'))) active @endif">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            لوحة التحكم
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                </li>


                @if(auth()->user()['user_type']=='admin')
                    <li class="nav-item ">
                        <a href="{{route('settings.index')}}" class="nav-link @if(preg_match('/settings/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>اعدادات الموقع</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('howitworks.index')}}" class="nav-link @if(preg_match('/sliders/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>كيف نعمل</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('bios.index')}}" class="nav-link @if(preg_match('/bios/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> عن الشركة  </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('services.index')}}" class="nav-link @if(preg_match('/services/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>الاقسام</p>
                        </a>
                    </li>
                   <!-- <li class="nav-item ">
                        <a href="{{route('sliders.index')}}" class="nav-link @if(preg_match('/sliders/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>البنرات</p>
                        </a>
                    </li>-->
                    <li class="nav-item ">
                        <a href="{{route('products.index')}}" class="nav-link @if(preg_match('/products/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>الخدمات </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{ route('casestudies.index') }}" class="nav-link @if(preg_match('/casestudies/i', $url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>دراسات الحالة</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('industries.index') }}" class="nav-link @if(preg_match('/industries/i', $url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>القطاعات</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('productoptions.index')}}" class="nav-link @if(preg_match('/productoptions/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> اضافات المنتجات (Tabs)</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('productitems.index')}}" class="nav-link @if(preg_match('/productitems/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> نقاط المنتجات</p>
                        </a>
                    </li>
                   <!-- <li class="nav-item ">
                        <a href="{{route('factories.index')}}" class="nav-link @if(preg_match('/factories/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>  Static Equipment  </p>
                        </a>
                    </li>-->
                    <li class="nav-item ">
                        <a href="{{route('blogs.index')}}" class="nav-link @if(preg_match('/blogs/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> المقالات</p>
                        </a>
                    </li>
                   <!-- <li class="nav-item ">
                        <a href="{{route('blogcomments.index')}}" class="nav-link @if(preg_match('/blogcomments/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> التعليقات</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('projects.index')}}" class="nav-link @if(preg_match('/projects/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> المشاريع</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('general_request')}}" class="nav-link @if(preg_match('/general_request/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> الطلبات العامة </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('stories.index')}}" class="nav-link @if(preg_match('/stories/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>  Story  </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('get_request')}}" class="nav-link @if(preg_match('/get_request/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> طلبات المنتجات </p>
                        </a>
                    </li>-->
                    <li class="nav-item ">
                        <a href="{{route('teams.index')}}" class="nav-link @if(preg_match('/teams/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> الفريق  </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('prteners.index')}}" class="nav-link @if(preg_match('/prteners/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p> الشركاء  </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('addresses.index')}}" class="nav-link @if(preg_match('/addresses/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>  الفروع  </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('contacts.index')}}" class="nav-link @if(preg_match('/contacts/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>  التواصل  </p>
                        </a>
                    </li>
				 <li class="nav-item ">
                        <a href="{{route('jobs.index')}}" class="nav-link @if(preg_match('/jobs/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>  الوظائف  </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('requetjobs.index')}}" class="nav-link @if(preg_match('/requetjobs/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>  طلبات التوظيف  </p>
                        </a>
                    </li>
				 <li class="nav-item ">
                        <a href="{{route('subscribes.index')}}" class="nav-link @if(preg_match('/subscribes/i',$url)) active @endif">
                            <i class="far fa-circle nav-icon"></i>
                            <p>  المتابعين  </p>
                        </a>
                    </li>



                @endif

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
