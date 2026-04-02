@extends('layouts.master')

@section('title')
    آخرین اخبار
@endsection

@section('last-news')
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
    <!-- Cart Section Area -->
    <div class="blog-area pt-100 pb-70">
        <div class="container">
            <div class="section-title text-center">
                <h2> اخبار افغانستان، منطقه و جهان</h2>
            </div>
            <div class="row pt-45">
                @foreach ($posts as $post)
                    <div class="col-lg-4 col-md-6">
                    <div class="blog-item" style="height: 450px">
                        <a href="blog-details.html" style="width: 100%;height: 240px; overflow: hidden;">
                            <img src="{{ asset('storage/' . $post->image()->first()->path) }}" alt="Images" class="prof-image"/>
                        </a>
                        <div class="content">
                            <ul>
                                <li><i class="bx bx-calendar"></i>{{ $post->created_at->diffForHumans() }}</li>
                                <li><i class="bx bx-show"></i>{{ $post->veiw_count }}</li>
                                <li><i class="bx bx-message-dots"></i>15</li>
                            </ul>
                            <h4 class="text-dark">
                                <a href="blog-details.html">{{ $post->title }}</a>
                            </h4>
                            <p>{{ Str::limit($post->description , 35, ' ...')}}</p>
                            <a href="{{ route('single' , ['id' => $post->id]) }}" class="read-btn">جزئیات بیشتر</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            {{ $posts->links() }}
        </div>
    </div>

    <!-- Cart Section Area End-->
@endsection
