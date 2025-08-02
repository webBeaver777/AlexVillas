@foreach ($complex->content as $content)
    <div class="content-block">
        @if ($content->getFirstMediaUrl('content_images'))
            <img src="{{ $content->getFirstMediaUrl('content_images') }}" alt="{{ $content->title }}">
        @endif

        @if ($content->title)
            <h3>{{ $content->title }}</h3>
        @endif

        @if ($content->text)
            <div class="rich-text-content">
                {!! $content->text !!}
            </div>
        @endif
    </div>
@endforeach
