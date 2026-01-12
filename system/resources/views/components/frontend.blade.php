<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HIPMI KETAPANG</title>
    <link rel="shortcut icon" href="{{ url('public/frontend') }}/assets/images/logo-hipmi.png">
    <link rel="stylesheet" href="{{ url('public/frontend') }}/assets/css/master.css">
    <link rel="stylesheet" href="{{ url('public/frontend') }}/assets/css/responsive.css">
    <link rel="stylesheet" href="{{ url('public/frontend') }}/assets/css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">



</head>

<body>

    <!--===Loader Start ===-->
    <div id="hipmi-loader">
        <div class="hipmi-loader-ring"></div>
        <div class="hipmi-loader-circle"></div>
    </div>
    <!--===Loader End ===-->


    <!--=== Wrapper Start ===-->
    <div class="wrapper">

        <!--=== Header Start ===-->
        <nav class="navbar navbar-default navbar-fixed navbar-transparent white bootsnav on no-full">
            <!--=== Start Top Search ===-->
            <div class="fullscreen-search-overlay" id="search-overlay"> <a href="#" class="fullscreen-close"
                    id="fullscreen-close-button"><i class="mdi mdi-close"></i></a>
                <div id="fullscreen-search-wrapper">
                    <form method="get" id="fullscreen-searchform">
                        <input type="text" value="" placeholder="Type and hit Enter..."
                            id="fullscreen-search-input" class="search-bar-top">
                        <i class="mdi mdi-magnify fullscreen-search-icon">
                            <input value="" type="submit">
                        </i>
                    </form>
                </div>
            </div>
            <!--=== End Top Search ===-->
            <x-layout.frontend.header />
        </nav>
        <!--=== Header End ===-->

        <!--=== Flex Slider Start ===-->
        <section class="pt-0 pb-0">
            {{ $slot }}
        </section>
        <!--=== Blogs End ===-->

        <!--=== Footer Start ===-->
        <x-layout.frontend.footer />
        <!--=== Footer End ===-->

        <!--=== GO TO TOP  ===-->
        <a href="#" id="back-to-top" title="Back to top">&uarr;</a>
        <!--=== GO TO TOP End ===-->

    </div>
    <!--=== Wrapper End ===-->

    <!--=== Javascript Plugins ===-->
    <script src="{{ url('public/frontend') }}/assets/js/jquery.min.js"></script>
    <script src="{{ url('public/frontend') }}/assets/js/validator.js"></script>
    <script src="{{ url('public/frontend') }}/assets/js/plugins.js"></script>
    <script src="{{ url('public/frontend') }}/assets/js/master.js"></script>
    <script src="{{ url('public/frontend') }}/assets/js/bootsnav.js"></script>

    <!--=== Javascript Plugins End ===-->
    <!-- Revolution js Files -->
    <script src="{{ url('public/frontend') }}/revolution/js/jquery.themepunch.tools.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.actions.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.carousel.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/jquery.themepunch.revolution.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.kenburn.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.layeranimation.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.migration.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.navigation.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.parallax.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.slideanims.min.js"></script>
    <script src="{{ url('public/frontend') }}/revolution/js/revolution.extension.video.min.js"></script>
    <!--== Javascript Plugins End ==-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
        $('[data-fancybox="gallery"]').fancybox({
            loop: true,
            buttons: [
                "zoom",
                "close"
            ]
        });
    </script>
    <script>
        window.addEventListener("load", function() {
            document.body.classList.add("loaded");
        });
    </script>

</body>

</html>
