@extends('layouts.master')

@section('title')
    ایجاد حساب
@endsection

@section('content')
    <div class="sign-in-area pt-45 pb-70" style="padding-top: 120px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="user-all-form">
                        <div class="contact-form">
                            <div class="section-title text-center">
                                <span class="sp-color">ثبت نام در سایت</span>
                                <h2>اکنون حساب تان را ایجاد کنید</h2>
                            </div>
                            <form id="contactFor" action="{{ route('signUp') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <input type="text" name="name" id="name" class="form-control"
                                                placeholder="نام و نام خانوادگی تان را وارد کنید">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <input type="email" name="email" id="email" class="form-control"
                                                placeholder="ایمیل تان را وارد کنید">
                                                @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <label for="image" class="form-control" style="cursor: pointer">عکس نمایه تان را انتخاب کنید</label>
                                            <input type="file" name="image" id="image" class="form-control"
                                                style="display: none">
                                                @error('image')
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

                                     <div class="col-12">
                                        <div class="form-group">
                                            <input class="form-control" type="password" name="password_confirmation"
                                                placeholder="رمز عبورتان را تایید کنید">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-md-12 text-center">
                                        <button type="submit" class="default-btn btn-bg-three border-radius-5">
                                            ایجاد حساب
                                        </button>
                                    </div>

                                    <div class="col-12">
                                        <p class="account-desc">
                                            حساب کاربری دارید؟
                                            <a href="{{ route('getSignIn') }}">ورود به حساب</a>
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
