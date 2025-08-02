@if ($complex->location)
    <section id="location" class="location">
        <div class="container">
            <div class="section_content">
                <div class="complex_title_wrap">
                    <h2 class="title_h1">Location</h2>
                    <div class="num">3</div>
                </div>

                <div class="large_image">
                    <img src="{{ asset('storage/' . $complex->location->large_image_path) }}" alt="">
                    @if ($complex->location->large_image_path && $complex->location->area_name)
                        <div class="navbar">{{ $complex->location->area_name }}
                    @endif
                </div>
            </div>

            <div class="location_title">{{ $complex->location->title }}</div>
            <div class="location_text">{{ $complex->location->description }}</div>

            <div class="location_items">
                @foreach ($complex->location->features as $feature)
                    <div class="item">
                        <div class="icon_wrap">
                            <img src="{{ asset('storage/' . $feature['icon']) }}" alt="">
                        </div>
                        <div class="title">{{ $feature['title'] }}</div>
                        <div class="text">{{ $feature['description'] }}</div>
                    </div>
                @endforeach
            </div>

            @if ($complex->location->map_embed_url)
                <div class="map">
                    <iframe src="{{ $complex->location->map_embed_url }}" width="600" height="450"
                        style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            @endif
        </div>
        </div>
    </section>
@endif
