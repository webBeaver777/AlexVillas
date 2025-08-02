<script>
    var element = document.getElementsByTagName("header")[0];
    element.classList.add("transparent");
</script>

<div class="container">
    <div class="header__wrap">
        <a href="{{ route('home.index') }}" class="logo_wrap">
            <img src="{{ asset('av/img/logo.svg') }}" alt="Logo" class="logo">
        </a>
        <nav class="menu head_menu">
            <ul>
                <li><a href="#" class="get_mega_menu">Our Developments </a></li>
                <li><a href="https://rent.alexvillasgroup.com" target="_blank">Stay With Us</a></li>
                <li><a href="{{ route('about.index') }}">About us</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
            <div class="header_mob_btns visible-xs">
                <a href="#" class="header_mob_contact">
                    <img src="{{ asset('av/img/tg_icon.svg') }}" alt=""> Chat with us
                </a>
                <a href="#" class="btn_mob_style" data-remodal-target="modal">Contact us</a>
            </div>
            <div class="languages visible-xs">
                <div class="lang_title">Site language</div>
                <ul class="language_mob_chooser">
                    <li class="lang-en active"><a href="#" hreflang="en" title="EN (en)"><i>🇬🇧</i> English</a>
                    </li>
                    <li class="lang-ru"><a href="#" hreflang="ru" title="RU (ru)"><i>🇷🇺</i> Russian</a></li>
                    <li class="lang-ua"><a href="#" hreflang="ua" title="UA (ua)"><i>🇺🇦</i> Ukrainian</a></li>
                </ul>
            </div>
        </nav>
        <div class="header_btns hidden-xs">
            <div class="languages">
                <div class="lang_active">🇬🇧</div>
                <ul class="language-chooser">
                    <li class="lang-en active"><a href="#" hreflang="en" title="EN (en)"><i>🇬🇧</i> English</a>
                    </li>
                    {{--  TODO: запилить мультиязычность  --}}
                    {{--                    <li class="lang-ru"><a href="#" hreflang="ru" title="RU (ru)"><i>🇷🇺</i> Russian</a></li> --}}
                    {{--                    <li class="lang-ua"><a href="#" hreflang="ua" title="UA (ua)"><i>🇺🇦</i> Ukrainian</a></li> --}}
                </ul>
            </div>
            {{--  TODO: запилить правильную ссылку на chat  --}}
            {{--            <a href="#" class="header_contact"> --}}
            {{--                <img src="{{ asset('av/img/tg_icon.svg') }}" alt=""> Chat --}}
            {{--            </a> --}}
            <a href="#" class="btn_style" data-remodal-target="modal">Contact us</a>
        </div>
        <button class="toggle_mnu">
            <span class="sandwich">
                <span class="sw-topper"></span>
                <span class="sw-bottom"></span>
                <span class="sw-footer"></span>
            </span>
        </button>
    </div>
</div>

@include('components.menu')
