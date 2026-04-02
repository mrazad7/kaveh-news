@extends('layouts.master')

@section('title')
    صفحه یافت نشد!
@endsection
@section('content')
    <!-- Start 404 Error -->
    <div class="error-area pt-45">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="error-content">
                    <h1>4 <span>0</span> 1</h1>
                    <h3>اجازه صادر نشد!</h3>
                    <p>از دکمه پایین برای رفتن به صفحه اصلی تایید شده استفاده کنید</p>
                    <a href="{{ route('index') }}" class="default-btn btn-bg-three">
                        رفتن به صفحه اصلی
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- End 404 Error -->
@endsection
