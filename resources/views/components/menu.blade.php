<div class="mega_menu">
    <div class="first_mega_menu">
        <div class="container">
            <a href="#" class="back_to_menu visible-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10 4L6 8L10 12" stroke="#161616" stroke-width="1.67" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                Back to menu
            </a>
            <div class="first_mega_menu_content">
                <div class="developments_wrap">
                    <div class="mega_menu_title">Ongoing developments</div>
                    <div class="developments_items">
                        @foreach (\App\Models\Complex::all() as $complex)
                            @if ($complex->developments === 'building')
                                <a href="{{ route('complex.show', ['id' => $complex->id]) }}" class="item">
                                    <div class="image_wrap">
                                        <img src="{{ $complex->getFirstMediaUrl('complex_menu_image') }}"
                                            alt="{{ $complex->name }}">
                                        <div class="status">On sale</div>
                                    </div>
                                    <div class="title">
                                        {{ $complex->name }}{{ $complex->short_name ? ' • ' . $complex->short_name : '' }}
                                    </div>
                                    <div class="text">{{ $complex->menu_description }}</div>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="properties_wrap">
                    <div class="mega_menu_title">Resale properties</div>
                    <div class="properties_item" style="background-image: url({{ asset('av/img/image_16.jpg') }});">
                        <div class="text">Villas and apartments that are already providing passive income</div>
                        <a href="{{ route('properties.index') }}" class="link">Explore →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="last_mega_menu">
        <div class="container">
            <div class="last_mega_menu_content">
                <div class="mega_menu_title">Finished developments</div>
                <div class="menu_complex_list">
                    @foreach (\App\Models\Complex::all() as $complex)
                        @if ($complex->developments === 'finish')
                            <a href="{{ route('complex.show', ['id' => $complex->id]) }}" class="item">
                                <div class="image_wrap">
                                    <img src="{{ $complex->getFirstMediaUrl('complex_menu_image') }}"
                                        alt="{{ $complex->name }}">
                                    <div class="status out">Sold out</div>
                                </div>
                                <div class="title">
                                    {{ $complex->name }}{{ $complex->short_name ? ' • ' . $complex->short_name : '' }}
                                </div>
                                <div class="text">{{ $complex->menu_description }}</div>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
