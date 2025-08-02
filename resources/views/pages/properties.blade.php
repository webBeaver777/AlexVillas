@extends('layouts.app')

@section('title', 'Properties')

@section('content')

    <script>
        var element = document.getElementsByTagName("header")[0];
        element.classList.add("transparent");
    </script>

    <section id="main_head" class="main_head" style="background-image: {{ asset('av/img/bg.jpg') }}">
        <div class="main_head_video_bg">
            <video autoplay="autoplay" data-autoplay loop="true" preload="auto" data-keepplaying id="promo"
                poster="{{ asset('av/img/bg.jpg') }}" muted="true" playsinline style="pointer-events: none;">
                <source type="video/mp4" src="{{ asset('av/video.mp4') }}" src="">
                <source type="video/mp4" src="{{ asset('av/video.mp4') }}" src="">
            </video>
        </div>
        <div class="container">
            <div class="main_head_content">
                <div class="hero_text_wrap">
                    <h1 class="main_head_title_2">Buy property that are already <span>generating income</span></h1>
                </div>
                <div class="text">Alex Villas Management ensures all properties are expertly managed with extensive
                    marketing, exceptional guest services, reliable maintenance, and transparent financial reporting.
                </div>
            </div>
        </div>
    </section>

    <section id="objects" class="objects">
        <div class="container">
            <div class="section_content">
                <h2 class="title_h2">Resale properties</h2>
                <div class="categories_list">
                    <a href="{{ route('properties.index') }}" class="cat_item {{ !$selectedComplexId ? 'active' : '' }}">SEE
                        ALL</a>
                    @foreach ($complexes as $complex)
                        <a href="{{ route('properties.index', ['complex_id' => $complex->id]) }}"
                            class="cat_item {{ $selectedComplexId == $complex->id ? 'active' : '' }}">
                            {{ $complex->name }}
                        </a>
                    @endforeach
                </div>

                <div class="objects_items">
                    @forelse($constructions as $construction)
                        <div class="item">
                            <div class="image_wrap">
                                <div class="image_gallery">
                                    @foreach ($construction->getMedia('constructions') as $media)
                                        <div class="side_item"><img src="{{ $media->getUrl() }}" alt=""></div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="text_wrap">
                                <div class="title">{{ $construction->name }}</div>
                                <div class="parameters">
                                    <div class="param">
                                        <div class="param_name">Unit price</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_2.svg') }}"
                                                alt="">{{ $construction->unit_price }}</div>
                                    </div>
                                    <div class="param">
                                        <div class="param_name">Space</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_2.svg') }}"
                                                alt="">{{ $construction->space }}</div>
                                    </div>
                                    <div class="param">
                                        <div class="param_name">Land lease term</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_2.svg') }}"
                                                alt="">{{ $construction->land_lease_term }}</div>
                                    </div>
                                    <div class="param">
                                        <div class="param_name">Monthly ROI</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_2.svg') }}"
                                                alt="">{{ $construction->monthly_roi }}</div>
                                    </div>
                                    <div class="param">
                                        <div class="param_name">Av. monthly income</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_1.svg') }}"
                                                alt="">{{ $construction->average_monthly_income }}</div>
                                    </div>
                                    <div class="param">
                                        <div class="param_name">Av. annual income</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_2.svg') }}"
                                                alt="">{{ $construction->average_annual_income }}</div>
                                    </div>
                                </div>
                                {{--                                <a href="#" class="btn_style">Ask for details →</a> --}}
                            </div>
                        </div>
                    @empty
                        <br>
                        <div class="no-items">No constructions found</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
