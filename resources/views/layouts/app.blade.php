<!DOCTYPE html>
<html class="no-js" lang="en" style="overflow-x:hidden;">

@include('parts.head')

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MXBSNJ52" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Yandex Tag Manager (noscript) -->
    <noscript>
        <div><img src="https://mc.yandex.ru/watch/101671474" style="position:absolute; left:-9999px;" alt="" />
        </div>
    </noscript>
    <!-- End Yandex Tag Manager (noscript) -->

    {{--  Подключаем loader  --}}
    @include('parts.loader')

    <header>
        @include('components.header')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        @include('components.form-subscribe')
        @include('components.footer')
        @include('components.modal-send-request')
        @include('components.modal-thank-you')
    </footer>

    <script src="{{ asset('av/js/jquery.min.js') }}"></script>
    <script src="{{ asset('av/js/jquery.sticky.min.js') }}"></script>
    <script src="{{ asset('av/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('av/js/remodal.min.js') }}"></script>
    <script src="{{ asset('av/js/slick.min.js') }}"></script>
    <script src="{{ asset('av/js/common.min.js') }}"></script>
    <script src="{{ asset('av/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('av/js/jquery.inputmask.min.js') }}"></script>
    <script src="{{ asset('js/site/send-form.js') }}"></script>
    <script src="{{ asset('js/site/captcha-reload.js') }}"></script>
    <script src="{{ asset('js/site/subscribe.js') }}"></script>
</body>

</html>
