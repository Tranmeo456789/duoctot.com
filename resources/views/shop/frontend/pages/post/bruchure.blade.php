@php
use Illuminate\Support\Str;
use App\Helpers\MyFunction;

@endphp
@extends('shop.layouts.frontend')
@section('content')
<div class="wp-inner mt-2">
    <div class="" id="breadcrumb-wp">
        <ul class="list-item clearfix">
            <li>
                <a href="{{route('home')}}">Trang Chủ</a>
            </li>
            <li>
                <span>Bruchure</span>
            </li>
        </ul>
    </div>
    <div class="wp-list-img-feedback-page">
        <hr>
        <div class="row mb-3">
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure1.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure2.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure3.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure4.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure5.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure6.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure7.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure8.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
            <div class="col-xl-12 col-12 pb-2">
                <div class="wp-thumb-item"><img class="lazy image-zoom-popup" src="{{ asset('public/fileUpload/Bruchure/Bruchure9.jpg') }}" alt="Bruchure" class="rounded" style="width: 100%"></div>
            </div>
        </div>
    </div>
    <div class="local">
        @include("$moduleName.templates.local_drugstore")
    </div>
    <div class="mt-3 mt-lg-4">
        <div class="feedback-customer">
            @include("$moduleName.templates.feedback_customer")
        </div>
    </div>
    @endsection