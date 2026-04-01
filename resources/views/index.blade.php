@extends('layouts.master')

@section('title')
صفحه اصلی
@endsection
@section('main-page')
active
@endsection

@section('content')
    @session('success')
         <div class="pt-100 mt-100">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success')  .  auth()->user()->name  }} 
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
         </div>
    @endsession
    @session('success2')
         <div class="pt-100 mt-100">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success')  . auth()->user()->name  }} 
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
         </div>
    @endsession
    <!-- Banner Area Two -->
    <div class="banner-area-two">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="banner-another">
                        <h1>ما شما را از تازه ترین اخبار جهان آگاه میسازیم </h1>
                        <p>
                            ما با داشتن تیم مسلکی در صدر وبسایت های خبری کشور قرار داریم
                        </p>
                        <div class="banner-btn">
                            <a href="{{ route('news') }}" class="default-btn btn-bg-two border-radius-50">دیدن تازه ترین ها</a>
                        </div>

                        <div class="banner-shape">
                            <img src="{{ asset('assets/img/home-two/shape.png') }}" alt="Images" style="height: 450px ;">
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="banner-img" style="height: 400px;">
                        <img src="{{ asset('assets/img/landing2.jpg') }}" alt="Images">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner Area Two End -->

    <!-- Testimonials Area Two  -->
    <div class="testimonials-area-two pb-70 pt-100">
        <div class="container">
            <div class="section-title text-center">
                <h2>داغ ترین خبر ها</h2>
            </div>
            <div class="testimonials-slider-two owl-carousel owl-theme pt-45">
                @foreach ($posts as $post)
                   <div class="testimonials-style">
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <div class="testimonials-img" style="width: 700px; height: 400px;">
                                <img src="{{ asset('storage/' . $post->image()->first()->path) }}" alt="Images" class="prof-image">
                                <div class="content">
                                    <h3>{{ $post->user->name }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="testimonials-content">
                                <i class="flaticon-left-quote"></i>
                                <p>
                                    {{ $post->description }}
                                </p>
                                <span>{{ $post->title }}</span>
                            </div>
                        </div>
                    </div>
                </div> 
                @endforeach
            </div>
        </div>
    </div>
    <!-- Testimonials Area Two End -->
@endsection
