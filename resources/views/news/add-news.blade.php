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
                                <span class="sp-color">ثبت خبر جدید</span>
                                <h2>اکنون خبر تان را ثبت کنید</h2>
                            </div>
                            <form id="contactFor" action="{{ route('addNewNews') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <input type="text" name="title" id="name" class="form-control"
                                                placeholder="عنوان خبر را وارد کنید">
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <textarea name="description" id="description" cols="15" style="height: 200px" class="form-control" placeholder="توضیحات خبر را وارد کنید"></textarea>
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12 ">
                                        <div class="form-group">
                                            <label for="image" class="form-control" style="cursor: pointer">عکس تان را انتخاب کنید</label>
                                            <input type="file" name="image" id="image" class="form-control"
                                                style="display: none">
                                                @error('image')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-md-12 text-center">
                                        <button type="submit" class="default-btn btn-bg-three border-radius-5">
                                            ثبت خبر
                                        </button>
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
