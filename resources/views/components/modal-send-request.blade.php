{{--  Модальное окно для формы обратной связи  --}}

<div id="modal_form" class="remodal" data-remodal-id="modal" data-remodal-options="hashTracking: false">
    <button type="button" class="remodal-close" data-remodal-action="close"><span class="lnr-close"></span> Close
    </button>
    <div class="modal_content">
        <div class="text_wrap">
            <div class="form_title">Send a request</div>
            <form id="contactFormModal" method="post" action="{{ route('send.contact') }}">
                @csrf
                <div class="field_item">
                    <div class="number">01</div>
                    <div class="label">What’s your name?</div>
                    <input type="text" name="name" id="name" autocomplete="name"
                        placeholder="Enter full name*" required>
                </div>
                <div class="field_item">
                    <div class="number">02</div>
                    <div class="label">Phone number</div>
                    <input type="text" name="phone" id="phone" autocomplete="phone"
                        placeholder="Enter phone number" required>
                </div>
                <div class="field_item">
                    <div class="number">03</div>
                    <div class="label">Email address</div>
                    <input type="text" name="email" id="email" autocomplete="email"
                        placeholder="Enter email address" required>
                </div>
                <div class="field_item">
                    <div class="number">04</div>
                    <div class="label">Add your message</div>
                    <textarea name="message" id="message" rows="3" autocomplete="message" placeholder="Start typing..."></textarea>
                </div>
                <div class="field_item">
                    <div class="captcha-wrapper">
                        <img class="captcha-image" src="{{ captcha_src() }}" alt="captcha">
                        <input type="text" name="captcha" id="captcha" placeholder="Enter captcha" required>
                        <button type="button" onclick="refreshCaptcha()" title="Обновить">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                    <div class="label"></div>
                </div>

                @include('parts.hiden-inputs-forms', [
                    'utm_medium' => 'form_eng_1',
                    'teg' => 'New_site',
                    'status_id' => '66336790',
                ])

                <button type="submit" class="btn_style" id="send_contact">Send a request</button>
            </form>
        </div>
        <div class="image_wrap">
            <img src="{{ asset('av/img/form_image.jpg') }}" alt="" class="form_image">
        </div>
    </div>
</div>
