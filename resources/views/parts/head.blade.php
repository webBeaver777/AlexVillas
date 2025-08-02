<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Alex-Villas-Redesign')</title>
    <meta name="description" content="@yield('meta_description', 'Profitable investments in premium Real Estate in Bali. Full cycle: from design to property management. AVG - trusted experts with 10 years of experience.')">
    <meta name="keywords" content="@yield('meta_keywords', 'real estate investment Bali, Bali investment property 2025, premium villas Bali, Bali ROI property, buy villa in Bali, Alex Villas, passive income Bali, villas for investment, Bali real estate Canggu, construction in Bali')">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="format-detection" content="telephone=no">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="{{ asset('av/img/favicon/favicon.svg') }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('av/css/errors-forms.css') }}">
    <link rel="stylesheet" href="{{ asset('av/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('av/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('av/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('av/css/main.min.css') }}">
    <link rel="stylesheet" href="{{ asset('av/css/captcha.css') }}">

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-MXBSNJ52');
    </script>
    <!-- End Google Tag Manager -->

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m, e, t, r, i, k, a) {
            m[i] = m[i] || function() {
                (m[i].a = m[i].a || []).push(arguments)
            };
            m[i].l = 1 * new Date();
            for (var j = 0; j < document.scripts.length; j++) {
                if (document.scripts[j].src === r) {
                    return;
                }
            }
            k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(
                k, a)
        })
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(101671474, "init", {
            clickmap: true,
            trackLinks: true,
            accurateTrackBounce: true,
            webvisor: true
        });
    </script>
    <!-- /Yandex.Metrika counter -->
</head>
