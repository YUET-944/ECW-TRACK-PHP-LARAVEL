<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link href="{{ asset('assets/images/brand/logo.png') }}" rel="icon" type="image/png" />
    <title>ECW Track - E-Careful Watchers</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
</head>

<body>
    <!-- Header / Navigation -->
    <header class="site-header">
        <div class="container header-inner">
            <button aria-controls="mainNav" aria-expanded="false" aria-label="Toggle Menu" class="mobile-toggle" id="mobileToggle">
                <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/sv  g">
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
                    <li class="nav-item-dropdown"><a href="{{ url('/shop') }}">Shop </a></li>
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
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-bg-overlay"></div>
            <div class="container hero-inner">
                <div class="hero-content">
                    <div class="hero-promo-tag">
                        <img alt="Vehicle Tracking Price Drop" class="hero-promo-image" src="{{ asset('assets/images/banners/hero-vehicle-tracking-promo.png') }}" />
                    </div>
                    <h1 class="hero-title">
                        Pakistan's <span class="text-red">Leading</span><br />
                        Vehicle Tracking System
                    </h1>
                    <p class="hero-description">GPS tracking, fleet management, and connected security solutions for drivers and businesses across Pakistan.</p>
                    <div class="hero-cta-row">
                        <a class="btn btn-dark-outline" href="{{ url('/shop') }}#products">Get Tracker</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Solutions Grid Section -->
        <section class="solutions-section" id="solutions">
            <div class="container">
                <div class="solutions-layout">
                    <div class="solutions-left">
                        <h2 class="section-heading">
                            Our Top-Notch <span class="text-red">Tracking and IoT Solutions</span>
                        </h2>
                        <p class="section-subtext">
                            We offer best-in-class tracking and IoT solutions tailored to your business and
                            personal security requirements.
                        </p>
                        <div class="solutions-grid">
                            <a class="solution-card active" data-alt="Vehicle tracking solution" data-img="assets/images/solutions/Vehicle-Tracking.png" href="{{ url('/vehicle-tracking') }}">
                                <div class="solution-icon">
                                    <img alt="" aria-hidden="true" class="solution-icon-image" src="{{ asset('assets/images/icons/vehicle-location-icon.png') }}" />
                                </div>
                                <h3>Vehicle Tracking</h3>
                            </a>
                            <a class="solution-card" data-alt="Fuel Management Solution" data-img="assets/images/solutions/Fuel-Management-Solution.png" href="{{ url('/fuel-management') }}">
                                <div class="solution-icon">
                                    <img alt="" aria-hidden="true" class="solution-icon-image" src="{{ asset('assets/images/icons/fuel-management-icon.png') }}" />
                                </div>
                                <h3>Fuel Management Solution</h3>
                            </a>
                            <a class="solution-card" data-alt="Commercial fleet truck" data-img="assets/images/solutions/Fleet-Management-Solution.png" href="{{ url('/fleet-management') }}">
                                <div class="solution-icon">
                                    <img alt="" aria-hidden="true" class="solution-icon-image" src="{{ asset('assets/images/icons/fleet-management-icon.png') }}" />
                                </div>
                                <h3>Fleet Management Solution</h3>
                            </a>
                            <a class="solution-card" data-alt="Vehicle Video Surveillance" data-img="assets/images/solutions/Vehicle-Video-Surveillance.png" href="{{ url('/vehicle-video-surveillance') }}">
                                <div class="solution-icon">
                                    <img alt="" aria-hidden="true" class="solution-icon-image" src="{{ asset('assets/images/icons/video-surveillance-icon.png') }}" />
                                </div>
                                <h3>Vehicle Video Surveillance</h3>
                            </a>

                        </div>
                    </div>
                    <div class="solutions-right">
                        <div class="truck-showcase">
                            <div class="stripe-1"></div>
                            <div class="stripe-2"></div>
                            <div class="ground-wedge"></div>
                            <img alt="Vehicle tracking solution" class="truck-img" id="solutionPreviewImg" src="{{ asset('assets/images/solutions/Vehicle-Tracking.png') }}">
                            </img>
                        </div>
                    </div>
                </div>
                <div class="solutions-footer">
                    <a class="btn btn-outline-red" href="{{ url('/solutions') }}">See Our Full Range of Offering Solutions</a>
                </div>
            </div>
        </section>
        <!-- What Makes Us Unique Section -->
        <section class="unique-section" id="unique">
            <div class="container">
                <h2 class="section-heading text-center">
                    What Makes Us <span class="text-red">Unique</span>
                </h2>
                <div class="unique-content">
                    <div class="unique-illustration">
                        <img alt="" aria-hidden="true" id="uniqueIllustration" src="{{ asset('assets/images/illustrations/our-services-map.png') }}" />
                    </div>
                    <div class="unique-info">
                        <div aria-label="Feature navigation" class="unique-controls">
                            <span aria-label="Feature 1 of 4" class="slide-number" id="slideNumber">1</span>
                            <div aria-label="Feature slide progress" aria-valuemax="4" aria-valuemin="1" aria-valuenow="1" class="slide-line" id="slideProgressTrack" role="progressbar">
                                <span class="slide-progress" id="slideProgress"></span>
                            </div>
                            <div class="slide-arrows">
                                <button aria-label="Previous feature" class="arrow-btn" id="prevSlide">
                                    <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 625 1000" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M67 408C49 390 49 360 67 342L447 -38C465 -56 495 -56 513 -38L558 7C576 25 576 55 558 73L257 375L558 677C576 695 576 725 558 743L513 788C495 806 465 806 447 788Z" transform="translate(0 875) scale(1 -1)"></path>
                                        </svg></i>
                                </button>
                                <button aria-label="Next feature" class="arrow-btn" id="nextSlide">
                                    <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 625 1000" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M558 342C576 360 576 390 558 408L178 788C160 806 130 806 112 788L67 743C49 725 49 695 67 677L368 375L67 73C49 55 49 25 67 7L112 -38C130 -56 160 -56 178 -38Z" transform="translate(0 875) scale(1 -1)"></path>
                                        </svg></i>
                                </button>
                            </div>
                        </div>
                        <div aria-live="polite" class="unique-text">
                            <h3 id="uniqueTitle">Our <span class="text-red">Services</span></h3>
                            <p id="uniqueDesc">
                                From vehicle tracking and fleet management to connected IoT solutions, ECW Track
                                helps customers stay informed and in control. Our nationwide service network
                                supports customers across Pakistan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Numbers That Speak Volumes -->
        <section class="stats-section">
            <div class="stats-overlay"></div>
            <div class="container stats-inner">
                <h2 class="stats-heading">Numbers that Speak Volumes</h2>
                <p class="stats-subtext">
                    Over two decades of ground-breaking excellence, ECW Track has transformed tracking and IoT
                    solutions, consistently delivering operational efficiency, fleet security, and peace of
                    mind.
                </p>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-icon"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1250 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M280 444C297 509 349 559 413 576L434 604L496 688C501 694 507 700 512 706L534 816C537 832 518 844 505 833L388 736C380 729 368 731 362 740L277 867C268 881 247 876 245 859L230 707C229 697 219 689 209 691L59 721C43 724 31 706 42 693L139 575C146 567 144 555 135 549L8 464C-6 455 -1 434 16 432L168 417C178 416 186 406 184 396L154 247C151 231 169 218 182 229L251 286C249 308 250 331 256 353ZM1246 185C1253 211 1251 237 1242 260C1233 284 1218 303 1198 318L1191 377L1178 481C1174 514 1163 546 1146 573C1129 600 1105 623 1078 640C1060 652 1040 661 1018 667L778 731C756 737 735 739 713 738C691 737 670 733 650 726C640 723 630 719 621 714C602 704 584 691 568 676C560 668 554 659 547 650L484 567L448 519C435 518 423 515 412 510C378 496 350 467 340 428L316 337C310 314 311 291 317 270C319 263 322 256 325 250L298 148C296 140 295 131 296 123C299 99 317 78 342 71L402 55C435 46 470 66 479 99L495 160L978 30L962 -30C953 -63 973 -98 1006 -107L1066 -123C1091 -130 1117 -120 1132 -101C1137 -95 1141 -87 1143 -79L1170 23C1176 27 1182 32 1187 37C1203 52 1215 71 1221 94ZM499 417C535 407 576 339 566 303C556 267 503 287 467 297C431 307 413 337 423 373C433 409 463 427 499 417ZM1067 362 920 402 584 492 647 576C664 599 691 613 722 613C730 613 738 612 746 610L986 546C1014 539 1036 518 1047 493C1051 485 1053 476 1054 466ZM1103 256C1139 246 1157 215 1147 179C1137 143 1107 125 1071 135C1035 145 978 154 988 190C998 226 1067 266 1103 256Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i></div>
                        <div class="stat-value" data-suffix="+" data-target="188">0+</div>
                        <div class="stat-label">Vehicles Recovered<br />in the Last Year</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1125 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1112 16 644 828C608 890 517 891 481 828L13 16C-23 -46 22 -125 94 -125H1031C1103 -125 1148 -46 1112 16ZM562 184C612 184 652 144 652 94C652 44 612 4 562 4C512 4 473 44 473 94C473 144 512 184 562 184ZM477 507C476 520 488 531 501 531H624C637 531 649 520 648 507L633 241C632 229 622 219 610 219H515C503 219 493 229 492 241Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i></div>
                        <div class="stat-value" data-decimals="1" data-suffix=" Million+" data-target="4.5">0 Million+</div>
                        <div class="stat-label">Alarms Monitored<br />Every Year</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 750 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M190 167C173 184 182 179 141 190C122 195 106 205 91 216L2 -1C-7 -22 9 -45 32 -44L135 -40L206 -115C222 -131 249 -127 258 -106L359 144C338 132 314 125 290 125C252 125 217 140 190 167ZM748 -1 659 216C644 205 628 195 609 190C568 179 577 184 560 167C533 140 497 125 459 125C435 125 412 132 391 144L492 -106C501 -127 528 -131 544 -115L615 -40L718 -44C741 -45 757 -22 748 -1ZM514 211C544 241 547 238 589 250C616 257 638 279 645 307C660 362 656 355 696 396C716 416 723 446 716 474C701 529 701 522 716 577C723 605 716 634 696 654C656 695 660 688 645 743C638 771 616 793 589 800C535 815 542 811 502 852C482 872 453 879 426 872C372 857 379 857 324 872C297 879 268 872 248 852C208 811 215 815 161 800C134 793 112 771 105 743C90 688 94 695 54 654C34 634 27 605 34 577C49 522 49 530 34 474C27 446 34 416 54 396C94 355 90 362 105 307C112 279 134 257 161 250C205 238 207 240 236 211C262 185 302 180 333 200C345 208 360 212 375 212C390 212 405 208 417 200C448 180 488 185 514 211ZM191 531C191 635 273 719 375 719C477 719 559 635 559 531C559 427 477 344 375 344C273 344 191 427 191 531Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i></div>
                        <div class="stat-value" data-suffix=" Years" data-target="9">0 Years</div>
                        <div class="stat-label">of Expertise in Connected<br />Fleet</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M597 -28 369 199 422 253C427 252 433 250 438 250C472 250 500 278 500 312C500 346 472 375 438 375C404 375 375 346 375 312C375 307 377 302 378 297L325 243L97 472C83 486 58 484 48 466C-34 314 -11 120 117 -8C245 -136 439 -159 591 -77C609 -67 611 -42 597 -28ZM1000 283C983 602 727 858 408 875H406C389 875 375 861 375 844V782C375 765 388 752 404 751C657 737 860 532 875 279C876 263 889 250 906 250H969C986 250 1000 264 1000 281ZM812 284C796 499 624 670 409 687C408 687 408 688 407 688C390 688 375 673 375 656V593C375 577 388 563 404 562C554 550 674 429 687 279C688 263 702 250 718 250H781C798 250 813 264 813 281C813 282 812 283 812 284Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i></div>
                        <div class="stat-value" data-suffix="+" data-target="13000">0+</div>
                        <div class="stat-label">Units<br />Tracked</div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Our Customers -->
        <section class="customers-section">
            <div class="container">
                <h2 class="section-heading text-center">
                    Our B to B <span class="text-red">Customers</span>
                </h2>
                <div class="customers-marquee">
                    <div class="customers-row">
                        <div class="customer-card"><img alt="ProBuilt Construction" loading="lazy" src="{{ asset('assets/images/customers/probuilt-construction.png') }}" /></div>
                        <div class="customer-card"><img alt="Aqua Green" loading="lazy" src="{{ asset('assets/images/customers/aqua-green.png') }}" />
                        </div>
                        <div class="customer-card"><img alt="Aqua Pura Smart" loading="lazy" src="{{ asset('assets/images/customers/aqua-pura-smart.png') }}" /></div>
                        <div class="customer-card"><img alt="Bacha Khan University" loading="lazy" src="{{ asset('assets/images/customers/bacha-khan-university.png') }}" /></div>
                        <div class="customer-card"><img alt="BM Steel" loading="lazy" src="{{ asset('assets/images/customers/bm-steel.png') }}" /></div>
                        <div class="customer-card"><img alt="Galiyat Development Authority" loading="lazy" src="{{ asset('assets/images/customers/galiyat-development-authority.png') }}" /></div>
                        <div class="customer-card"><img alt="Mardan Youth Academy" loading="lazy" src="{{ asset('assets/images/customers/mardan-youth-academy.png') }}" /></div>
                        <div class="customer-card"><img alt="Peshawar Development Authority" loading="lazy" src="{{ asset('assets/images/customers/peshawar-development-authority.png') }}" /></div>
                        <div class="customer-card"><img alt="University of Swabi" loading="lazy" src="{{ asset('assets/images/customers/university-of-swabi.png') }}" /></div>
                        <div class="customer-card"><img alt="WSSC Kohat" loading="lazy" src="{{ asset('assets/images/customers/wssc-kohat.png') }}" />
                        </div>
                        <div class="customer-card"><img alt="WSSC Mardan" loading="lazy" src="{{ asset('assets/images/customers/wssc-mardan.png') }}" />
                        </div>
                        <div class="customer-card"><img alt="Youth Affairs Mardan" loading="lazy" src="{{ asset('assets/images/customers/youth-affairs-mardan.png') }}" /></div>
                        <div class="customer-card"><img alt="YTC" loading="lazy" src="{{ asset('assets/images/customers/ytc-monogram.png') }}" /></div>
                        <div class="customer-card"><img alt="Bank of Punjab" loading="lazy" src="{{ asset('assets/images/customers/bank-of-punjab.png') }}" /></div>
                        <div class="customer-card"><img alt="Security General Insurance" loading="lazy" src="{{ asset('assets/images/customers/sgi.png') }}" /></div>
                        <div class="customer-card"><img alt="Yousafzai Agri Foods" loading="lazy" src="{{ asset('assets/images/customers/yousafzai.png') }}" /></div>
                        <div class="customer-card"><img alt="Burq Transport" loading="lazy" src="{{ asset('assets/images/customers/burq-transport.png') }}" /></div>
                        <div class="customer-card"><img alt="Faisal Movers" loading="lazy" src="{{ asset('assets/images/customers/fasal-mover.png') }}" /></div>
                        <div class="customer-card"><img alt="Chakor Ventures" loading="lazy" src="{{ asset('assets/images/customers/chakor.png') }}" /></div>
                        <div class="customer-card"><img alt="United Insurance Company" loading="lazy" src="{{ asset('assets/images/customers/uic.png') }}" /></div>
                        <div class="customer-card"><img alt="Zarai Taraqiati Bank Limited" loading="lazy" src="{{ asset('assets/images/customers/ztbl.png') }}" /></div>
                        <div class="customer-card"><img alt="Military Lands and Cantonments Department" loading="lazy" src="{{ asset('assets/images/customers/mlc.jpeg') }}" /></div>
                        <div class="customer-card"><img alt="Water and Sanitation Services Company Haripur" loading="lazy" src="{{ asset('assets/images/customers/wssch.jpg') }}" /></div>
                        <div class="customer-card"><img alt="Local Government Khyber Pakhtunkhwa" loading="lazy" src="{{ asset('assets/images/customers/local-govt-kp.jpg') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/probuilt-construction.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/aqua-green.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/aqua-pura-smart.png') }}" />
                        </div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/bacha-khan-university.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/bm-steel.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/galiyat-development-authority.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/mardan-youth-academy.png') }}" />
                        </div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/peshawar-development-authority.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/university-of-swabi.png') }}" />
                        </div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/wssc-kohat.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/wssc-mardan.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/youth-affairs-mardan.png') }}" />
                        </div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/ytc-monogram.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/bank-of-punjab.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/sgi.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/yousafzai.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/burq-transport.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/fasal-mover.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/chakor.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/uic.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/ztbl.png') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/mlc.jpeg') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/wssch.jpg') }}" /></div>
                        <div aria-hidden="true" class="customer-card"><img alt="" src="{{ asset('assets/images/customers/local-govt-kp.jpg') }}" /></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Mobile App Section -->
        <section class="app-section" id="app">
            <div class="container app-inner">
                <div class="app-left">
                    <h2 class="app-heading">Track Smarter, Manage Better</h2>
                    <p class="app-subtext">
                        Stay plugged in to your vehicle anytime, anywhere with our all-in-one mobile app.
                        Track live routes, pay bills, and get instant alerts 24/7.
                    </p>
                    <div class="app-features-grid">
                        <div class="app-feature-card">
                            <div class="app-feature-badge"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1125 1000" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M562 875C426 875 316 765 316 629C316 519 477 319 539 246C551 231 574 231 586 246C648 319 809 519 809 629C809 765 698 875 562 875ZM562 547C517 547 480 584 480 629C480 674 517 711 562 711C607 711 645 674 645 629C645 584 607 547 562 547ZM39 453C16 444 0 421 0 395V-94C0 -116 22 -131 43 -123L312 0V455C295 486 281 517 271 546ZM562 173C535 173 509 185 491 206C453 251 412 302 375 355V0L750 -125V355C713 302 672 251 634 206C616 185 589 173 562 173ZM1082 560 812 438V-125L1086 -16C1109 -7 1125 16 1125 42V531C1125 553 1103 568 1082 560Z" transform="translate(0 875) scale(1 -1)"></path>
                                    </svg></i></div>
                            <span>Live Vehicle<br />Location</span>
                        </div>
                        <div class="app-feature-card">
                            <div class="app-feature-badge"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1125 1000" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0 31C0 -21 42 -62 94 -62H1031C1083 -62 1125 -21 1125 31V375H0ZM375 164C375 177 385 188 398 188H664C677 188 688 177 688 164V86C688 73 677 62 664 62H398C385 62 375 73 375 86ZM125 164C125 177 135 188 148 188H289C302 188 312 177 312 164V86C312 73 302 62 289 62H148C135 62 125 73 125 86ZM1125 719C1125 771 1083 812 1031 812H94C42 812 0 771 0 719V625H1125Z" transform="translate(0 875) scale(1 -1)"></path>
                                    </svg></i></div>
                            <span>Convenient Online<br />Payment</span>
                        </div>
                        <div class="app-feature-card">
                            <div class="app-feature-badge"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M438 -125C507 -125 562 -69 562 0H313C313 -69 369 -125 438 -125ZM858 167C820 208 750 269 750 469C750 621 643 742 500 772V812C500 847 472 875 438 875C404 875 375 847 375 812V772C232 742 125 621 125 469C125 269 55 208 17 167C5 154 0 140 0 125C0 93 26 62 63 62H812C849 62 875 93 875 125C875 140 870 154 858 167Z" transform="translate(0 875) scale(1 -1)"></path>
                                    </svg></i></div>
                            <span>Instant Alerts about<br />your Vehicle's<br />Whereabouts</span>
                        </div>
                        <div class="app-feature-card">
                            <div class="app-feature-badge"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M375 469C375 504 347 531 312 531H281C212 531 156 475 156 406V312C156 243 212 188 281 188H312C347 188 375 215 375 250ZM719 188C788 188 844 243 844 312V406C844 475 788 531 719 531H688C653 531 625 504 625 469V250C625 215 653 188 688 188ZM500 875C221 875 9 643 0 375V344C0 327 14 312 31 312H62C79 312 94 327 94 344V375C94 599 276 781 500 781C724 781 906 599 906 375V51C906 5 870 -31 824 -31H625C625 21 583 62 531 62H469C417 62 375 21 375 -31C375 -83 417 -125 469 -125H824C921 -125 1000 -46 1000 51V375C991 643 779 875 500 875Z" transform="translate(0 875) scale(1 -1)"></path>
                                    </svg></i></div>
                            <span>24/7 Hassle-Free<br />Customer Support</span>
                        </div>
                    </div>
                    <div class="store-badges">
                        <a class="store-badge" href="https://play.google.com/store/apps/details?id=com.ww.iopgps" rel="noopener noreferrer" target="_blank">
                            <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M635 417 753 535 204 850ZM92 875C67 862 49 837 49 806V-56C49 -87 67 -112 92 -125L593 375ZM922 434 807 501 679 375 807 249 925 316C960 344 960 406 922 434ZM204 -100 753 215 635 333Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i>
                            <div>
                                <small>GET IT ON</small>
                                <strong>Google Play</strong>
                            </div>
                        </a>
                        <a class="store-badge" href="https://apps.apple.com/us/app/iopgps/id6446336643" rel="noopener noreferrer" target="_blank">
                            <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 750 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M622 350C622 422 654 476 720 516C683 569 628 597 555 603C486 608 410 562 382 562C353 562 286 601 233 601C124 599 8 514 8 341C8 290 17 237 36 182C61 110 151 -65 245 -62C294 -61 329 -27 393 -27C455 -27 488 -62 543 -62C638 -61 719 99 743 171C616 231 622 346 622 350ZM512 671C565 734 561 791 559 812C512 809 457 780 426 744C392 705 372 658 376 604C427 600 474 626 512 671Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i>
                            <div>
                                <small>Download on the</small>
                                <strong>App Store</strong>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="app-right">
                    <img alt="ECW Track app displayed on two phones, with vehicle tracking and live status" class="app-phones-image" src="{{ asset('assets/images/illustrations/app-tracking-phones.png') }}" />
                </div>
            </div>
        </section>
    </main>
    <!-- Footer -->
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
                        <li><a href="{{ url('/vehicle-video-surveillance') }}">Vehicle Video Surveillance</a></li>
                    </ul>
                    <div aria-label="Certifications and regulatory approvals" class="footer-certifications" role="group">
                        <img alt="International Organization for Standardization (ISO)" loading="lazy" src="{{ asset('assets/images/certifications/iso.png') }}" />
                        <img alt="Federal Board of Revenue (FBR)" class="footer-certificate-landscape" loading="lazy" src="{{ asset('assets/images/certifications/fbr.jpeg') }}" />
                        <img alt="Khyber Pakhtunkhwa Revenue Authority (KPRA)" class="footer-certificate-landscape" loading="lazy" src="{{ asset('assets/images/certifications/kpra.jpg') }}" />
                        <img alt="Pakistan Telecommunication Authority" loading="lazy" src="{{ asset('assets/images/certifications/pta.png') }}" />
                    </div>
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
    </footer>
    <!-- Floating WhatsApp Button -->
    <a aria-label="Chat on WhatsApp" class="whatsapp-float" href="https://wa.me/923193130323" rel="noopener noreferrer" target="_blank">
        <span class="wa-label">Need Help? Chat with us</span>
        <span class="wa-icon"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
                    <path d="M744 685C662 767 553 812 437 812C198 812 4 618 4 379C4 303 24 228 62 162L0 -62L230 -2C293 -37 364 -55 437 -55C676 -55 875 140 875 379C875 495 826 603 744 685ZM437 18C372 18 309 35 254 68L241 76L104 40L141 173L132 187C96 244 77 311 77 379C77 578 239 739 438 739C534 739 624 702 692 634C760 566 802 475 802 379C802 180 636 18 437 18ZM635 288C624 293 571 319 561 323C551 327 544 329 537 318C530 307 508 282 502 275C496 268 490 267 479 272C415 304 373 329 331 401C320 420 342 420 363 461C367 468 365 474 362 479C359 484 338 538 329 560C320 581 311 579 304 579H284C277 579 265 576 255 565C245 554 217 528 217 475C217 422 256 370 261 363C266 356 337 246 446 199C515 169 542 167 576 172C597 175 640 199 649 224C658 249 658 271 655 275C652 280 646 283 635 288Z" transform="translate(0 875) scale(1 -1)"></path>
                </svg></i></span>
    </a>
    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>

</html>