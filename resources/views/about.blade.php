@extends('layouts.master')

@section('title')
    درباره کاوه
@endsection
@section('about')
active
@endsection

@section('content')
    <!-- About Area -->
    <div class="faq-area pt-100 pb-70 section-bg-2">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-6">
                    <div class="faq-content faq-content-bg2">
                        <div class="section-title pt-100">
                            <h2>درباره کاوه و توسعه دهنده کاوه</h2>
                        </div>

                        <div class="faq-accordion">
                            <ul class="accordion">
                                <li class="accordion-item">
                                    <a class="accordion-title" href="javascript:void(0)">
                                        <i class='bx bx-plus'></i>
                                        کاوه چیست؟
                                    </a>

                                    <div class="accordion-content">
                                        <p>
                                            کاوه یک وبسایت خبری 24 ساعته است که با هدف ارائه ی اخبار به روز و معتبر راه اندازی شده است. ما تلاش میکنیم تا جدیدترین رویداد ها را به صورت ساده و، سریع و قابل فهم در اختیار کاربران عزیز قرار دهیم.
                                        </p>
                                    </div>
                                </li>

                            </ul>
                        </div>
                         <div class="faq-accordion">
                            <ul class="accordion">
                                <li class="accordion-item">
                                    <a class="accordion-title" href="javascript:void(0)">
                                        <i class='bx bx-plus'></i>
                                        خدمات ما
                                    </a>

                                    <div class="accordion-content">
                                        <p>
                                            ما در این وبسایت مجموعه ای از خدمات خبری را ارائه میدهیم. از جمله انتشار اخبار روز، تحیلیل خبر های مهم، پوشش موضوعات مختلف مانند: تکنالوژی، ورزش وغیره و ارائه مطالب مفید برای افزایش آگاهی کاربران.
                                        </p>
                                    </div>
                                </li>

                            </ul>
                        </div>
                         <div class="faq-accordion">
                            <ul class="accordion">
                                <li class="accordion-item">
                                    <a class="accordion-title" href="javascript:void(0)">
                                        <i class='bx bx-plus'></i>
                                        هدف ما
                                    </a>

                                    <div class="accordion-content">
                                        <p>
                                            هدف اصلی ما ایجاد یک منبع قابل اعتماد برای دسترسی سریع به اخبار است. ما باور داریم که اطلاع رسانی دقیق و به موقع میتواند نقش مهمی در آگاهی و تصمیم گیری بهتر داشته باشد.
                                        </p>
                                    </div>
                                </li>

                            </ul>
                        </div>
                         <div class="faq-accordion">
                            <ul class="accordion">
                                <li class="accordion-item">
                                    <a class="accordion-title" href="javascript:void(0)">
                                        <i class='bx bx-plus'></i>
                                        توسعه دهنده کاوه
                                    </a>

                                    <div class="accordion-content">
                                        <p>
                                            این وبسایت توسط یک توسعه دهنده علاقه مند به دنیای تکنالوژی و رسانه طراحی و مدیریت شده است. هدف سازنده ایجاد بستر ساده و کاربردی برای دسترسی راحت کاربران به اخبار روز میباشد.
                                        </p>
                                    </div>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 d-flex justify-content-center">
                    <div class="faq-img-3">
                        <img src="{{ asset('assets/img/azad.jpg') }}" alt="Images" width="500">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FAQ Area End -->
@endsection
