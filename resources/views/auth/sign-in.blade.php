@extends('layouts.master')

@section('title')
    ورود به حساب
@endsection

@section('content')
    <div class="sign-in-area pt-100 pb-70" style="padding-top: 160px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="user-all-form">
                        <div class="contact-form">
                           @session('success')
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                {{ session('success') }}
                            </div>
                           @endsession
                           @session('error')
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                {{ session('error') }}
                            </div>
                           @endsession
                            <div class="section-title text-center">
                                <span class="sp-color">ورود به حساب</span>
                                <h2>به حساب تان وارد شوید</h2>
                            </div>
                            <form id="contactFor" action="{{ route('signIn') }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <input type="text" name="email" id="email" class="form-control"
                                                placeholder="ایمیل تان را وارد کنید">
                                                @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <input class="form-control" type="password" name="password"
                                                placeholder="رمز عبورتان را وارد کنید">
                                                @error('password')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-sm-6 form-condition">
                                        <div class="agree-label">
                                            <input type="checkbox" id="" name="chel">
                                            <label for="chb1">
                                                مرا به خاطر بسپار
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-sm-6">
                                        <a class="forget" href="#">رمز عبورم را فراموش کرده ام</a>
                                    </div>

                                    <div class="col-lg-12 col-md-12 text-center">
                                        <button type="submit" class="default-btn btn-bg-three border-radius-5">
                                            ورود به حساب
                                        </button>
                                    </div>

                                    <div class="col-12">
                                        <p class="account-desc">
                                            حساب کاربری ندارید؟
                                            <a href="{{ route('getSignUp') }}">ایجاد حساب</a>
                                        </p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Sign In Area End -->
@endsection
