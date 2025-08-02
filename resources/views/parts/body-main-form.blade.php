<div class="form_wrap">
    <div class="form_title">Contact us</div>
    <form id="contactForm" action="{{ route('send.contact') }}" method="post">
        @csrf
        <div class="field_item">
            <div class="number">01</div>
            <div class="label">What’s your name?</div>
            <input type="text" name="name" id="name" autocomplete="name" placeholder="Enter full name*"
                required>
        </div>
        <div class="field_item">
            <div class="number">02</div>
            <div class="label">Phone number</div>
            <input type="text" name="phone" id="phone" autocomplete="phone" placeholder="Enter phone number*"
                required>
        </div>
        <div class="field_item">
            <div class="number">03</div>
            <div class="label">Email address</div>
            <input type="text" name="email" id="email" autocomplete="email" placeholder="Enter email address*"
                required>
        </div>
        @if ($isMessage)
            <div class="field_item">
                <div class="number">04</div>
                <div class="label">Add your message</div>
                <textarea name="message" id="message" autocomplete="message" rows="3" placeholder="Start typing..."></textarea>
            </div>
        @endif
        <div class="field_item">
            <div class="captcha-wrapper">
                <img class="captcha-image" src="{{ captcha_src() }}" alt="captcha">
                <input type="text" name="captcha" id="captcha" placeholder="Enter captcha" required>
                <button type="button" onclick="refreshCaptcha()" title="Обновить">
                    <i class="fas fa-sync-alt" style="color: white;"></i>
                </button>
            </div>
            <div class="label"></div>
        </div>

        @include('parts.hiden-inputs-forms', [
            'utm_medium' => 'form_eng_2',
            'teg' => 'New_site',
            'status_id' => '66336790',
        ])

        <button type="submit" class="btn_style">Book a Consultation</button>
    </form>
</div>
