<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Shop - ECW Track</title>

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/images/brand/logo.png') }}" rel="icon" />
</head>

<body class="inner-site">
    <header class="site-header">
        <div class="container header-inner">
            <button aria-controls="mainNav" aria-expanded="false" aria-label="Toggle Menu" class="mobile-toggle" id="mobileToggle">
                <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                        <path d="M31 617H844C861 617 875 631 875 648V727C875 744 861 758 844 758H31C14 758 0 744 0 727V648C0 631 14 617 31 617ZM31 305H844C861 305 875 319 875 336V414C875 431 861 445 844 445H31C14 445 0 431 0 414V336C0 319 14 305 31 305ZM31 -8H844C861 -8 875 6 875 23V102C875 119 861 133 844 133H31C14 133 0 119 0 102V23C0 6 14 -8 31 -8Z" transform="translate(0 875) scale(1 -1)"></path>
                    </svg></i>
            </button>
            <a aria-label="ECW Track, E-Careful Wachters (PVT) LTD Home" class="brand-logo" href="{{ url('/') }}">
                <img alt="ECW Track Logo" class="logo-img" src="{{ asset('assets/images/brand/logo.png') }}" />
                <span class="brand-copy">
                    <span class="logo-text"><strong>ECW</strong> Track</span>
                    <span class="brand-tagline">E-Careful Watchers (PVT) LTD</span>
                </span>
            </a>
            <nav aria-label="Main Navigation" class="main-nav" id="mainNav">
                <ul class="nav-list">
                    <li class="nav-item-dropdown">
                        <a href="{{ url('/about-us') }}">About Us </a><button aria-expanded="false" aria-label="Expand About Us menu" class="nav-expand" type="button"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M404 130C422 112 453 112 471 130L850 510C868 528 868 558 850 576L806 620C788 638 758 638 740 620L438 319L135 620C117 638 87 638 69 620L25 576C7 558 7 528 25 510Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i></button>
                        <ul class="nav-dropdown">
                            <li><a href="{{ url('/about-us') }}">Our Company</a></li>
                            <li><a href="{{ url('/our-history') }}">Our History</a></li>

                            <li><a href="{{ url('/our-team') }}">Our Team</a></li>
                        </ul>
                    </li>
                    <li class="nav-item-dropdown">
                        <a href="{{ url('/solutions') }}">Solutions </a><button aria-expanded="false" aria-label="Expand Solutions menu" class="nav-expand" type="button"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M404 130C422 112 453 112 471 130L850 510C868 528 868 558 850 576L806 620C788 638 758 638 740 620L438 319L135 620C117 638 87 638 69 620L25 576C7 558 7 528 25 510Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i></button>
                        <ul class="nav-dropdown">
                            <li><a href="{{ url('/for-individuals') }}">For Individuals</a></li>
                            <li><a href="{{ url('/for-businesses') }}">For Businesses</a></li>
                        </ul>
                    </li>
                    <li class="nav-item-dropdown">
                        <a href="{{ url('/industry') }}">Industry </a><button aria-expanded="false" aria-label="Expand Industry menu" class="nav-expand" type="button"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M404 130C422 112 453 112 471 130L850 510C868 528 868 558 850 576L806 620C788 638 758 638 740 620L438 319L135 620C117 638 87 638 69 620L25 576C7 558 7 528 25 510Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i></button>
                        <ul class="nav-dropdown">
                            <li><a href="{{ url('/oil-gas') }}">Oil &amp; Gas</a></li>
                            <li><a href="{{ url('/banking') }}">Banking</a></li>
                            <li><a href="{{ url('/pharma') }}">Pharma</a></li>
                            <li><a href="{{ url('/insurance') }}">Insurance</a></li>
                            <li><a href="{{ url('/fmcg') }}">FMCG</a></li>
                            <li><a href="{{ url('/textile') }}">Textile</a></li>
                            <li><a href="{{ url('/energy-chem') }}">Energy &amp; Chem</a></li>
                            <li><a href="{{ url('/logistics') }}">Logistics</a></li>
                            <li><a href="{{ url('/telecom') }}">Telecom</a></li>
                            <li><a href="{{ url('/automobile') }}">Automobile Assemblers</a></li>
                        </ul>
                    </li>
                    <li class="nav-item-dropdown"><a aria-current="page" class="nav-active" href="{{ url('/shop') }}">Shop </a></li>
                    <li class="nav-item-dropdown"><a href="{{ url('/media') }}">Media </a></li>
                    <li class="nav-item-dropdown"><a href="{{ url('/contact') }}">Contact Us</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="header-phone-group">
                    <a class="header-phone" href="tel:+923193130323">
                        <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M964 827 761 874C739 879 716 868 707 847L613 628C605 609 611 586 627 573L745 476C675 326 552 202 399 130L302 249C289 265 266 270 247 262L29 168C8 159 -4 136 1 114L48 -89C53 -110 72 -125 94 -125C594 -125 1000 280 1000 781C1000 803 985 822 964 827Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i><span>0319 313 0323</span>
                    </a>
                    <a class="header-phone" href="tel:0518001064">
                        <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M964 827 761 874C739 879 716 868 707 847L613 628C605 609 611 586 627 573L745 476C675 326 552 202 399 130L302 249C289 265 266 270 247 262L29 168C8 159 -4 136 1 114L48 -89C53 -110 72 -125 94 -125C594 -125 1000 280 1000 781C1000 803 985 822 964 827Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i><span>0518001064</span>
                    </a>
                </div>
                <a class="btn btn-primary btn-sm" href="https://ecwtrack.com/"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                            <path d="M812 0C916 0 1000 84 1000 188V562C1000 666 916 750 812 750H648C635 750 625 740 625 727V648C625 635 635 625 648 625H812C847 625 875 597 875 562V188C875 153 847 125 812 125H648C635 125 625 115 625 102V23C625 10 635 0 648 0ZM721 393 393 721C364 750 312 730 312 688V500H47C21 500 0 479 0 453V266C0 240 21 219 47 219H312V31C312 -11 364 -31 393 -2L721 326C739 344 739 375 721 393Z" transform="translate(0 875) scale(1 -1)"></path>
                        </svg></i>Login</a>
            </div>
        </div>
    </header>
    <main>
        <section class="about-hero new-hero shop-hero">
            <div class="about-hero-overlay"></div>
            <div class="about-hero-geo"></div>
            <div class="container about-hero-inner">
                <h1>Shop</h1>
                <p>Explore ECW Track products for vehicles and fleets. Contact us for pricing and availability.</p>
            </div>
        </section>
        <div class="about-breadcrumb-bar">
            <div class="container">
                <nav aria-label="Breadcrumb" class="about-breadcrumb"><a href="{{ url('/') }}">Home</a><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 625 1000" xmlns="http://www.w3.org/2000/svg">
                            <path d="M558 342C576 360 576 390 558 408L178 788C160 806 130 806 112 788L67 743C49 725 49 695 67 677L368 375L67 73C49 55 49 25 67 7L112 -38C130 -56 160 -56 178 -38Z" transform="translate(0 875) scale(1 -1)"></path>
                        </svg></i><span>Shop</span></nav>
            </div>
        </div>
        <section class="section-pad core-values-section shop-products-section" id="products">
            <div class="container">
                <div class="values-header">
                    <h2 class="about-section-title">ECW Track <span>Products</span></h2>
                    <p>Select a product to view its details, then order directly through WhatsApp.</p>
                    <p class="shop-sharing-note">Shop Now opens WhatsApp with the order details and a direct link to the selected
                        product.</p>
                </div>
                <div class="values-grid shop-products-grid">
                    <article class="value-card shop-product-card" id="premium" data-shop-details="premium">
                        <button class="shop-product-image" type="button" data-product-details-trigger aria-label="View Premium product details">
                            <img alt="ECW Track Premium vehicle tracking device" decoding="async" loading="lazy" src="{{ asset('assets/images/products/shop-premium.jpeg') }}" />
                        </button>
                        <div class="shop-product-content">
                            <h3>Premium</h3>
                            <p>Monitor live vehicle location, receive alerts, set geo-fences and review automated reports.</p>
                            <p class="shop-product-price">PKR 17,999</p>
                            <p class="shop-product-note">First-year service charges of PKR 8,000 included. 1-year device guarantee and
                                5-year device warranty.</p>
                            <ul class="shop-product-highlights">
                                <li>Control 20 mobiles and unlimited web access</li>
                                <li>Live location, geo-fencing and vehicle alerts</li>
                                <li>Android/iOS app and automated PDF reports</li>
                            </ul>
                            <a class="shop-product-details-link" href="#premium" data-product-details-trigger>View product details</a>
                            <a class="btn btn-primary shop-now" data-shop-order="" data-product-name="Premium GPS Tracking" data-product-price="PKR 17,999" data-product-link="#premium" data-product-details="First-year service charges PKR 8,000 included; 1-year device guarantee; 5-year device warranty; 20 mobile controls and unlimited web access; vehicle alerts, live location, geo-fencing and automated reports." href="https://wa.me/923193130323?text=Hello%20ECW%20Track%2C%20I%20am%20interested%20in%20the%20Premium%20GPS%20Tracking%20package%20(PKR%2017%2C999).">Shop
                                Now</a>
                        </div>
                    </article>
                    <article class="value-card shop-product-card" id="premium-pro" data-shop-details="premium-pro">
                        <button class="shop-product-image" type="button" data-product-details-trigger aria-label="View Premium Pro product details">
                            <img alt="ECW Track Premium Pro vehicle tracking device" decoding="async" loading="lazy" src="{{ asset('assets/images/products/shop-premium-pro.jpeg') }}" />
                        </button>
                        <div class="shop-product-content">
                            <h3>Premium Pro</h3>
                            <p>Check live traffic status, replay trips, manage multiple user logins and review automated reports.</p>
                            <p class="shop-product-price">PKR 19,999</p>
                            <p class="shop-product-note">First-year service charges of PKR 8,000 included. 1-year device guarantee and
                                5-year device warranty.</p>
                            <ul class="shop-product-highlights">
                                <li>Live traffic status and playback records</li>
                                <li>Multiple user login and vehicle overview</li>
                                <li>SMS alerts, support and automated PDF reports</li>
                            </ul>
                            <a class="shop-product-details-link" href="#premium-pro" data-product-details-trigger>View product
                                details</a>
                            <a class="btn btn-primary shop-now" data-shop-order="" data-product-name="Premium Pro GPS Tracking" data-product-price="PKR 19,999" data-product-link="#premium-pro" data-product-details="First-year service charges PKR 8,000 included; 1-year device guarantee; 5-year device warranty; live traffic status, playback records, multiple user login, vehicle overview, alerts and automated reports." href="https://wa.me/923193130323?text=Hello%20ECW%20Track%2C%20I%20am%20interested%20in%20the%20Premium%20Pro%20GPS%20Tracking%20package%20(PKR%2019%2C999).">Shop
                                Now</a>
                        </div>
                    </article>
                    <article class="value-card shop-product-card" id="premium-plus" data-shop-details="premium-plus">
                        <button class="shop-product-image" type="button" data-product-details-trigger aria-label="View Premium Plus product details">
                            <img alt="ECW Track Premium Plus vehicle tracking device" decoding="async" loading="lazy" src="{{ asset('assets/images/products/shop-premium-plus.jpeg') }}" />
                        </button>
                        <div class="shop-product-content">
                            <h3>Premium Plus</h3>
                            <p>Monitor vehicles, receive recovery alerts, and review route, mileage and driving behaviour reports.</p>
                            <p class="shop-product-price">PKR 23,999</p>
                            <p class="shop-product-note">First-year service charges of PKR 8,000 included. 1-year device guarantee and
                                5-year device warranty.</p>
                            <ul class="shop-product-highlights">
                                <li>Vehicle monitoring, location and recovery alerts</li>
                                <li>App access, dashboard and multiple user login</li>
                                <li>Route, mileage and driving behaviour reports</li>
                            </ul>
                            <a class="shop-product-details-link" href="#premium-plus" data-product-details-trigger>View product
                                details</a>
                            <a class="btn btn-primary shop-now" data-shop-order="" data-product-name="Premium Plus GPS Tracking" data-product-price="PKR 23,999" data-product-link="#premium-plus" data-product-details="First-year service charges PKR 8,000 included; 1-year device guarantee; 5-year device warranty; vehicle monitoring and recovery alerts, app access, dashboard, multiple user login and driving reports." href="https://wa.me/923193130323?text=Hello%20ECW%20Track%2C%20I%20am%20interested%20in%20the%20Premium%20Plus%20GPS%20Tracking%20package%20(PKR%2023%2C999).">Shop
                                Now</a>
                        </div>
                    </article>
                    <article class="value-card shop-product-card" id="dashcam" data-shop-details="dashcam">
                        <button class="shop-product-image" type="button" data-product-details-trigger aria-label="View Dash Cam product details">
                            <img alt="ECW Track Dash Cam device" decoding="async" loading="lazy" src="{{ asset('assets/images/products/shop-dashcam.jpeg') }}" />
                        </button>
                        <div class="shop-product-content">
                            <span class="shop-product-type">VEHICLE CAMERA</span>
                            <h3>Dash Cam</h3>
                            <p>View live vehicle surveillance and playback, with location, vehicle alerts and automated reports.</p>
                            <p class="shop-product-price">PKR 64,999</p>
                            <p class="shop-product-note">First-year service charges of PKR 8,000 included. 1-year device guarantee and
                                5-year device warranty.</p>
                            <ul class="shop-product-highlights">
                                <li>Live surveillance and playback records</li>
                                <li>Live location, alerts and vehicle monitoring</li>
                                <li>Android/iOS app and automated PDF reports</li>
                            </ul>
                            <a class="shop-product-details-link" href="#dashcam" data-product-details-trigger>View product details</a>
                            <a class="btn btn-primary shop-now" data-shop-order="" data-product-name="Dash Cam" data-product-price="PKR 64,999" data-product-link="#dashcam" data-product-details="First-year service charges PKR 8,000 included; 1-year device guarantee; 5-year device warranty; live surveillance, playback, live location, vehicle alerts and automated reports." href="https://wa.me/923193130323?text=Hello%20ECW%20Track%2C%20I%20am%20interested%20in%20the%20Dash%20Cam%20(PKR%2064%2C999).">Shop
                                Now</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="section-pad shop-rental-section" id="rental-services">
            <div class="container shop-rental-products">
                <article class="value-card shop-product-card shop-rental-product-card" data-shop-details="rental-services">
                    <button class="shop-product-image" type="button" data-product-details-trigger aria-label="View Rental Services product details">
                        <img alt="ECW Track fleet rental telematics device" decoding="async" loading="lazy" src="{{ asset('assets/images/products/shop-rental-services.jpeg') }}" />
                    </button>
                    <div class="shop-product-content">
                        <h3>Rental Services</h3>
                        <p>GPS tracking rental with monthly rates based on the number of vehicles in your fleet.</p>
                        <p class="shop-product-price">PKR 900-1,500 / month</p>
                        <ul class="shop-product-highlights">
                            <li>5–10 vehicles: PKR 1,500 per month</li>
                            <li>10–15 vehicles: PKR 1,300 per month</li>
                            <li>15–20 vehicles: PKR 1,100 per month</li>
                            <li>20–50 vehicles: PKR 900 per month</li>
                        </ul>
                        <p class="shop-product-note">Free installation, no yearly charges, lifetime guarantee, free maintenance and
                            24/7 support. Confirm eligibility and final rates with ECW Track.</p>
                        <a class="shop-product-details-link" href="#rental-services" data-product-details-trigger>View product
                            details</a>
                        <a class="btn btn-primary shop-now" data-shop-order="" data-product-name="ECW Track Fleet Rental Service" data-product-price="PKR 900–1,500 P/M, based on fleet size" data-product-link="#rental-services" data-product-details="Monthly rent bands as listed in the brochure: 5–10 vehicles PKR 1,500 P/M; 10–15 PKR 1,300 P/M; 15–20 PKR 1,100 P/M; 20–50 PKR 900 P/M. Brochure terms: free installation, no yearly charges, lifetime guarantee, free maintenance and 24/7 support. Please confirm applicable fleet band and terms." href="https://wa.me/923193130323?text=Hello%20ECW%20Track%2C%20I%20am%20interested%20in%20your%20Fleet%20Rental%20Service.%20Please%20share%20rates.">Shop
                            Now</a>
                    </div>
                </article>
            </div>
        </section>
        <section class="quote-cta-banner">
            <div class="container simple-cta">
                <div><span class="page-kicker">LET’S CONNECT</span>
                    <h2>Find the right solution for you</h2>
                    <p>Talk to ECW Track about your tracking and IoT requirements.</p>
                </div><a class="btn btn-outline-white" href="{{ url('/contact') }}#contact-form">Request a Quote</a>
            </div>
        </section>
    </main>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <footer class="site-footer" id="footer">
        <div class="footer-grid">
            <div class="footer-brand-col">
                <a class="brand-logo footer-logo" href="{{ url('/') }}">
                    <img alt="ECW Track Logo" class="logo-img" src="{{ asset('assets/images/brand/logo.png') }}">
                    <span class="logo-text text-white"><strong>ECW</strong> Track</span>
                    </img></a>
                <div class="social-links">
                    <a aria-label="Facebook" href="https://web.facebook.com/p/Ecw-Track-61571602181085/?_rdc=1&amp;_rdr#" rel="noopener noreferrer" target="_blank"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 625 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M545 312 573 493H399V611C399 661 423 709 501 709H580V863C580 863 508 875 440 875C297 875 204 788 204 631V493H45V312H204V-125H399V312Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i></a>
                    <a aria-label="Instagram" href="https://www.instagram.com/ecw_track" rel="noopener noreferrer" target="_blank"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M438 600C314 600 213 499 213 375C213 251 314 151 438 151C562 151 662 251 662 375C662 499 562 600 438 600ZM438 229C358 229 292 295 292 375C292 455 358 521 438 521C518 521 584 455 584 375C584 295 518 229 438 229ZM724 609C724 638 700 661 671 661C642 661 619 638 619 609C619 580 642 556 671 556C700 556 724 580 724 609ZM872 556C869 626 853 688 802 739C751 790 688 806 618 810C546 814 329 814 257 810C187 807 125 790 74 739C23 688 7 626 3 556C-1 484 -1 267 3 195C6 125 23 62 74 11C125 -40 187 -55 257 -59C329 -63 546 -63 618 -59C688 -56 751 -40 802 11C853 62 868 125 872 195C876 267 876 484 872 556ZM779 117C764 79 734 49 696 34C638 11 502 16 438 16C374 16 237 11 180 34C142 49 111 79 96 117C73 175 79 311 79 375C79 439 73 576 96 633C111 671 142 701 180 716C238 739 374 734 438 734C502 734 639 739 696 716C734 701 764 671 779 633C802 575 796 439 796 375C796 311 802 174 779 117Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i></a>
                    <a aria-label="X" href="https://x.com/EcwTrack" rel="noopener noreferrer" target="_blank"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M897 579C937 608 972 644 1000 685C963 669 923 657 882 653C925 678 957 718 972 766C933 743 888 725 842 716C805 756 751 781 692 781C578 781 487 689 487 576C487 560 489 544 492 529C322 538 171 620 70 744C52 714 42 678 42 640C42 569 78 507 133 470C99 471 68 481 41 496V493C41 393 111 311 205 292C188 288 169 285 151 285C138 285 125 286 112 288C138 207 214 148 304 146C234 91 145 58 49 58C32 58 16 59 0 61C91 3 199 -31 315 -31C692 -31 898 281 898 552C898 561 898 570 897 579Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i></a>
                    <a aria-label="LinkedIn" href="https://www.linkedin.com/in/ecw-track-063916237/?utm_source=share_via&amp;utm_content=profile&amp;utm_medium=member_android" rel="noopener noreferrer" target="_blank"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M196 0V584H14V0ZM105 664C163 664 210 712 210 770C210 828 163 875 105 875C47 875 0 828 0 770C0 712 47 664 105 664ZM875 0V321C875 478 842 599 658 599C570 599 510 550 486 504H483V584H309V0H491V289C491 365 505 439 599 439C692 439 694 352 694 284V0Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i></a>
                    <a aria-label="TikTok" href="https://www.tiktok.com/@ecw_track" rel="noopener noreferrer" target="_blank"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M875 465V636C827 636 781 650 744 675C690 710 651 766 639 832C637 845 635 859 635 873V875H463V193C463 113 398 47 318 47C238 47 172 113 172 193C172 273 238 338 318 338C333 338 347 336 361 332V507C347 509 333 510 318 510C143 510 0 368 0 193C0 18 143 -125 318 -125C493 -125 635 18 635 193V542C702 494 785 465 874 465Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i></a>
                    <a aria-label="YouTube" href="https://www.youtube.com/@ecarefulwatchers9069" rel="noopener noreferrer" target="_blank"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1125 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1074 633C1062 679 1025 716 979 728C896 750 562 750 562 750C562 750 229 750 146 728C100 716 63 679 51 633C29 549 29 374 29 374C29 374 29 200 51 116C63 70 100 34 146 22C229 0 562 0 562 0C562 0 896 0 979 22C1025 34 1062 70 1074 116C1096 200 1096 374 1096 374C1096 374 1096 549 1074 633ZM453 216V533L732 374Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i></a>
                </div>
                <h4 class="footer-contact-title">Contact Us</h4>
                <ul class="contact-list">
                    <li><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M981 502C937 468 879 425 680 280C640 251 570 186 500 187C431 187 361 250 320 280C121 425 63 468 19 502C11 508 0 503 0 493V94C0 42 42 0 94 0H906C958 0 1000 42 1000 94V493C1000 503 989 508 981 502ZM500 250C545 249 610 307 643 331C902 519 922 535 982 582C993 591 1000 605 1000 619V656C1000 708 958 750 906 750H94C42 750 0 708 0 656V619C0 605 7 591 18 582C78 535 98 519 357 331C390 307 455 249 500 250Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i><a href="mailto:ecarefulwatchers@gmail.com">ecarefulwatchers@gmail.com</a></li>
                    <li><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M964 827 761 874C739 879 716 868 707 847L613 628C605 609 611 586 627 573L745 476C675 326 552 202 399 130L302 249C289 265 266 270 247 262L29 168C8 159 -4 136 1 114L48 -89C53 -110 72 -125 94 -125C594 -125 1000 280 1000 781C1000 803 985 822 964 827Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i><a href="tel:+92518001064">0518001064</a></li>
                    <li>
                        <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 750 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M336 -105C355 -132 395 -132 414 -105C698 306 750 349 750 500C750 707 582 875 375 875C168 875 0 707 0 500C0 349 52 306 336 -105ZM375 344C289 344 219 414 219 500C219 586 289 656 375 656C461 656 531 586 531 500C531 414 461 344 375 344Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i>
                        <a href="https://maps.app.goo.gl/byTW2tHsPnkuQS3V9" rel="noopener noreferrer" target="_blank">Central Head Office ECW Track NASTP Islamabad</a>
                    </li>
                    <li><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M964 827 761 874C739 879 716 868 707 847L613 628C605 609 611 586 627 573L745 476C675 326 552 202 399 130L302 249C289 265 266 270 247 262L29 168C8 159 -4 136 1 114L48 -89C53 -110 72 -125 94 -125C594 -125 1000 280 1000 781C1000 803 985 822 964 827Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i><a href="tel:+923193130323">03193130323</a></li>
                    <li>
                        <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 750 1000" xmlns="http://www.w3.org/2000/svg">
                                <path d="M336 -105C355 -132 395 -132 414 -105C698 306 750 349 750 500C750 707 582 875 375 875C168 875 0 707 0 500C0 349 52 306 336 -105ZM375 344C289 344 219 414 219 500C219 586 289 656 375 656C461 656 531 586 531 500C531 414 461 344 375 344Z" transform="translate(0 875) scale(1 -1)"></path>
                            </svg></i>
                        <a href="https://maps.app.goo.gl/53k1bygaECtEmtKQA" rel="noopener noreferrer" target="_blank">KP Regional Head Office ECW Track, UET Charsadda Chock Mardan.</a>
                    </li>
                </ul>
            </div>
            <div class="footer-links-area">
                <div class="footer-col">
                    <h4>For Individuals</h4>
                    <ul>
                        <li><a href="{{ url('/for-individuals') }}#vehicle-tracking">Vehicle Tracking</a></li>
                        <li><a href="{{ url('/for-individuals') }}#bike-tracking">Bike Tracking</a></li>
                        <li><a href="{{ url('/for-individuals') }}#personal-tracking">Personal Tracking</a></li>
                    </ul>

                </div>
                <div class="footer-col">
                    <h4>For Businesses</h4>
                    <ul>
                        <li><a href="{{ url('/for-businesses') }}#fleet-management">Fleet Management Solution</a></li>
                        <li><a href="{{ url('/for-businesses') }}#fuel-management">Fuel Management Solution</a></li>
                        <li><a href="{{ url('/for-businesses') }}#vehicle-video-surveillance">Vehicle Video Surveillance</a></li>

                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ url('/about-us') }}">About Us</a></li>
                        <li><a href="{{ url('/contact') }}#privacy">Privacy Policy</a></li>
                        <li><a href="{{ url('/contact') }}#terms">Terms &amp; Conditions</a></li>


                    </ul>
                    <a class="btn btn-outline-red btn-sm mt-20" href="{{ url('/contact') }}#contact-form">Request a Quote</a>
                </div>
            </div>
        </div>
    </footer><a aria-label="Chat on WhatsApp" class="whatsapp-float" href="https://wa.me/923193130323" rel="noopener noreferrer" target="_blank">
        <span class="wa-label">Need Help? Chat with us</span>
        <span class="wa-icon"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                    <path d="M744 685C662 767 553 812 437 812C198 812 4 618 4 379C4 303 24 228 62 162L0 -62L230 -2C293 -37 364 -55 437 -55C676 -55 875 140 875 379C875 495 826 603 744 685ZM437 18C372 18 309 35 254 68L241 76L104 40L141 173L132 187C96 244 77 311 77 379C77 578 239 739 438 739C534 739 624 702 692 634C760 566 802 475 802 379C802 180 636 18 437 18ZM635 288C624 293 571 319 561 323C551 327 544 329 537 318C530 307 508 282 502 275C496 268 490 267 479 272C415 304 373 329 331 401C320 420 342 420 363 461C367 468 365 474 362 479C359 484 338 538 329 560C320 581 311 579 304 579H284C277 579 265 576 255 565C245 554 217 528 217 475C217 422 256 370 261 363C266 356 337 246 446 199C515 169 542 167 576 172C597 175 640 199 649 224C658 249 658 271 655 275C652 280 646 283 635 288Z" transform="translate(0 875) scale(1 -1)"></path>
                </svg></i></span>
    </a>
</body>

</html>