<section id="complex" class="complex">
    <div class="complex_large_slider">
        @foreach ($allComplex as $complex)
            <div class="item">
                <div class="complex_bg"
                    style="background-image: url({{ $complex->getFirstMediaUrl('complex_background') }});"></div>
                <div class="container">
                    <div class="section_content">
                        <div class="status_meta">
                            @include('parts.complex-status', ['complex' => $complex])
                            <div class="status_param"><img src="{{ asset('av/img/tag.svg') }}" alt="">
                                {{ $complex->menu_description }}
                            </div>
                            <div class="status_param"><img src="{{ asset('av/img/lighting.svg') }}" alt="">
                                {{ $complex->unit_count }} units
                                available
                            </div>
                        </div>
                        <div class="title">
                            {{ $complex->short_name ? $complex->short_name . ' - ' : '' }}{{ $complex->name }}
                        </div>
                        <div class="text">Property in the heart of most touristic area in Bali covers total area
                            of {{ $complex->total_object_area }}.
                        </div>
                        <a href="{{ route('complex.show', ['id' => $complex->id]) }}" class="btn_style">View project
                            details →</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="complex_slider">
        @foreach ($allComplex as $complex)
            <div class="item active"
                style="background-image: url({{ $complex->getFirstMediaUrl('complex_menu_image') }});">
                @include('parts.complex-status', ['complex' => $complex])
                <div class="name">
                    {{ $complex->name }} {{ $complex->short_name ? '•' . $complex->short_name : '' }}
                </div>
            </div>
        @endforeach
    </div>
</section>
