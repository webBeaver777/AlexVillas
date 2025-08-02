@extends('layouts.app')

@section('title', 'Blog')

@section('content')
    <section class="newsletter_message">
        <div class="container">
            <div class="text">Stay up-to-date with the latest trends on the Real Estate market in Bali. <a
                    href="#">Sign
                    up for Newsletter</a></div>
        </div>
    </section>


    <section id="blog_page" class="blog_page">
        <div class="container">
            <div class="section_content">
                <div class="title_wrap">
                    <img src="{{ asset('av/img/serfer.png') }}" alt="" class="serfer">
                    <div class="small_title">RESOURCES</div>
                    <h2 class="title_h2">Surf the latest Bali real estate trends</h2>
                    <div class="text">Stay informed with market trends, investment strategies, and construction updates
                        to make confident, data-driven decisions.
                    </div>
                </div>
                <div class="blog_page_list_title">
                    <div class="title">Articles</div>
                </div>
                <div class="categories_list">
                    <a href="{{ route('blog') }}" class="cat_item {{ request('categoryId') ? '' : 'active' }}">All</a>
                    @forelse($categories as $cat)
                        <a href="{{ route('blog', ['categoryId' => $cat->id]) }}"
                            class="cat_item {{ request('categoryId') == $cat->id ? 'active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @empty
                        <p>Not Found</p>
                    @endforelse
                </div>
                <div class="blog_items">
                    @forelse($posts as $post)
                        <div class="item">
                            <a href="{{ route('blog.show', $post->id) }}" class="image_wrap">
                                <img src="{{ asset('/storage/' . $post->image) }}" alt="" class="image">
                            </a>
                            <div class="text_wrap">
                                <div class="meta">
                                    <div class="cat">{{ $post->category->name }}</div>
                                    •
                                    <div class="date">
                                        {{ \Carbon\Carbon::parse($post->created_at)->format('d M Y') }}
                                    </div>
                                </div>
                                <a href="{{ route('blog.show', $post->id) }}" class="title">{{ $post->title }}</a>
                                <div class="excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 75) }}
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
@endsection
