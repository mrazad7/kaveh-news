@extends('layouts.master')

@section('title')
    ایجاد حساب
@endsection

@section('content')
    <div class="sign-in-area pt-100 pb-70" style="padding-top: 160px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="user-all-form">
                        <div class="contact-form">
                            <div class="section-title text-center">
                                <span class="sp-color">ثبت نام در سایت</span>
                                <h2>اکنون حساب تان را ایجاد کنید</h2>
                            </div>
                            <form id="contactForm">
                                <div class="row">
                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <input type="text" name="name" id="name" class="form-control"
                                                placeholder="نام و نام خانوادگی تان را وارد کنید">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <input type="text" name="name" id="name" class="form-control"
                                                placeholder="ایمیل تان را وارد کنید">
                                        </div>
                                    </div>


                                    <div class="col-12">
                                        <div class="form-group">
                                            <input class="form-control" type="password" name="password"
                                                placeholder="رمز عبورتان را وارد کنید">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <input class="form-control" type="password" name="password"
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
                                            <a href="sign-up.html">ورود به حساب</a>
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
