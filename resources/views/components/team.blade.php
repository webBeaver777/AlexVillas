<section id="experts" class="experts">
    <div class="container">
        <div class="section_content">
            <h2 class="title_h2">{{ $title }}</h2>
            <div class="experts_items">
                @foreach ($persons as $person)
                    @if ($person->type === $type && $person->is_active)
                        <div class="item">
                            <div class="image_wrap">
                                <img src="{{ $person->getFirstMediaUrl('team_images') }}" alt="">
                            </div>
                            <div class="name">{{ $person->name }}</div>
                            <div class="position">{{ $person->position }}</div>
                            <div class="text">{{ $person->description }}</div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
