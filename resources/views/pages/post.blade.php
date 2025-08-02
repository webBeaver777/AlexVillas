@extends('layouts.app')

@section('title', 'Post')

@section('content')

    <section class="newsletter_message">
        <div class="container">
            <div class="text">
                Stay up-to-date with the latest trends on the Real Estate market in Bali.
                <a href="#">Sign up for Newsletter</a>
            </div>
        </div>
    </section>

    <div class="blog_page_containers">
        <section id="single_post_page" class="single_post_page">
            <div class="container">
                <div class="section_content">
                    <div class="title_wrap">
                        <div class="breadcrumbs">
                            <div class="kama_breadcrumbs" itemscope="" itemtype="http://schema.org/BreadcrumbList">
                                <span itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
                                    <a href="#" itemprop="item">
                                        <span itemprop="name">RESOURCES</span>
                                    </a>
                                </span>
                                <span class="kb_sep"> / </span>
                                <span class="kb_title">{{ $post->title }}</span>
                            </div>
                        </div>
                        <h2 class="title_h1">{{ $post->title }}</h2>
                    </div>
                    <div class="large_image">
                        <img src="{{ asset('/storage/' . $post->social_image) }}" alt="" class="image">
                    </div>
                    <div class="post_meta">
                        <div class="left_wap">
                            <div class="meta_item">
                                <div class="meta_name">Written by</div>
                                <div class="author">{{ $post->avtor ?? 'Admin' }}</div>
                            </div>
                            <div class="meta_item">
                                <div class="meta_name">Published on</div>
                                <div class="date">{{ \Carbon\Carbon::parse($post->created_at)->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="right_wrap">
                            <div class="shared">
                                <a href="#" class="copy_link"><img src="{{ asset('av/img/copy-01.svg') }}"
                                        alt=""> Copy
                                    link</a>
                                <a href="#"><img src="{{ asset('av/img/x_logo.svg') }}" alt=""></a>
                                <a href="#"><img src="{{ asset('av/img/facebook.svg') }}" alt=""></a>
                                <a href="#"><img src="{{ asset('av/img/in.svg') }}" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="single_post_content" class="single_post_content">
            <div class="container">
                <div class="section_content">
                    <div class="text_content">
                        {!! $post->content !!}
                    </div>
                    <div class="sidebar">
                        <div class="baner_vidget" style="background-image: url('{{ asset('av/img/widget.jpg') }}');">
                            <div class="title"></div>
                            <a href="{{ asset('/downloads/guide/investor_guide_en.pdf') }}" class="btn_style" download
                                target="_blank" rel="noopener noreferrer">Download Guide</a>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <section id="blog_page" class="blog_page">
            <div class="container">
                <div class="section_content">
                    <div class="blog_page_list_title">
                        <div class="title">Read more from our Blog</div>
                    </div>
                    <div class="blog_items">
                        @forelse($randomPosts as $post)
                            <div class="item">
                                <div class="image_wrap">
                                    <a href="{{ route('blog.show', $post->id) }}">
                                        <img src="{{ asset('/storage/' . $post->image) }}" alt="" class="image">
                                    </a>
                                </div>
                                <div class="text_wrap">
                                    <div class="meta">
                                        <div class="cat">{{ $post->category->name }}</div>
                                        •
                                        <div class="date">{{ \Carbon\Carbon::parse($post->created_at)->format('d M Y') }}
                                        </div>
                                    </div>
                                    <a href="{{ route('blog.show', $post->id) }}">
                                        <div class="title">{{ $post->title }}</div>
                                    </a>
                                    <div class="excerpt">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 75) }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>Not Found</p>
                        @endforelse
                    </div>

                </div>
            </div>
        </section>

    </div>
@endsection
