<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sophistika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Roboto+Slab:wght@300;400&family=Open+Sans:ital,wght@0,300;0,400;1,300&display=swap">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" id="mw-sophistika-design-vars" media="all">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/sophistika.css') }}?v=2">
</head>
<body class="Sophistika">
<div id="main-container">

    {{-- Signature hero: full-bleed dark banner with the SOPHISTIKA wordmark and
         the translucent sticky nav. Shared chrome is kept Live-Editable via
         rel="global" edit regions, faithful to the legacy header. --}}
    <header id="header">
        <div id="header-overlay"></div>
        <div class="container edit" field="header_top" rel="global">
            <h1 id="logo" class="edit element" field="logo_top" rel="global">
                <a href="{{ site_url() }}">
                    <span>SOPHISTIKA</span>
                    <small>So sophisticated template</small>
                </a>
            </h1>
        </div>
        <a href="#content-holder" id="go-to-content-anchor" aria-label="Scroll to content">&#8964;</a>
        <div id="main-menu">
            <div class="container">
                <nav class="sophistika-nav" aria-label="Primary">
                    <module type="menu" name="header_menu" template="simple" id="header-main-menu"/>
                </nav>
                <div class="header-cart">
                    <module type="shop/cart" template="small_modal"/>
                </div>
            </div>
        </div>
    </header>

    <div id="content-holder">
        <div class="container">
            <div class="edit sophistika-page" data-layout-container field="content" rel="content">

                {{-- Home gallery slider (the legacy content-gallery-slider). --}}
                <div class="content-gallery-slider home-slider element">
                    <module type="pictures" template="slider" id="sophistika-home-slider"/>
                </div>

                {{-- Latest from the store. --}}
                <div class="box-container latest-items">
                    <h2 class="element section-title"><small>What's new</small> <span>From the store</span></h2>
                    <module type="shop/products" template="skin-1" limit="3" hide-paging="true"/>
                </div>

                <hr class="hr1">

                {{-- Latest news. --}}
                <div class="box-container latest-items">
                    <h2 class="element section-title"><small>Read the</small> <span>Latest News</span></h2>
                    <module type="posts" template="skin-1" limit="3" hide-paging="true"/>
                </div>

                <hr class="hr1">

                {{-- Clients strip. --}}
                <div class="box-container latest-items clients-strip">
                    <h2 class="element section-title"><span>Our Clients</span></h2>
                    <img class="element" src="{{ template_asset('img/clients.png') }}" alt="Our clients">
                </div>

            </div>
        </div>
    </div>

    <footer id="footer">
        <div class="container">
            <div class="footer-row">
                <div id="copyright" class="edit" field="footer_left" rel="global">
                    <p class="element">Copyright &copy; All rights reserved</p>
                </div>
                <div id="footer-menu" class="edit" field="footer_right" rel="global">
                    <module type="menu" name="footer_menu" template="simple"/>
                </div>
                <div id="powered">
                    <p>Powered by <a href="https://microweber.com" target="_blank" rel="noopener">Microweber</a></p>
                </div>
            </div>
        </div>
    </footer>

</div>

<script>
/* sophistika-ui: smooth scroll for the hero down-arrow */
(function () {
    'use strict';
    var anchor = document.getElementById('go-to-content-anchor');
    var target = document.getElementById('content-holder');
    if (anchor && target) {
        anchor.addEventListener('click', function (event) {
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        });
    }
})();
</script>
</body>
</html>
