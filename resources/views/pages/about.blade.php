@extends('layouts.app')

@section('title', 'About')

@section('content')
    {{--  Белый цвет для header  --}}
    <script>
        document.querySelector('header').classList.remove('transparent');
    </script>

    <section id="about_page" class="about_page">
        <div class="container">
            <div class="section_content">
                <div class="title_wrap">
                    <h2 class="title_h1">#1 Full-cycle commercial real estate group in Bali market</h2>
                    <div class="text">Starting as a management company, we know how to satisfy tourist in Bali with
                        exceptional service to meet their expectations.
                    </div>
                </div>
                <div class="about_gallery">
                    <div class="item">
                        <img src="{{ asset('av/img/image_51.jpg') }}" alt="" class="image">
                        <div class="navbar">Sales team of AV</div>
                    </div>
                    <div class="item">
                        <img src="{{ asset('av/img/image_52.jpg') }}" alt="" class="image">
                        <div class="navbar">Sales team of AV</div>
                    </div>
                    <div class="item">
                        <img src="{{ asset('av/img/image_53.jpg') }}" alt="" class="image">
                        <div class="navbar">Sales team of AV</div>
                    </div>
                    <div class="item">
                        <img src="{{ asset('av/img/image_51.jpg') }}" alt="" class="image">
                        <div class="navbar">Sales team of AV</div>
                    </div>
                    <div class="item">
                        <img src="{{ asset('av/img/image_52.jpg') }}" alt="" class="image">
                        <div class="navbar">Sales team of AV</div>
                    </div>
                    <div class="item">
                        <img src="{{ asset('av/img/image_53.jpg') }}" alt="" class="image">
                        <div class="navbar">Sales team of AV</div>
                    </div>
                </div>
                <div class="advantages">
                    <div class="item">
                        <div class="title">10+</div>
                        <div class="text">Years in Bali Real Estate Market</div>
                    </div>
                    <div class="item">
                        <div class="title">1500+</div>
                        <div class="text">Team Members in AV Group</div>
                    </div>
                    <div class="item">
                        <div class="title">150+</div>
                        <div class="text">Properties in AV Management across the island</div>
                    </div>
                    <div class="item">
                        <div class="title">7</div>
                        <div class="text">Complexes in AV Construction portfolio</div>
                    </div>
                    <div class="item">
                        <div class="title">100,000+</div>
                        <div class="text">Satisfied guests</div>
                    </div>
                    <div class="item">
                        <div class="title">18,000</div>
                        <div class="text">m2 portfolio of delivered projects</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history">
        <div class="container">
            <div class="section_content">
                <h2 class="title_h2">
                    Rich history on <br>
                    the Bali island
                </h2>
                <div class="history_wrap">
                    <div class="history_content">
                        <div class="history_items">
                            <div class="item">
                                <div class="image_wrap">
                                    <img src="{{ asset('av/img/image_54.jpg') }}" alt="">
                                    <div class="text_wrap">
                                        <div class="title">First villa renovation completed</div>
                                        <div class="text">Starting as a management company, we know how to satisfy
                                            tourist
                                            with exepectional service
                                        </div>
                                    </div>
                                </div>
                                <div class="date">2014</div>
                            </div>
                            <div class="item">
                                <div class="image_wrap">
                                    <img src="{{ asset('av/img/image_55.jpg') }}" alt="">
                                    <div class="text_wrap">
                                        <div class="title">First AV Complex of 9 units is launched</div>
                                        <div class="text">Starting as a management company, we know how to satisfy
                                            tourist
                                            with exepectional service
                                        </div>
                                    </div>
                                </div>
                                <div class="date">2019</div>
                            </div>
                            <div class="item">
                                <div class="image_wrap">
                                    <img src="{{ asset('av/img/image_56.jpg') }}" alt="">
                                    <div class="text_wrap">
                                        <div class="title">FAV Construction has been launched</div>
                                        <div class="text">Starting as a management company, we know how to satisfy
                                            tourist
                                            with exepectional service
                                        </div>
                                    </div>
                                </div>
                                <div class="date">2021</div>
                            </div>
                            <div class="item">
                                <div class="image_wrap">
                                    <img src="{{ asset('av/img/image_54.jpg') }}" alt="">
                                    <div class="text_wrap">
                                        <div class="title">First villa renovation completed</div>
                                        <div class="text">Starting as a management company, we know how to satisfy
                                            tourist
                                            with exepectional service
                                        </div>
                                    </div>
                                </div>
                                <div class="date">2023</div>
                            </div>
                            <div class="item">
                                <div class="image_wrap">
                                    <img src="{{ asset('av/img/image_55.jpg') }}" alt="">
                                    <div class="text_wrap">
                                        <div class="title">First AV Complex of 9 units is launched</div>
                                        <div class="text">Starting as a management company, we know how to satisfy
                                            tourist
                                            with exepectional service
                                        </div>
                                    </div>
                                </div>
                                <div class="date">2024</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="core_values" class="core_values">
        <div class="container">
            <div class="section_content">
                <h2 class="title_h2">Our core values</h2>
                <div class="core_values_content">
                    <div class="core_values_items">
                        <div class="item">
                            <div class="core_values_title">Responsibility</div>
                            <div class="core_values_text">We see things through to the end and take responsibility for our
                                actions</div>
                        </div>
                        <div class="item">
                            <div class="core_values_title">Quality</div>
                            <div class="core_values_text">We strive to create products and services we can be proud of
                            </div>
                        </div>
                        <div class="item">
                            <div class="core_values_title">Innovation</div>
                            <div class="core_values_text">We search for and implement the best solutions to always stay
                                ahead Following these principles will help you adapt faster, achieve success, and build a
                                bright career in our company</div>
                        </div>
                    </div>
                    <div class="image_wrap">
                        <img src="{{ asset('av/img/image_57.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('components.home-service')

    @include('components.team', [
        'persons' => $persons,
        'title' => 'Our executives',
        'type' => 'executive',
    ])

    @include('components.team', [
        'persons' => $persons,
        'title' => 'Team of experts',
        'type' => 'expert',
    ])
@endsection
