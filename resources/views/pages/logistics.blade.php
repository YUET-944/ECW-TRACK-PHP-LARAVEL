<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Logistics - ECW Track</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/images/brand/logo.png') }}" rel="icon" />
</head>

<body class="inner-site">
    <!-- Header / Navigation -->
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
                        <a class="nav-active" href="{{ url('/industry') }}">Industry </a><button aria-expanded="false" aria-label="Expand Industry menu" class="nav-expand" type="button"><i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 875 1000" xmlns="http://www.w3.org/2000/svg">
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
                            <li><a aria-current="page" class="nav-active" href="{{ url('/logistics') }}">Logistics</a></li>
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
        <!-- Hero Banner -->
        <section class="about-hero logistics-hero">
            <div class="about-hero-overlay"></div>
            <div class="about-hero-geo"></div>
            <div class="container about-hero-inner">
                <h1>Logistics</h1>
                <p>Keep delivery fleets visible with location tracking, route monitoring, and connected support for logistics operations.</p>
            </div>
        </section>
        <!-- Breadcrumb -->
        <div class="about-breadcrumb-bar">
            <div class="container">
                <nav aria-label="Breadcrumb" class="about-breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 625 1000" xmlns="http://www.w3.org/2000/svg">
                            <path d="M558 342C576 360 576 390 558 408L178 788C160 806 130 806 112 788L67 743C49 725 49 695 67 677L368 375L67 73C49 55 49 25 67 7L112 -38C130 -56 160 -56 178 -38Z" transform="translate(0 875) scale(1 -1)"></path>
                        </svg></i>
                    <a href="{{ url('/industry') }}">Industries</a>
                    <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 625 1000" xmlns="http://www.w3.org/2000/svg">
                            <path d="M558 342C576 360 576 390 558 408L178 788C160 806 130 806 112 788L67 743C49 725 49 695 67 677L368 375L67 73C49 55 49 25 67 7L112 -38C130 -56 160 -56 178 -38Z" transform="translate(0 875) scale(1 -1)"></path>
                        </svg></i>
                    <span>Logistics</span>
                </nav>
            </div>
        </div>
        <!-- Logistics Challenges -->
        <section class="core-values-section section-pad">
            <div class="container">
                <div class="values-header">
                    <h2 class="about-section-title">Logistics <span>Challenges</span></h2>
                    <p>
                        Modern logistics demands end-to-end cargo visibility, cold-chain
                        integrity, and driver accountability across long-haul and last-mile
                        routes.
                    </p>
                </div>
                <div class="challenges-grid">
                    <article class="challenge-card">
                        <div class="challenge-icon">
                            <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 750 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M190 167C173 184 182 179 141 190C122 195 106 205 91 216L2 -1C-7 -22 9 -45 32 -44L135 -40L206 -115C222 -131 249 -127 258 -106L359 144C338 132 314 125 290 125C252 125 217 140 190 167ZM748 -1 659 216C644 205 628 195 609 190C568 179 577 184 560 167C533 140 497 125 459 125C435 125 412 132 391 144L492 -106C501 -127 528 -131 544 -115L615 -40L718 -44C741 -45 757 -22 748 -1ZM514 211C544 241 547 238 589 250C616 257 638 279 645 307C660 362 656 355 696 396C716 416 723 446 716 474C701 529 701 522 716 577C723 605 716 634 696 654C656 695 660 688 645 743C638 771 616 793 589 800C535 815 542 811 502 852C482 872 453 879 426 872C372 857 379 857 324 872C297 879 268 872 248 852C208 811 215 815 161 800C134 793 112 771 105 743C90 688 94 695 54 654C34 634 27 605 34 577C49 522 49 530 34 474C27 446 34 416 54 396C94 355 90 362 105 307C112 279 134 257 161 250C205 238 207 240 236 211C262 185 302 180 333 200C345 208 360 212 375 212C390 212 405 208 417 200C448 180 488 185 514 211ZM191 531C191 635 273 719 375 719C477 719 559 635 559 531C559 427 477 344 375 344C273 344 191 427 191 531Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i>
                        </div>
                        <h3>Quality Control</h3>
                    </article>
                    <article class="challenge-card">
                        <div class="challenge-icon">
                            <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1125 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1112 16 644 828C608 890 517 891 481 828L13 16C-23 -46 22 -125 94 -125H1031C1103 -125 1148 -46 1112 16ZM562 184C612 184 652 144 652 94C652 44 612 4 562 4C512 4 473 44 473 94C473 144 512 184 562 184ZM477 507C476 520 488 531 501 531H624C637 531 649 520 648 507L633 241C632 229 622 219 610 219H515C503 219 493 229 492 241Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i>
                        </div>
                        <h3>Theft during Transit</h3>
                    </article>
                    <article class="challenge-card">
                        <div class="challenge-icon">
                            <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1250 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1215 346 990 433C982 436 966 440 947 433L722 346C701 338 688 318 688 297C688 79 822 -72 947 -121C966 -128 982 -124 990 -121C1090 -82 1250 54 1250 297C1250 318 1236 338 1215 346ZM969 -28V341L1155 268C1144 98 1037 4 969 -28ZM438 375C576 375 688 487 688 625C688 763 576 875 438 875C300 875 188 763 188 625C188 487 300 375 438 375ZM625 297C625 302 626 306 627 311C622 311 617 312 612 312H580C537 292 489 281 438 281C387 281 339 292 295 312H263C118 312 0 195 0 50V-31C0 -83 42 -125 94 -125H781C794 -125 807 -122 819 -117C714 -33 625 111 625 297Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i>
                        </div>
                        <h3>Driver Behavior</h3>
                    </article>
                    <article class="challenge-card">
                        <div class="challenge-icon">
                            <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 750 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M656 750H500C500 819 444 875 375 875C306 875 250 819 250 750H94C42 750 0 708 0 656V-31C0 -83 42 -125 94 -125H656C708 -125 750 -83 750 -31V656C750 708 708 750 656 750ZM375 797C401 797 422 776 422 750C422 724 401 703 375 703C349 703 328 724 328 750C328 776 349 797 375 797ZM612 344 332 67C323 58 308 58 299 67L138 230C129 239 129 254 138 263L194 318C203 327 218 327 227 318L317 228L524 433C533 442 548 442 557 433L612 377C621 368 621 353 612 344Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i>
                        </div>
                        <h3>Compliance Issues</h3>
                    </article>
                    <article class="challenge-card">
                        <div class="challenge-icon">
                            <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 1250 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1000 502C1021 498 1042 498 1062 502L1078 474C1084 464 1097 459 1108 463C1131 472 1151 485 1170 500C1179 507 1182 520 1176 530L1160 558C1173 574 1184 592 1191 612H1223C1235 612 1245 620 1247 632C1251 656 1251 682 1247 705C1245 717 1235 725 1223 725H1191C1184 745 1173 762 1160 778L1176 806C1182 816 1179 830 1170 837C1151 852 1131 864 1108 873C1097 877 1084 873 1078 863L1062 835C1041 839 1021 839 1000 835L984 863C978 873 966 877 955 873C932 864 911 852 892 837C883 830 881 816 887 806L903 778C890 762 878 745 871 725H839C827 725 817 716 815 704C811 680 811 655 815 632C817 620 827 612 839 612H871C878 592 890 574 903 558L887 530C881 520 883 507 892 500C911 485 932 472 955 463C966 459 978 464 984 474ZM980 617C922 692 1008 778 1083 720C1141 645 1055 559 980 617ZM754 316C762 357 762 399 754 440L820 473C840 485 848 509 840 530C823 577 790 620 758 658C744 675 718 680 698 669L642 636C611 663 574 684 534 698V763C534 786 517 806 495 810C445 818 395 817 347 809C325 805 309 785 309 763V698C269 684 232 663 201 636L145 669C125 680 99 675 85 658C53 620 20 577 3 530C-5 509 3 484 23 473L88 440C80 399 80 357 88 316L23 283C3 271 -5 248 3 227C20 180 53 136 85 98C99 81 125 77 145 88L201 121C232 94 269 73 309 59V-7C309 -30 326 -49 348 -53C398 -62 448 -61 496 -53C518 -49 534 -30 534 -7V59C574 73 611 94 642 121L698 88C718 77 744 81 758 98C790 136 824 180 841 227C849 248 840 272 820 283ZM525 275C375 159 202 331 318 481C468 597 641 425 525 275ZM1000 -82C1021 -86 1042 -86 1062 -82L1078 -110C1084 -120 1097 -124 1108 -120C1131 -111 1151 -99 1170 -84C1179 -77 1182 -63 1176 -53L1160 -25C1173 -9 1184 8 1191 28H1223C1235 28 1245 36 1247 48C1251 72 1251 98 1247 121C1245 133 1235 141 1223 141H1191C1184 161 1173 179 1160 195L1176 222C1182 232 1179 246 1170 253C1151 268 1131 280 1108 289C1097 293 1084 289 1078 279L1062 251C1041 255 1021 255 1000 251L984 279C978 289 966 293 955 289C932 280 911 268 892 253C883 246 881 232 887 222L903 195C890 179 878 161 871 141H839C827 141 817 133 815 121C811 97 811 71 815 48C817 36 827 28 839 28H871C878 8 890 -9 903 -25L887 -53C881 -63 883 -77 892 -84C911 -99 932 -111 955 -120C966 -124 978 -120 984 -110ZM980 33C922 108 1008 194 1083 136C1141 61 1055 -25 980 33Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i>
                        </div>
                        <h3>Operational Inefficiencies</h3>
                    </article>
                    <article class="challenge-card">
                        <div class="challenge-icon">
                            <i aria-hidden="true" class="ecw-icon"><svg fill="currentColor" focusable="false" viewbox="0 0 500 1000" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M375 125C375 171 349 211 312 233V438C312 473 285 500 250 500C215 500 188 473 188 438V233C151 211 125 171 125 125C125 56 181 0 250 0C319 0 375 56 375 125ZM438 290V688C438 792 354 875 250 875C146 875 62 792 62 688V290C23 246 0 189 0 126C-1 -11 111 -124 248 -125H250C388 -125 500 -13 500 125C500 188 477 246 438 290ZM406 125C406 39 336 -31 250 -31H249C163 -30 94 40 94 126C94 192 131 227 156 255V688C156 740 198 781 250 781C302 781 344 740 344 688V255C369 227 406 192 406 125Z" transform="translate(0 875) scale(1 -1)"></path>
                                </svg></i>
                        </div>
                        <h3>Temperature Control</h3>
                    </article>
                </div>
            </div>
        </section>
        <!-- Logistics Solutions -->
        <section class="industry-solutions section-pad">
            <div class="container">
                <div class="values-header">
                    <h2 class="about-section-title">Logistics <span>Solutions</span></h2>
                </div>
                <div class="industry-solution-box">
                    <div class="industry-solution-text">
                        <h3>Asset Tracking Management Solution</h3>
                        <p>
                            ECW Track's Moveable Asset Tracking System monitors the location,
                            movement, status, and condition of moveable assets across warehouses,
                            ports, and transit corridors.
                        </p>
                        <p>
                            Using advanced GPS technology and IoT sensors, it provides real-time
                            tracking, tamper detection, and security alerts to ensure efficiency,
                            accountability, and enhanced asset protection throughout the journey.
                        </p>
                    </div>
                    <div class="industry-solution-visual">
                        <img alt="Asset Tracking Management Solution" decoding="async" loading="lazy" src="{{ asset('assets/images/illustrations/vehicle-video-surveillance-quote.png') }}" />
                    </div>
                </div>

            </div>
        </section>
        <!-- Case Studies -->
        <section class="case-studies-section section-pad">
            <div class="container">
                <div class="values-header">
                    <h2 class="about-section-title">Case <span>Studies</span></h2>
                </div>
                <div class="case-study-row">
                    <div class="case-study-img">
                        <img alt="Asset Tracking Case Study" data-fallback="{{ asset('assets/images/solutions/Fleet-Management-Solution.png') }}" decoding="async" loading="lazy" src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&amp;fit=crop&amp;w=900&amp;q=80" />
                    </div>
                    <div class="case-study-content">
                        <h3>CASE 1 — ASSET TRACKING MANAGEMENT</h3>
                        <p>
                            <strong>CHALLENGE:</strong> A global brand seeking to enhance its supply
                            chain visibility partnered with a logistics provider to address cargo
                            theft and pilferage risks during long-haul transit.
                        </p>
                        <p>
                            <strong>SOLUTION:</strong> By deploying advanced GPS tracking and
                            container security locks, ECW Track provided real-time visibility,
                            tamper alerts, and automated route-deviation notifications.
                        </p>
                        <p>
                            <strong>RESULTS:</strong> With 24/7 command center oversight, the
                            logistics partner eliminated unauthorized stops, protected cargo
                            integrity, and improved on-time delivery performance.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Request a Quote Banner -->
        <section class="quote-cta-banner">
            <div class="mv-overlay"></div>
            <div class="container quote-cta-grid">
                <div class="quote-cta-visual">
                    <img alt="Vehicle Video Surveillance illustration" decoding="async" loading="lazy" src="{{ asset('assets/images/illustrations/vehicle-video-surveillance-quote.png') }}" />
                </div>
                <div class="quote-cta-text">
                    <h3>Request a Quote</h3>
                    <p>
                        Ready to find the perfect solution for your needs? Request a personalized
                        quote today and let our team of experts assist you with tailored solutions
                        and transparent pricing.
                    </p>
                    <a class="btn btn-outline-white" href="{{ url('/contact') }}#contact-form">Contact Us</a>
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