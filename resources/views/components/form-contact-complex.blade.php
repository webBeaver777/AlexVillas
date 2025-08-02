<section id="cta" class="cta">
    <div class="container">
        <div class="section_content">
            <div class="title_wrap">
                <h2 class="title_h2_1">Get a personalized consultation from our <span>Complex Expert!</span></h2>
                <div class="text">Submit a request and our expert will contact you to consult on the complex
                    details.
                </div>
                // TODO: add author
                {{--                <div class="cta_author"> --}}
                {{--                    <img src="{{ asset('av/img/cta_author.jpg') }}" alt="" class="photo"> --}}
                {{--                </div> --}}
            </div>
            @include('parts.body-main-form', [
                'isMessage' => false,
            ])
        </div>
    </div>
</section>
