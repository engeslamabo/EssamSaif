@extends('frontend.layout.index')
@section("content")

    <div class="page-content bg-white">
        <iframe src="{{getfile($settings['pdf'])}}" frameborder="0" style="min-height: 80vh;" height="100%" width="100%">
        </iframe>
    </div>
@endsection



