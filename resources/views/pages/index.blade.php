@extends('layouts.app')

@section('title', 'Real Estate Investments in Bali - Up to 16 % ROI | Alex Villas Group')

@section('content')
    <section id="main_head" class="main_head" style="background-image: url({{ asset('av/img/bg.jpg') }})">
        <div class="main_head_video_bg">
            <video autoplay="autoplay" data-autoplay loop="true" preload="auto" data-keepplaying controls="false"
                id="promo" poster="{{ asset('av/img/bg.jpg') }}" muted="true" playsinline style="pointer-events: none;">
                <source type="video/mp4"
                    src="{{ $mainHeadSection?->getFirstMediaUrl('video_url') ?: asset('av/video.mp4') }}" />
            </video>
        </div>
        <div class="container">
            <div class="main_head_content">
                <div class="hero_text_wrap">
                    <div class="small_desc">{{ $mainHeadSection?->title }}</div>
                    <h1 class="main_head_title"><img
                            src="{{ $mainHeadSection?->getFirstMediaUrl('background_image') ?: asset('av/img/Logo_text.svg') }}"
                            alt=""></h1>
                    <div class="hero_adv">
                        <div class="item">
                            {{ $mainHeadSection?->adv_item_1 }}
                        </div>
                        <div class="item">
                            {{ $mainHeadSection?->adv_item_2 }}
                        </div>
                        <div class="item">
                            {{ $mainHeadSection?->adv_item_3 }}
                        </div>
                    </div>
                </div>
                <a href="#" class="btn_style" data-remodal-target="modal">Investment Opportunities →</a>
            </div>
        </div>
    </section>

    <section id="about" class="about">
        <img src="{{ asset('av/img/marszalo_1984.png') }}" alt="" class="about_bg">
        <div class="container">
            <div class="section_content">
                <div class="small_title">{{ $blockTwoSection?->title ?? 'It is necessary to fill in the field' }}</div>
                <div class="about_content">
                    <div class="text_wrap">
                        <div class="text">
                            <p>{{ $blockTwoSection?->description ?? 'It is necessary to fill in the field' }}</p>
                        </div>
                    </div>
                    <div class="about_advantages">
                        @foreach ($blockTwoSection->advantages ?? [] as $item)
                            @if (!empty($item['number']) || !empty($item['text']))
                                <div class="item animation_5">
                                    <div class="title"><span class="number">{{ $item['number'] }}</span>+</div>
                                    <div class="text">{{ $item['text'] }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="frame_section_1" class="frame_section">
        <div class="text_wrap">
            <div class="text_wrap_content">
                <img src="{{ asset('av/img/quote_icon.svg') }}" alt="" class="quote_icon">
                <div class="quote_text animation_5">
                    {!! htmlspecialchars_decode($blockThirdSection?->text ?? '') !!}
                </div>
                <div class="quthor">
                    <div class="quthor_name">{{ $blockThirdSection?->author ?? '' }}</div>
                    <div class="quthor_position">{{ $blockThirdSection?->position ?? '' }}</div>
                </div>
            </div>
        </div>
        <div class="image_wrap">
            <img src="{{ $blockThirdSection?->getFirstMediaUrl('b3_author_image') ?? asset('av/img/image_1.jpg') }}"
                alt="">
        </div>
    </section>

    <section id="frame_section_2" class="frame_section">
        <div class="image_wrap">
            <img src="{{ $blockFourSection?->getFirstMediaUrl('b4_image') ?? asset('av/img/image_2.jpg') }}"
                alt="">
            <div class="navbar">{{ $blockFourSection?->complex_name ?? '' }}</div>
        </div>
        <div class="text_wrap">
            <div class="text_wrap_content">
                <div class="text_content">
                    <div class="large_number">{{ $blockFourSection?->yellow_digit ?? '' }}</div>
                    <div class="text">{{ $blockFourSection?->text_up ?? '' }}</div>
                </div>
                <div class="down_text">
                    {{ $blockFourSection?->text_down ?? '' }}
                </div>
            </div>
        </div>
    </section>

    <section id="frame_section_3" class="frame_section">
        <div class="text_wrap">
            <div class="text_wrap_content">
                <div class="text_content">
                    <div class="large_number white">{{ $blockFiveSection?->white_digit ?? '' }}</div>
                </div>
                <div class="down_text white">
                    {{ $blockFiveSection?->text ?? '' }}
                </div>
            </div>
        </div>
        <div class="image_wrap">
            <img src="{{ $blockFiveSection?->getFirstMediaUrl('b5_image') ?? asset('av/img/image_3.jpg') }}"
                alt="">
        </div>
    </section>

    <section id="development" class="development">
        <img src="{{ asset('av/img/image_4.png') }}" alt="" class="development_bg">
        <div class="container">
            <div class="section_content">
                <div class="development_label">{!! htmlspecialchars_decode($blockSixthSection?->label_text ?? '') !!}</div>
                <div class="text">{!! htmlspecialchars_decode($blockSixthSection?->text_up ?? '') !!}</div>
                <div class="development_title">{!! htmlspecialchars_decode($blockSixthSection?->text_down ?? '') !!}</div>
            </div>
        </div>
    </section>

    @include('components.complex-slider', ['allComplex' => $allComplex])

    <section id="cta" class="cta">
        <div class="container">
            <div class="section_content">
                <div class="title_wrap">
                    <h2 class="title_h2">Need a custom solution for your <span>investment portfolio?</span></h2>
                    <div class="text">Submit a request and our expert will contact you as soon as possible to discover
                        best options for you
                    </div>
                    <div class="contacts_items">
                        <div class="contacts_item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M21 4.5H3C2.17157 4.5 1.5 5.17157 1.5 6V18C1.5 18.8284 2.17157 19.5 3 19.5H21C21.8284 19.5 22.5 18.8284 22.5 18V6C22.5 5.17157 21.8284 4.5 21 4.5ZM19.35 6L12 11.085L4.65 6H19.35ZM3 18V6.6825L11.5725 12.615C11.8296 12.7934 12.1704 12.7934 12.4275 12.615L21 6.6825V18H3Z"
                                    fill="#FDB525"></path>
                            </svg>
                            <a href="mailto:Sales@alex.villas" class="contacts_link">Sales@alex.villas</a>
                            <div class="contacts_text">Share your questions or ideas, and we’ll respond quickly.</div>
                        </div>
                        <div class="contacts_item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M19.5001 21.75H19.3726C4.63507 20.9025 2.54257 8.4675 2.25007 4.6725C2.20247 4.07657 2.39399 3.48619 2.78236 3.03169C3.17072 2.57719 3.724 2.29593 4.32007 2.25H8.45257C9.06728 2.24941 9.62013 2.62392 9.84757 3.195L10.9876 6C11.2119 6.55736 11.0821 7.19483 10.6576 7.62L9.06007 9.2325C9.57121 12.1372 11.8417 14.4137 14.7451 14.9325L16.3726 13.32C16.8042 12.9001 17.445 12.779 18.0001 13.0125L20.8276 14.145C21.3898 14.3795 21.7544 14.9308 21.7501 15.54V19.5C21.7501 20.7426 20.7427 21.75 19.5001 21.75ZM4.50007 3.75C4.08586 3.75 3.75007 4.08579 3.75007 4.5V4.56C4.09507 9 6.30757 19.5 19.4551 20.25C19.6541 20.2623 19.8498 20.1949 19.999 20.0626C20.1481 19.9303 20.2385 19.744 20.2501 19.545V15.54L17.4226 14.4075L15.2701 16.545L14.9101 16.5C8.38507 15.6825 7.50007 9.1575 7.50007 9.09L7.45507 8.73L9.58507 6.5775L8.46007 3.75H4.50007Z"
                                    fill="#FDB525"></path>
                            </svg>
                            <a href="tel:+966546303318" class="contacts_link">+966546303318</a>
                            <div class="contacts_text">Contact us directly for immediate assistance.</div>
                        </div>
                    </div>
                </div>
                @include('parts.body-main-form', [
                    'isMessage' => true,
                ])
            </div>
        </div>
    </section>

    @include('components.home-service')

    <section id="home_resources" class="home_resources">
        <div class="container">
            <div class="section_content">
                <div class="title_wrap">
                    <img src="{{ asset('av/img/serfer.png') }}" alt="" class="serfer">
                    <div class="small_title">RESOURCES</div>
                    <h2 class="title_h2">Surf the latest Bali real estate trends</h2>
                    <div class="text">Stay informed with market trends, investment strategies, and construction updates
                        to make confident, data-driven decisions.
                    </div>
                    <div class="home_resources_list_title">
                        <div class="title">Featured resources</div>
                        <a href="{{ route('properties.index') }}" class="link">Explore all resources →</a>
                    </div>
                </div>
                <div class="home_resources_content">
                    <div class="left_wrap">
                        <a href="{{ route('blog.show', $lastPost->id) }}" class="item">
                            <div class="image_wrap">
                                <img src="{{ asset('/storage/' . $lastPost->social_image) }}" alt=""
                                    class="image">
                            </div>
                            <div class="text_wrap">
                                <div class="meta">
                                    <div class="cat">Overview</div>
                                    •
                                    <div class="date">24 Jan 2025</div>
                                </div>
                                <div class="title">Is Bali still a good investment in 2025?</div>
                                <div class="excerpt">Explore the current state of Bali's property market in 2025,
                                    including
                                    key trends, ROI potential, and expert insights to help you...
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="right_wrap">
                        @foreach ($randomPosts as $item)
                            <a href="{{ route('blog.show', $item->id) }}" class="item">
                                <div class="image_wrap">
                                    <img src="{{ asset('/storage/' . $item->image) }}" alt="{{ $item->title }}"
                                        class="image">
                                </div>
                                <div class="text_wrap">
                                    <div class="meta">
                                        <div class="cat">{{ $item->category->name }}</div>
                                        •
                                        <div class="date">
                                            {{ $item->created_at->format('j F Y г.') }}</div>
                                    </div>
                                    <div class="title">{{ $item->title }}</div>
                                    <div class="excerpt">{{ Str::limit(strip_tags($item->content), 100, '...') }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
