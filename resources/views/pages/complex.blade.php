@extends('layouts.app')

@section('title', 'Complex')

@section('content')
    <section id="main_head" class="main_head complex_main_head"
        style="background-image: url({{ $complex->getFirstMediaUrl('complex_background') }})">
        <div class="container">
            <div class="complex_bener_content">
                <div class="status_meta">
                    @include('parts.complex-status')
                    <div class="status_param"><img src="{{ asset('av/img/tag.svg') }}"
                            alt="">{{ $complex->menu_description }}</div>
                    <div class="status_param"><img src="{{ asset('av/img/lighting.svg') }}" alt="">
                        {{ $complex->units_available }} units available
                    </div>
                </div>
                <div class="title">
                    {{ $complex->short_name ? $complex->short_name . ' - ' : '' }}{{ $complex->name }}
                </div>
                <div class="text">Property in the heart of most touristic area in Bali covers total area
                    of {{ $complex->total_object_area }}.
                </div>

                @if (isset($complex->location->map_embed_url))
                    <a href="#" class="btn_style" data-remodal-target="modal_map">Register Interest</a>
                @endif

                {{--  Show map modal  --}}
                @include('components.modal-map', ['url' => $complex->location->map_embed_url ?? ''])
            </div>
        </div>
    </section>

    <div class="complex_bar_section">
        <div class="container">
            <div class="complex_bar">
                <div class="complex_categories_list">
                    <a href="#facilities" class="cat_item active">Facilities</a>
                    <a href="#units" class="cat_item">Units</a>
                    <a href="#location" class="cat_item">Location</a>
                    {{-- TODO add adminpanel--}}
                    @if ($complex->id === 7)
                    <a href="#project_progress" class="cat_item">Progress</a>
                    @endif
                    <a href="#working_advantages" class="cat_item">About us</a>
                </div>
                <a href="#" class="btn_style" data-remodal-target="modal_map">Register Interest</a>
                <a href="https://api.whatsapp.com/send/?phone=6281138305453" class="viber_link" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18"
                        fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M15.3 2.5875C13.6125 0.9 11.3625 0 9 0C4.05 0 0 4.05 0 9C0 10.575 0.450007 12.15 1.23751 13.5L0 18L4.72501 16.7625C6.07501 17.4375 7.5375 17.8875 9 17.8875C13.95 17.8875 18 13.8375 18 8.8875C18 6.525 16.9875 4.275 15.3 2.5875ZM9 16.425C7.65 16.425 6.30001 16.0875 5.17501 15.4125L4.94999 15.3L2.13749 16.0875L2.92501 13.3875L2.69999 13.05C1.91249 11.8125 1.57499 10.4625 1.57499 9.1125C1.57499 5.0625 4.95 1.6875 9 1.6875C11.025 1.6875 12.825 2.475 14.2875 3.825C15.75 5.2875 16.425 7.0875 16.425 9.1125C16.425 13.05 13.1625 16.425 9 16.425ZM13.05 10.8C12.825 10.6875 11.7 10.125 11.475 10.125C11.25 10.0125 11.1375 10.0125 11.025 10.2375C10.9125 10.4625 10.4625 10.9125 10.35 11.1375C10.2375 11.25 10.125 11.25 9.89999 11.25C9.67499 11.1375 9.00001 10.9125 8.10001 10.125C7.42501 9.5625 6.97501 8.775 6.86251 8.55C6.75001 8.325 6.86251 8.2125 6.97501 8.1C7.08751 7.9875 7.2 7.875 7.3125 7.7625C7.425 7.65 7.42501 7.5375 7.53751 7.425C7.65001 7.3125 7.53751 7.2 7.53751 7.0875C7.53751 6.975 7.08751 5.85 6.86251 5.4C6.75001 5.0625 6.52501 5.0625 6.41251 5.0625C6.30001 5.0625 6.18749 5.0625 5.96249 5.0625C5.84999 5.0625 5.62499 5.0625 5.39999 5.2875C5.17499 5.5125 4.61251 6.075 4.61251 7.2C4.61251 8.325 5.39999 9.3375 5.51249 9.5625C5.62499 9.675 7.08749 12.0375 9.33749 12.9375C11.25 13.725 11.5875 13.5 12.0375 13.5C12.4875 13.5 13.3875 12.9375 13.5 12.4875C13.725 11.925 13.725 11.475 13.6125 11.475C13.5 10.9125 13.275 10.9125 13.05 10.8Z"
                            fill="#272727" fill-opacity="0.88" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <section id="complex_page_content" class="complex_page_content">
        <div class="container">
            <div class="section_content">
                <div class="complex_content">
                    <div class="left_wrap">
                        @if ($complex->id === 3 || $complex->id === 7)
                            <div class="awards">
                                <div class="item">
                                    <img src="{{ asset('av/img/awards_1.svg') }}" alt="" class="icon">
                                    <div class="text_wrap">
                                        <div class="title">BEST INVESTMENT RESIDENTIAL DEVELOPMENT</div>
                                        <div class="text">Indonesia Property Awards 2024</div>
                                    </div>
                                </div>
                                <div class="item">
                                    <img src="{{ asset('av/img/awards_1.svg') }}" alt="" class="icon">
                                    <div class="text_wrap">
                                        <div class="title">BEST RESIDENTIAL ARCHITECTURAL DESIGN</div>
                                        <div class="text">Indonesia Property Awards 2024</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="small_title">Overview</div>
                        <h2 class="title_h3">A mix of compact and family <br>apartments, designed for contemporary
                            living. And ideal opportunity for savvy investors alike.</h2>
                        <div class="parameters_title">Amenteties</div>
                        <ul class="parameters">
                            <li><img src="{{ asset('av/img/swimming-pool.svg') }}" alt=""> Huge pool area</li>
                            <li><img src="{{ asset('av/img/jacuzzi.svg') }}" alt=""> Spa</li>
                            <li><img src="{{ asset('av/img/spinning-bike.svg') }}" alt=""> Gym</li>
                            <li><img src="{{ asset('av/img/furnished-property.svg') }}" alt=""> Restaurant</li>
                            <li><img src="{{ asset('av/img/spinning-bike.svg') }}" alt=""> Fitness center</li>
                            <li><img src="{{ asset('av/img/users-meeting-2.svg') }}" alt=""> Community center</li>
                            <li><img src="{{ asset('av/img/furnished-property.svg') }}" alt=""> Security 24/7</li>
                            <li><img src="{{ asset('av/img/furnished-property.svg') }}" alt=""> Mini Cinema</li>
                        </ul>
                        <div class="parameters_title">Units</div>
                        <ul class="parameters">
                            @if ($complex->villas_count)
                                <li><img src="{{ asset('av/img/swimming-pool.svg') }}" alt="">
                                    {{ $complex->villas_count }}
                                    Villas
                                    <div class="li_text">{{ $complex->villas_type ?? '5BR, 3BR, 2BR options' }}</div>
                                </li>
                            @endif
                            @if ($complex->apartments_count)
                                <li><img src="{{ asset('av/img/jacuzzi.svg') }}" alt="">
                                    {{ $complex->apartments_count }}
                                    Apartments
                                    <div class="li_text">{{ $complex->apartments_type ?? '5BR, 3BR, 2BR options' }}</div>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <div class="right_wrap">
                        <div class="complex_table">
                            <div class="complex_table_item">
                                <div class="name">Status</div>
                                <div class="value">
                                    <div class="value_text"><b>{{ $complex->building_status }}</b></div>
                                    <a href="#project_progress" class="link go_to_link">See roadmap →</a>
                                </div>
                            </div>
                            <div class="complex_table_item">
                                <div class="name">Units available</div>
                                <div class="value">
                                    <div class="value_text">
                                        <b>{{ $complex->units_available }}</b>
                                    </div>
                                </div>
                            </div>
                            <div class="complex_table_item">
                                <div class="name">Expected ROI</div>
                                <div class="value">
                                    <div class="value_text"><b>{{ $complex->expected_roi }}</b></div>
                                </div>
                            </div>
                            <div class="complex_table_item">
                                <div class="name">Price range</div>
                                <div class="value">
                                    <div class="value_text"><b>{!! nl2br(e($complex->price_range)) !!}</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="complex_vidget">
                            <div class="title">Calculations for ROI for different units</div>
                            <a href="#" class="btn_style" data-remodal-target="modal">Download ROI Calculation</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="facilities" class="facilities">
        <div class="container">
            <div class="section_content">
                <div class="complex_title_wrap">
                    <h2 class="title_h1">Facilities & Area</h2>
                    <div class="num">1</div>
                </div>
                <div class="facilities_parameters">
                    <div class="item">
                        <div class="title">{{ $complex->total_object_area }}</div>
                        <div class="text">Total object area</div>
                    </div>
                    <div class="item">
                        <div class="title">{{ $complex->total_site_area }}</div>
                        <div class="text">Total site area</div>
                    </div>
                    <div class="item">
                        <div class="title">Huge pool area</div>
                        <div class="text">{{ $complex->huge_pool_area ?? 'For those who are tired of moving on his 2' }}
                        </div>
                    </div>
                </div>
                @include('components.complex-content', ['content' => $complex->content])
            </div>
        </div>
    </section>

    <section id="units" class="units">
        <div class="container">
            <div class="section_content">
                <div class="complex_title_wrap">
                    <h2 class="title_h1">Units</h2>
                    <div class="num">2</div>
                </div>
                <div class="units_slider_title">
                    @if ($complex->villas_count)
                        <span class="slider_title">Villas</span>
                    @endif
                </div>
                <div class="units_slider">
                    @foreach ($complex->constructions as $villa)
                        @if ($villa->type === 'villas')
                            <div class="item">
                                <div class="image_wrap">
                                    <div class="image_gallery">
                                        @foreach ($villa->getMedia('constructions') as $index => $media)
                                            <div class="side_item"><img src="{{ $media->getUrl() }}"
                                                    alt="{{ $villa->name }}"></div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="title">{{ $villa->name }}</div>
                                <div class="units_parameters">
                                    <div class="param">
                                        <div class="name">Unit price</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_1.svg') }}" alt="">
                                            {{ $villa->unit_price }}
                                        </div>
                                    </div>
                                    <div class="param">
                                        <div class="name">Space</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_2.svg') }}" alt="">
                                            {{ $villa->space }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="units_slider_title">
                    @if ($complex->apartments_count)
                        <span class="slider_title">Apartments</span>
                    @endif
                </div>
                <div class="units_slider">
                    @foreach ($complex->constructions as $villa)
                        @if ($villa->type === 'apartments')
                            <div class="item">
                                <div class="image_wrap">
                                    <div class="image_gallery">
                                        @foreach ($villa->getMedia('constructions') as $index => $media)
                                            <div class="side_item"><img src="{{ $media->getUrl() }}"
                                                    alt="{{ $villa->name }}"></div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="title">{{ $villa->name }}</div>
                                <div class="units_parameters">
                                    <div class="param">
                                        <div class="name">Unit price</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_1.svg') }}" alt="">
                                            {{ $villa->unit_price }}
                                        </div>
                                    </div>
                                    <div class="param">
                                        <div class="name">Space</div>
                                        <div class="value"><img src="{{ asset('av/img/icon_2.svg') }}" alt="">
                                            {{ $villa->space }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @include('components.form-contact-complex')

    @include('components.location')

    {{-- TODO add adminpanel--}}
    @if ($complex->id === 7)
    <section id="project_progress" class="project_progress">
        <div class="container">
            <div class="section_content">
                <div class="complex_title_wrap">
                    <h2 class="title_h1">New constractions {{ '- ' . $complex->short_name ?? 'complex' }}</h2>
                    <div class="num">4</div>
                </div>
                <div class="project_progress_content">
                    <div class="left_wrap">
                        <div class="project_progress_title">The estimated completion date is
                            {{ $complex->estimated_completion_date ?? 'Q2 2027' }}</div>
                        <div class="project_progress_text">Area is perfect for Airbnb and other booking services, as it
                            offers a sought-after location and well-developed infrastructure for daily and monthly
                            rentals
                        </div>
                        <div class="roadmap_title">Current Roadmap:</div>
                        <div class="roadmap_items">
                            <div class="item">
                                <img src="{{ asset('av/img/Check_Big.svg') }}" alt="" class="icon">
                                <div class="title">Planning & Permits</div>
                                <div class="text">Defining project scope, secure zoning approvals, and obtain necessary
                                    permits.
                                </div>
                            </div>
                            <div class="item">
                                <img src="{{ asset('av/img/Check_Big.svg') }}" alt="" class="icon">
                                <div class="title">Design & Architecture</div>
                                <div class="text">Developing architectural blueprints and finalize <br>construction
                                    plans.
                                </div>
                            </div>
                            <div class="item">
                                <img src="{{ asset('av/img/Check_Big_2.svg') }}" alt="" class="icon">
                                <div class="title">Site Preparation</div>
                                <div class="text">Clear land, lay foundations, and install essential infrastructure.
                                </div>
                            </div>
                            <div class="item">
                                <img src="{{ asset('av/img/Check_Big_3.svg') }}" alt="" class="icon">
                                <div class="title">Construction & Development</div>
                                <div class="text">Build structures, complete interiors, and ensure quality control.
                                </div>
                            </div>
                            <div class="item">
                                <img src="{{ asset('av/img/Check_Big_3.svg') }}" alt="" class="icon">
                                <div class="title">Finishing & Handover</div>
                                <div class="text">Final inspections, landscaping, and handing over units to residents.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="right_wrap">
                        <div class="project_progress_images">
                            <div class="item">
                                <img src="{{ asset('av/img/image_46.jpg') }}" alt="">
                                <div class="navbar">Camera 7.2</div>
                            </div>
                            <div class="item">
                                <img src="{{ asset('av/img/image_47.jpg') }}" alt="">
                                <div class="navbar">Camera 7.1</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <section id="working_advantages" class="working_advantages">
        <div class="container">
            <div class="section_content">
                <div class="complex_title_wrap">
                    <h2 class="title_h1">Why working with AV?</h2>
                    <div class="num">5</div>
                </div>
                <div class="working_advantages_items">
                    <div class="item">
                        <div class="image_wrap">
                            <img src="{{ asset('av/img/image_48.jpg') }}" alt="">
                        </div>
                        <div class="text_wrap">
                            <div class="title">We Develop</div>
                            <div class="text">
                                18 000 m² portfolio of completed projects
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="image_wrap">
                            <img src="{{ asset('av/img/image_49.jpg') }}" alt="">
                        </div>
                        <div class="text_wrap">
                            <div class="title">We Manage</div>
                            <div class="text">
                                150+ units under management
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="image_wrap">
                            <img src="{{ asset('av/img/image_50.jpg') }}" alt="">
                        </div>
                        <div class="text_wrap">
                            <div class="title">We Consult</div>
                            <div class="text">
                                $50 million in investments raised since 2021
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="faq">
        <div class="container">
            <div class="section_content">
                <div class="complex_title_wrap">
                    <h2 class="title_h1">Frequently Asked Questions</h2>
                    <div class="num">6</div>
                </div>
                <div class="faq_items">
                    <div class="item">
                        <div class="question">Legal Aspects of the Transaction: What’s the Cost? What to Check? Can I bring
                            my own lawyer?
                            <div class="togle"></div>
                        </div>
                        <div class="answer">
                            Legal support typically includes due diligence of the documents, which costs around $1,000. We
                            can recommend trusted and experienced lawyers, or you’re welcome to engage your own specialist.
                            The key requirement is that your lawyer must be licensed and have relevant experience in
                            Indonesia, particularly in Bali.

                            As for the notary, if you are in Bali, you can select a notary independently and pay their fee
                            separately. Keep in mind that notaries can be busy, so it’s best to plan this step in advance to
                            avoid delays with document signing.
                        </div>
                    </div>
                    <div class="item">
                        <div class="question">Who Will Manage My Property? Will I Receive Reports?
                            <div class="togle"></div>
                        </div>
                        <div class="answer">
                            Your property will be managed by AV Management. We provide monthly reports that include all key
                            data: rental income, all expenses, occupancy rates, and guest information. Payouts are processed
                            quarterly. You’ll always stay informed with detailed and transparent reporting in a convenient
                            format.
                        </div>
                    </div>
                    <div class="item">
                        <div class="question">How Many Projects Have Been Completed?
                            <div class="togle"></div>
                        </div>
                        <div class="answer">
                            To date, we have successfully delivered 7 residential complexes, including Complex 1 through
                            Complex 5, as well as the Airship and Gray&White Villas projects. In addition, we’ve completed
                            two standalone properties – Legko and Villa Tibo. In total, we’ve built over 17,523 m² (Complex
                            1–5), with an additional 63,341 m² currently under construction in Complex 7 and Complex 8.
                            These figures reflect our solid track record in completing large-scale developments and our deep
                            expertise in the Bali real estate market.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
