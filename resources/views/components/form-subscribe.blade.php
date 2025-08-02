<style>
    .response_message {
        margin-top: 15px;
        padding: 10px;
        border-radius: 4px;
        display: none;
    }

    .response_message.success {
        background-color: #d4edda;
        color: #155724;
    }

    .response_message.error {
        background-color: #f8d7da;
        color: #721c24;
    }

    .error_message {
        color: #721c24;
        margin-top: 5px;
        font-size: 14px;
    }

    input.error {
        border-color: #721c24 !important;
    }
</style>

<div id="subscribe_form" class="subscribe_form">
    <div class="container">
        <div class="subscribe_form_wrap">
            <img src="{{ asset('/av/img/v-logo.svg') }}" alt="Logo" class="v_logo">
            <div class="title">Sign up for our newsletter</div>
            <div class="text">
                Get exclusive updates on <span>new complexes, special offers, construction news, and investor
                    insights</span>—
                all in one place. Subscribe now and never miss an opportunity!
            </div>

            <form id="subscribeForm" style="display: block;" method="POST" action="{{ route('subscribe') }}">
                @csrf
                <div class="field_item" style="text-align: left">
                    <input type="email" name="mail" placeholder="Enter your email" required>
                    <div class="label"></div>
                </div>
                <div class="field_item">
                    <div class="captcha-wrapper">
                        <input type="text" name="captcha" placeholder="Enter captcha" required>
                        <img class="captcha-image" src="{{ captcha_src() }}" alt="captcha">
                        <button type="button" onclick="refreshCaptcha()" title="Обновить">
                            <i class="fas fa-sync-alt" style="color: white;"></i>
                        </button>
                    </div>
                    <div class="label"></div>
                </div>

                @include('parts.hiden-inputs-forms', [
                    'utm_medium' => 'form_eng_3',
                    'teg' => 'New_site',
                    'status_id' => '66336790',
                ])
                <button type="submit" class="btn_style">Subscribe</button>
            </form>
            <div id="subscribeResponse" class="response_message"></div>
        </div>
    </div>
</div>
