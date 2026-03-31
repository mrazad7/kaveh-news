@extends('layouts.master')

@section('title')
    عنوان خبر
@endsection

@section('content')
    <!-- Blog Details Area -->
    <div class="blog-details-area pt-100 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="blog-article">
                        <div class="blog-article-img">
                            <img src="assets/img/blog/blog-details-img1.jpg" alt="Images" />
                        </div>

                        <div class="blog-article-title">
                            <h2>عنوان خبر در اینجا میباشد</h2>
                            <ul>
                                <li>
                                    <i class="bx bx-user"></i>
                                    خیرالله آزاد
                                </li>
                                <li>
                                    <i class="bx bx-calendar"></i>
                                    22 ثور 1404
                                </li>
                                <li>
                                    <i class="bx bx-show"></i>
                                    223
                                </li>
                            </ul>
                        </div>

                        <div class="article-content">
                            <p>
                                اینجا توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا
                                توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر
                                میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا
                                توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر
                                میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا
                                توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر
                                میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا
                                توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر
                                میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا
                                توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر
                                میباشد اینجا توضیحات خبر میباشد اینجا توضیحات خبر میباشد اینجا
                                توضیحات خبر میباشد
                            </p>
                        </div>

                        <div class="comments-form">
                            <div class="contact-form">
                                <form id="contactForm">
                                    <div class="row">
                                        <div class="col-lg-8 col-md-8">
                                            <div class="form-group">
                                                <textarea name="message" class="form-control" id="message" cols="20" rows="2" required
                                                    data-error="Write your message" placeholder="نظرتان را بنویسید"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-4">
                                            <button type="submit" class="default-btn btn-bg-three">
                                                ارسال نظر
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="comments-wrap">
                            <h3 class="title">نظریات کاربران</h3>
                            <ul>
                                <li>
                                    <img src="assets/img/blog/blog-profile1.jpg" alt="Image" />
                                    <h3>مطیع الله زمردی</h3>
                                    <span> 13 جوزا 1405, 12:10 ب-ظ</span>
                                    <p>
                                        خبر شوکه کننده یی است امید وارم کسی آسیب ندیده باشد خداوند
                                        متعال خیر نصیب کند دولت باید در زمینه توجه جدی کند تا آمار
                                        تلفات بیشتر نشود
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="side-bar-wrap">
                        <div class="side-bar-widget">
                            <h3 class="title">آخرین خبر ها</h3>
                            <div class="widget-popular-post">
                                <article class="item">
                                    <a href="blog-details.html" class="thumb">
                                        <span class="full-image cover bg1" role="img"></span>
                                    </a>
                                    <div class="info">
                                        <h4 class="title-text">
                                            <a href="blog-details.html">
                                                خبر عاجل: انفجار شدید در کویته باعث چپه شدن دیگ دال شد
                                            </a>
                                        </h4>
                                        <ul>
                                            <li>
                                                <i class="bx bx-show-alt"></i>
                                                29
                                            </li>
                                            <li>
                                                <i class="bx bx-message-square-detail"></i>
                                                15
                                            </li>
                                        </ul>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog Details Area End -->
@endsection
