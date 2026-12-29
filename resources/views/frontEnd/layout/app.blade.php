<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title> @yield('title') | {{env('APP_NAME')}}</title>
    <meta name="title" content="{{ $seo->meta_title ?? '' }}">
    <meta name="description" content="{{ $seo->meta_description ?? '' }}">
    <meta name="keywords" content="{{ $seo->meta_keywords ?? '' }}">
    <meta name="robots" content="{{ $seo->meta_robots ?? 'index, follow' }}">
    <meta name="author" content="{{env('APP_NAME')}}">
    <meta name="publisher" content="{{env('APP_NAME')}}">
    <link rel="canonical" href="{{ $seo->canonical_url ?? url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $seo->meta_title ?? '' }}">
    <meta property="og:description" content="{{ $seo->meta_description ?? '' }}">
    <meta property="og:image" content="{{ isset($seo->meta_image) ? asset($seo->meta_image) : asset('default-og-image.jpg') }}">
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="{{ $seo->meta_title ?? '' }}">
    <meta property="twitter:description" content="{{ $seo->meta_description ?? '' }}">
    <meta property="twitter:image" content="{{ isset($seo->meta_image) ? asset($seo->meta_image) : asset('default-og-image.jpg') }}">

    @if(!empty($seo->datalayer_json))
        <script>
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({!! $seo->datalayer_json !!});
        </script>
    @endif

    @if(!empty($seo->schema_script))
        {!! $seo->schema_script !!}
    @endif

    <link rel="icon" type="image/png" href="{{ asset($web_setting->favicon_logo) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&amp;family=Space+Grotesk:wght@300..700&amp;display=swap" rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="{{asset('/Frontend/')}}/css/bootstrap.min.css" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="{{asset('/Frontend/')}}/css/slicknav.min.css" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="{{asset('/Frontend/')}}/css/swiper-bundle.min.css">
    <!-- Font Awesome Icon Css-->
{{--    <link href="{{asset('/Frontend/')}}/css/all.min.css" rel="stylesheet" media="screen">--}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" />
    <!-- Animated Css -->
    <link href="{{asset('/Frontend/')}}/css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="{{asset('/Frontend/')}}/css/magnific-popup.css">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="{{asset('/Frontend/')}}/css/mousecursor.css">
    <!-- Main Custom Css -->
    <link href="{{asset('/Frontend/')}}/css/custom.css" rel="stylesheet" media="screen">
    <link href="{{ asset('Frontend/css/brand.css') }}?v=3" rel="stylesheet">
    <style>
        /* Eng | বাংলা language switch */
        .topbar-right { display: flex; align-items: center; justify-content: flex-end; gap: 18px; }
        .lang-switch { align-items: center; gap: 6px; line-height: 1; white-space: nowrap; }
        .lang-switch button { background: transparent; border: 0; border-radius: 6px; padding: 6px 9px; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; }
        .lang-switch button.active { background: rgba(255, 255, 255, .22); }
        .lang-switch span { color: #fff; opacity: .5; }
        .topbar-right ul { margin: 0; }
        .topbar-right ul li a i { margin: 0 !important; font-size: 16px; }
        @media (max-width: 767px) {
            .topbar-right { justify-content: center; flex-wrap: nowrap; gap: 14px; }
            .lang-switch button { padding: 5px 8px; font-size: 13px; }
        }

        /* Google-এর নিজস্ব widget ও উপরের banner লুকানো */
        #google_translate_element { position: absolute; left: -9999px; top: 0; }
        .goog-te-banner-frame, iframe.skiptranslate, .VIpgJd-ZVi9od-ORHb-OEVmcd, #goog-gt-tt { display: none !important; }
        body { top: 0 !important; }
    </style>
    @yield('css')
    @stack('css')
</head>
<body>
<!-- Preloader Start -->
<div class="preloader">
    <div class="loading-container">
        <div class="loading"></div>
        <div id="loading-icon"><img src="{{ asset($web_setting->favicon_logo) }}" alt=""></div>
    </div>
</div>
<!-- Preloader End -->

@include('frontEnd.layout.header')

<div id="google_translate_element"></div>

<div>
    @yield('body')
</div>

@include('frontEnd.layout.footer')

<div class="floating-container">
    <div class="floating-menu">
        <a href="tel:{{$web_setting->phone}}" class="floating-btn sub-btn bg-success text-white" title="Call Us">
            <i class="fa-solid fa-phone"></i>
        </a>
        <a href="{{$web_setting->messenger}}" target="_blank" class="floating-btn sub-btn text-white" style="background-color: #006aff;" title="Messenger">
            <i class="fa-brands fa-facebook-messenger"></i>
        </a>
        <a href="https://wa.me/{{$web_setting->whatsapp}}" target="_blank" class="floating-btn sub-btn text-white" style="background-color: #25d366;" title="WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
    </div>

    <div class="floating-btn main-btn" id="fab-trigger" style="background: #ee5b24;">
        <i class="fa-solid fa-comments main-icon"></i>
        <i class="fa-solid fa-xmark close-icon d-none"></i>
    </div>
    <a href="#" id="back-to-top" class="floating-btn sub-btn bg-secondary text-white" title="Back to Top">
        <i class="fa-solid fa-arrow-up"></i>
    </a>
</div>
<style>
    /* Container Wrapper */
    .floating-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Base Floating Button Style */
    .floating-btn {
        width: 55px;
        height: 55px;
        border-radius: 50px;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        cursor: pointer;
        transition: all 0.3s ease-in-out;
        text-decoration: none !important;
    }

    /* Main Button Specifics */
    .main-btn {
        color: white;
        font-size: 24px;
    }
    .main-btn:hover {
        transform: scale(1.1) rotate(15deg);
    }

    /* Sub-buttons Menu */
    .floating-menu {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 15px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
        transition: all 0.3s ease-in-out;
    }

    /* When Menu is Active/Open */
    .floating-container.active .floating-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    /* Sub-buttons Individual Style */
    .sub-btn {
        width: 45px;
        height: 45px;
        font-size: 18px;
        margin-top: 10px; /* একটার ওপর আরেকটার গ্যাপ */
    }
    .sub-btn:hover {
        transform: scale(1.1);
    }

    /* Back to Top specific hidden behavior */
    #back-to-top {
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s ease;
    }
    #back-to-top.show {
        opacity: 1;
        visibility: visible;
    }
</style>

<!-- Jquery Library File -->
<script src="{{asset('/Frontend/')}}/js/jquery.min.js"></script>
<!-- Bootstrap js file -->
<script src="{{asset('/Frontend/')}}/js/bootstrap.min.js"></script>
<!-- Validator js file -->
<script src="{{asset('/Frontend/')}}/js/validator.min.js"></script>
<!-- SlickNav js file -->
<script src="{{asset('/Frontend/')}}/js/jquery.slicknav.js"></script>
<!-- Swiper js file -->
<script src="{{asset('/Frontend/')}}/js/swiper-bundle.min.js"></script>
<!-- Counter js file -->
<script src="{{asset('/Frontend/')}}/js/jquery.waypoints.min.js"></script>
<script src="{{asset('/Frontend/')}}/js/counter.min.js"></script>
<!-- Magnific js file -->
<script src="{{asset('/Frontend/')}}/js/jquery.magnific-popup.min.js"></script>
<!-- SmoothScroll -->
<script src="{{asset('/Frontend/')}}/js/lenis.min.js"></script>
<!-- Parallax js -->
<script src="{{asset('/Frontend/')}}/js/parallaxie.js"></script>
<!-- MagicCursor js file -->
<script src="{{asset('/Frontend/')}}/js/gsap.min.js"></script>
<script src="{{asset('/Frontend/')}}/js/magiccursor.js"></script>
<!-- Text Effect js file -->
<script src="{{asset('/Frontend/')}}/js/SplitText.min.js"></script>
<script src="{{asset('/Frontend/')}}/js/ScrollTrigger.min.js"></script>
<!-- YTPlayer js File -->
<script src="{{asset('/Frontend/')}}/js/jquery.mb.YTPlayer.min.js"></script>
<!-- Wow js file -->
<script src="{{asset('/Frontend/')}}/js/wow.min.js"></script>
<!-- Split-letter animation breaks translation: keep the original HTML, and skip the animation when translated -->
<script>
    window.animatedTexts = Array.from(document.querySelectorAll('[class*="text-anime-style"]')).map(function (el) {
        return { el: el, html: el.innerHTML };
    });
    if (/googtrans=\/en\/bn/.test(document.cookie)) {
        window.animatedTexts.forEach(function (item) {
            item.el.className = item.el.className.replace(/text-anime-style-\d/g, '');
        });
    }
</script>
<!-- Main Custom js file -->
<script src="{{asset('/Frontend/')}}/js/function.js"></script>
<!-- Before </body> -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,bn',
            autoDisplay: false
        }, 'google_translate_element');
    }
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async></script>
<script>
    (function () {
        var current = /googtrans=\/en\/bn/.test(document.cookie) ? 'bn' : 'en';
        var timer = null;
        var buttons = document.querySelectorAll('.lang-switch button');

        function markActive() {
            buttons.forEach(function (btn) {
                btn.classList.toggle('active', btn.dataset.lang === current);
            });
        }

        function setCookie(lang) {
            var parts = location.hostname.split('.');
            var domains = [''];
            for (var i = 0; i < parts.length - 1; i++) {
                domains.push(';domain=.' + parts.slice(i).join('.'));
            }
            domains.forEach(function (domain) {
                document.cookie = 'googtrans=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/' + domain;
            });
            if (lang === 'bn') {
                document.cookie = 'googtrans=/en/bn;path=/';
            }
        }

        // reload ছাড়া কাজ না হলে শেষ উপায়
        function reloadWith(lang) {
            setCookie(lang);
            location.reload();
        }

        function toBangla() {
            // অক্ষরে অক্ষরে ভাঙা heading গুলো আগে জোড়া লাগানো, নাহলে অনুবাদ ভেঙে যায়
            (window.animatedTexts || []).forEach(function (item) {
                item.el.innerHTML = item.html;
            });

            var tries = 0;
            timer = setInterval(function () {
                var combo = document.querySelector('.goog-te-combo');
                if (combo && combo.options.length > 1) {
                    clearInterval(timer);
                    combo.value = 'bn';
                    combo.dispatchEvent(new Event('change'));
                    timer = setTimeout(function () {
                        if (!/translated-/.test(document.documentElement.className)) reloadWith('bn');
                    }, 4000);
                } else if (++tries > 30) {
                    clearInterval(timer);
                    reloadWith('bn');
                }
            }, 100);
        }

        function toEnglish() {
            // Google-এর লুকানো banner-এর "Show original" button চাপা
            var restore = null;
            document.querySelectorAll('iframe.skiptranslate, .goog-te-banner-frame').forEach(function (frame) {
                if (!restore && frame.contentDocument) {
                    restore = frame.contentDocument.querySelector('[id$=".restore"]');
                }
            });
            if (!restore) return reloadWith('en');
            restore.click();
            setCookie('en');
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.dataset.lang === current) return;
                clearInterval(timer);
                clearTimeout(timer);
                current = btn.dataset.lang;
                markActive();
                setCookie(current);
                if (current === 'bn') toBangla(); else toEnglish();
            });
        });

        markActive();
    })();
</script>
@yield('js')
@stack('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.querySelector('.floating-container');
        const trigger = document.getElementById('fab-trigger');
        const mainIcon = trigger.querySelector('.main-icon');
        const closeIcon = trigger.querySelector('.close-icon');
        const backToTop = document.getElementById('back-to-top');

        // Toggle menu items visibility on main button click
        trigger.addEventListener('click', function () {
            container.classList.toggle('active');

            // Icon change effect (Toggle between chat icon and Close X icon)
            if(container.classList.contains('active')) {
                mainIcon.classList.add('d-none');
                closeIcon.classList.remove('d-none');
            } else {
                mainIcon.classList.remove('d-none');
                closeIcon.classList.add('d-none');
            }
        });

        // Control "Back to Top" sub-button appearance on scroll
        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) { // ৩০০ পিক্সেল নিচে স্ক্রল করলে বাটন আসবে
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        // Smooth scroll behavior for back-to-top execution
        backToTop.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            // Scroll করার পর মেনুটা অটো বন্ধ করে দিতে চাইলে নিচের লাইনটি রাখতে পারো:
            container.classList.remove('active');
            mainIcon.classList.remove('d-none');
            closeIcon.classList.add('d-none');
        });
    });
</script>
</body>
</html>
