@extends('frontend.layout.index')
@section("content")

    {{--    <div id="loading-area"></div>--}}

    <!-- Content -->
    <div class="page-content bg-white">
        <section class="content-inner">
            <div class="container dir_rtl">
                <div class="blog-post blog-single">
                    <div class="dlab-info">

                        <h2 class="dlab-title">
                            <a href="javascript:void(0);">{{$row['title']}}</a>
                        </h2>
                        <div class="dlab-media">
                            <a href="javascript:;"><img style="height: auto !important;" src="{{getfile($row['image'])}}" alt="{{$row['title']}}"></a>
                        </div>
                        <div class="dlab-post-text text">
                            {!! $row['description'] !!}
                        </div>

                    </div>
                </div>

                <!-- Form -->
                <div class="comments-area min-container">
                    <div class="comment-respond">
                        <div class="section-head">
                            <h4 class="widget-title style-1">{{__('front.Applying for a job')}}</h4>
                        </div>
                        <h3 class="comment-reply-title" id="reply-title">
                            <small> <a style="display:none;" href="javascript:void(0);" id="cancel-comment-reply-link" rel="nofollow">Cancel reply</a> </small>
                        </h3>
                        <form class="comment-form" enctype="multipart/form-data"  action="{{route('save_job')}}" id="commentform" method="post">
                            @csrf
                            <input type="hidden" name="job_id" value="{{$row['id']}}">
                            <p class="comment-form-author">
                                <label for="author">Name <span class="required">*</span></label>
                                <input type="text" value="" name="name" placeholder="Name" id="name">
                            </p>
                            <p class="comment-form-email">
                                <label for="cf">Cv <span class="required">*</span></label>
                                <input type="file" value="" placeholder="cv" name="cv" id="cv">
                            </p>

                            <p class="form-submit">
                                <button onclick="save_form($(this),event)"  class="button button-circle nott fw-normal" id="submit">
                                    {{__('front.submit')}}
                                </button>
                            </p>
                        </form>
                    </div>
                </div>

            </div>
        </section>

    </div>
    <!-- Content END-->
@endsection



