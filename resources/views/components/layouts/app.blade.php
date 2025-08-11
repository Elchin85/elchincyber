<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Theme --}}
    <link rel="stylesheet" href="{{ asset('/cyber/html.rometheme.net/recode') }}/css/style.css">
    <link rel="stylesheet"
        href="{{ asset('/cyber/html.rometheme.net/recode') }}/../../cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.0/animate.min.css">
    <link rel="stylesheet"
        href="{{ asset('/cyber/html.rometheme.net/recode') }}/../../cdn.jsdelivr.net/gh/shishirraven/animate-on-scroll%40v1.2/animation_utility.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('/cyber/html.rometheme.net/recode') }}/image/logo.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Sizin tema CSS-i -->
    <link rel="stylesheet" href="{{ asset('/cyber/html.rometheme.net/recode/css/style.css') }}">

    <title>ElchinCyber</title>


    @livewireStyles

</head>

<body>
    {{ $slot }}

    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/vendor/jquery.min.js"></script>
    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/vendor/swiper-bundle.min.js"></script>
    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/script.js"></script>
    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/swiper-script.js"></script>
    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/submit-form.js"></script>
    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/vendor/isotope.pkgd.min.js"></script>
    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/video_embedded.js"></script>
    <script src="{{ asset('/cyber/html.rometheme.net/recode') }}/js/vendor/fslightbox.js"></script>
    <script
        src="{{ asset('/cyber/html.rometheme.net/recode') }}/../../cdn.jsdelivr.net/gh/shishirraven/animate-on-scroll%40v1.0/oyethemes_onscroll_animation.js">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    @livewireScripts
</body>

</html>
