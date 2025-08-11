<div>

    <div id="header" class="fixed-top bg-accent-transparent glass-effect py-0 px-5" style="z-index: 9999;">
        <nav class="navbar navbar-expand-xl">
            <div class="container-fluid ps-3">
                <div class="logo-container">
                    <a class="navbar-brand" href="#"><img style="width: 85px"
                            src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/rmlogo.png" alt=""
                            class="img-fluid"></a>
                </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars-staggered accent-color-2"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-xl-4 ps-xl-5 me-auto mb-2 mb-xl-0 gap-1">
                        <li class="nav-item {{ Route::is('livewire.home') ? 'active' : '' }} ">
                            <a class="nav-link active" aria-current="page" href="{{ route('livewire.home') }}">Əsas
                                səhifə</a>

                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#aboutModal">
                                Haqqımızda
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#blog" role="button" aria-expanded="false">
                                Blog
                            </a>
                        </li>
                        <li class="nav-item {{ Route::is('livewire.contact') ? 'active' : '' }} ">
                            <a class="nav-link" aria-current="page" href="{{ route('livewire.contact') }}">Əlaqə</a>
                        </li>
                    </ul>
                    {{-- <div class="mb-xl-0 mb-3 d-flex flex-xl-row flex-column gap-3 w-max-content ps-xl-3"
                        style="justify-self: center;">
                        <a href="#" class="btn btn-accent accent d-flex flex-row gap-2 justify-content-center">
                            <span>Sign Up</span>
                        </a>
                        <a href="#" class="btn btn-accent d-flex flex-row gap-2 justify-content-center">
                            <span>Login</span>
                        </a>
                    </div> --}}
                </div>
            </div>
        </nav>
    </div>

    <!-- Haqqımızda Modal -->
    <div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="aboutModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content bg-accent text-white">
                <div class="modal-header">
                    <h5 class="modal-title" id="aboutModalLabel">Haqqımızda</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        ElchinCyber kiber təhlükəsizlik sahəsində təcrübə və bilikləri artırmaq üçün yaradılmış müasir
                        təlim platformasıdır.
                        Bizim məqsədimiz tələbələrə və peşəkarlarə praktik, aktuallığı yüksək olan Red Team və digər
                        sahələrdə dərin biliklər verməkdir.
                    </p>
                    <p>
                        Kurslarımız praktik yönümlüdür və ən son texnologiyalar əsasında hazırlanır. Təlimlərimizdə həm
                        yeni başlayanlar, həm də təcrübəli mütəxəssislər üçün fərqli səviyyələr mövcuddur.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Bağla</button>
                </div>
            </div>
        </div>
    </div>


    <main>
        <div class="section position-relative bg-attach-cover"
            style="background-image: url(/cyber/html.rometheme.net/recode/image/bg_hero.png); height: 100vh; margin-top: 2em;">
            <div class="position-absolute top-0 start-0 end-0 bottom-0">
                <div class="row row-cols-xl-2 row-cols-1">
                    <div class="col"></div>
                    <div class="col">
                        <img src="" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
            <div class="r-container position-relative h-100">
                <div class="d-flex flex-column gap-5 justify-content-between scrollanimation animated fadeInLeft adr-7 h-100"
                    style="max-width: 900px;">
                    <div class="d-flex flex-column gap-2 justify-content-center h-100">
                        <h1>6 Aya <span class="text-accent">Peşəkar Red Team Mütəxəssisi</span> Ol!</h1>
                        <p>
                            Təhlükəsizlik zəifliklərini aşkar etməyi, real hücum ssenarilərini və müdaxilə üsullarını
                            bizim
                            təcrübəli təlimçilərlə öyrən.
                        </p>
                        <div class="w-max-content">
                            <a href="{{ route('livewire.contact') }}" class="btn btn-accent-icon">
                                <span>Kurs ilə Tanış Ol</span>
                                <div class="icon-box">
                                    <i class="rtmicon rtmicon-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row row-cols-xl-3 row-cols-1 w-100 align-items-center" style="max-width: 800px;">
                        <div class="col d-flex flex-column align-items-center gap-2 mb-3 accent-color">
                            <div class="d-flex justify-content-center">
                                <h3 class="number" data-target="50" data-duration="1000">0</h3>
                                <h5>+</h5>
                            </div>
                            <h5 class="text-color-2">Məzun olan tələbələr</h5>
                        </div>
                        <div class="col d-flex flex-column align-items-center gap-2 mb-3 accent-color">
                            <div class="d-flex justify-content-center">
                                <h3 class="number" data-target="97" data-duration="1000">0</h3>
                                <h5>%</h5>
                            </div>
                            <h5 class="text-color-2">Məmnunluq göstəricisi</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="section bg-attach-cover"
            style="background-image: url(/cyber/html.rometheme.net/recode/image/bg_wcu.png);">
            <div class="r-container" style="padding-bottom: 6em;">
                <div class="d-flex flex-column gap-5">
                    <div
                        class="d-flex flex-column gap-2 align-items-center justify-content-center mx-auto text-center scrollanimation animated fadeInDown adr-7">
                        <h6 class="text-accent">Niyə Red Team Kursumuzu Seçməlisən?</h6>
                        <h3>Bu təlim proqramından əldə edəcəyin üstünlüklər</h3>
                    </div>
                    <div class="row row-cols-xl-4 row-cols-1">
                        <div class="col mb-3">
                            <div class="card-accent">
                                <div class="bg"></div>
                                <div class="blob"></div>
                                <div class="card-content">
                                    <h4>Red Team üzrə real dünya bacarıqları</h4>
                                    <p>Kursu bitirdikdən sonra ofensiv təhlükəsizlik üzrə praktiki biliklərə sahib
                                        olacaqsan – etik hücum simulyasiyaları, post-exploitation, pivoting və daha çox.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col mb-3">
                            <div class="card-accent">
                                <div class="bg"></div>
                                <div class="blob"></div>
                                <div class="card-content">
                                    <h4>Peşəkar sertifikat imkanı</h4>
                                    <p>Təlimi uğurla bitir və Red Team sahəsində tanınmış sertifikatlar əldə etmək üçün
                                        hazır ol – eJPT, CEH və s. üçün baza yaradılır.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col mb-3">
                            <div class="card-accent">
                                <div class="bg"></div>
                                <div class="blob"></div>
                                <div class="card-content">
                                    <h4>Peşəkar Red Team Təlimi</h4>
                                    <p>Metasploit, Nmap, Burp Suite kimi real Red Team alətləri ilə praktiki məşğələlər
                                        keç.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col mb-3">
                            <div class="card-accent">
                                <div class="bg"></div>
                                <div class="blob"></div>
                                <div class="card-content">
                                    <h4>Penetration Testing və CTF Təcrübəsi</h4>
                                    <p>Hack The Box və TryHackMe kimi platformalarda zəiflik tapma və hücum ssenariləri
                                        üzərində real praktika et.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="r-container" style="padding-top: 6em;">
                <div class="row row-cols-xl-2 row-cols-1">
                    <div class="col mb-3 scrollanimation animated fadeInLeft adr-7">
                        <div class="pe-5">
                            <img src="{{ asset('/cyber/html.rometheme.net/recode/image/example.png') }}"
                                class="img-fluid rounded-4 w-100" style="aspect-ratio: 6/7;"
                                alt="Red Team Təlimləri">
                        </div>

                    </div>
                    <div class="col mb-3 scrollanimation animated fadeInRight adr-7">
                        <div class="d-flex flex-column gap-5">
                            <div class="d-flex flex-column gap-2">
                                <h6 class="text-accent">Təlim necə işləyir?</h6>
                                <h3>Kibertəhlükəsizlikdə karyeranı bizimlə qur</h3>
                                <p>
                                    Sistemli və praktiki yanaşma ilə təlimə başlayırsan, real hücum ssenarilərini
                                    öyrənir və Red Team mütəxəssisi kimi yetişirsən.
                                </p>
                            </div>
                            <div class="d-flex flex-column gap-5 position-relative">
                                <div class="devider-progress"></div>
                                <div class="d-flex flex-xl-row flex-column gap-5 align-items-center">
                                    <div class="icon-box-2 position-relative">
                                        <i class="rtmicon rtmicon-search"></i>
                                        <div class="position-absolute top-0 end-0 p-1 align-items-center text-center justify-content-center rounded-pill bg-text-color"
                                            style="width: 36px; height: 36px; margin-top: -15px; margin-right: -15px;">
                                            <h6 class="accent-color-primary m-0">01</h6>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column text-xl-start text-center">
                                        <h5>Kursunu seç</h5>
                                        <p class="accent-color-4">Red Team üzrə öz məqsədinə uyğun təlim proqramını
                                            seç.</p>
                                    </div>
                                </div>
                                <div class="d-flex flex-xl-row flex-column gap-5 align-items-center">
                                    <div class="icon-box-3 position-relative">
                                        <i class="rtmicon rtmicon-post-comment"></i>
                                        <div class="position-absolute top-0 end-0 p-1 align-items-center text-center justify-content-center rounded-pill bg-text-color"
                                            style="width: 36px; height: 36px; margin-top: -15px; margin-right: -15px;">
                                            <h6 class="accent-color-primary m-0">02</h6>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column text-xl-start text-center">
                                        <h5>Canlı və interaktiv dərslər</h5>
                                        <p class="accent-color-4">Real zəifliklər üzərində işləyərək əsl Red Team
                                            təcrübəsi qazan.</p>
                                    </div>
                                </div>
                                <div class="d-flex flex-xl-row flex-column gap-5 align-items-center">
                                    <div class="icon-box-3 position-relative">
                                        <i class="rtmicon rtmicon-folder-open"></i>
                                        <div class="position-absolute top-0 end-0 p-1 align-items-center text-center justify-content-center rounded-pill bg-text-color"
                                            style="width: 36px; height: 36px; margin-top: -15px; margin-right: -15px;">
                                            <h6 class="accent-color-primary m-0">03</h6>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column text-xl-start text-center">
                                        <h5>Real layihələr və hücum ssenariləri</h5>
                                        <p class="accent-color-4">Əldə etdiyin bilikləri CTF və real-life praktiki
                                            sınaqlarla möhkəmləndir.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="r-container d-flex flex-column gap-5 align-items-center">
                <div class="d-flex flex-column gap-2 align-items-center justify-content-center mx-auto text-center scrollanimation animated fadeInDown adr-7"
                    style="max-width: 700px;">
                    <h6 class="text-accent">Nə Öyrənəcəksən?</h6>
                    <h3>Red Team Təlimimiz</h3>
                    <p>
                        Hücum yönümlü təhlükəsizlik biliklərini sıfırdan öyrən. Real ssenarilər, laboratoriyalar və
                        praktiki təcrübə ilə Red Team bacarıqlarını inkişaf etdir.
                    </p>
                </div>
                <div class="d-flex flex-column gap-3">
                    <div class="row row-cols-xl-2 row-cols-1 scrollanimation animated fadeInLeft adr-7">
                        <div class="col col-xl-5 mb-3">
                            <img src="{{ asset('/cyber/html.rometheme.net/recode/image/hacker.png') }}"
                                class="img-fluid rounded-4 h-100 object-fit-cover" style="aspect-ratio: 5/3;"
                                alt="Red Team Training">
                        </div>
                        <div class="col col-xl-7 mb-3">
                            <div class="card-service">
                                <div class="d-flex flex-column gap-3">
                                    <div class="d-flex flex-xl-row flex-column gap-3">
                                        <div class="info">
                                            <span class="small-text">Praktiki Təlim</span>
                                        </div>
                                    </div>
                                    <h4>Red Team</h4>
                                    <p>
                                        Linux OS, Network, Web Vulnerability, Active Directory Pentesting və daha çox
                                        mövzunu öyrən. Real dünyaya uyğun laboratoriyalar və praktiki senarilər
                                        vasitəsilə Red Team metodologiyasını tam şəkildə mənimsə.
                                    </p>
                                </div>
                                <div class="w-max-content">
                                    <a href="{{ route('livewire.contact') }}"
                                        class="btn btn-accent-underline d-flex flex-row rounded-0 gap-2 px-0 py-2">
                                        <span>Daha Ətraflı</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="w-max-content">
                    <a href="bootcamp.html" class="btn btn-accent d-flex flex-row gap-2 justify-content-center">
                        <span>Bütün Təlimlərə Bax</span>
                    </a>
                </div> --}}
            </div>
        </div>


        <div class="section bg-attach-cover"
            style="background-image: url(/cyber/html.rometheme.net/recode/image/bg_support.png);">

            <div class="r-container d-flex flex-column gap-5 align-items-center" style="padding-block: 6em;">
                <div class="d-flex flex-column gap-2 align-items-center justify-content-center mx-auto text-center scrollanimation animated fadeInDown adr-7"
                    style="max-width: 700px;">
                    <h3 class="text-accent">Tələbə Rəyləri</h3>
                    <p>
                        Təlimdə iştirak edən və artıq uğurla məzun olan tələbələrimizin təcrübələri, təlim prosesində
                        qazandıqları biliklər və praktiki bacarıqlar haqqında səmimi fikirləri ilə tanış olun.
                    </p>
                </div>

                <div class="row row-cols-xl-3 row-cols-1">
                    <div class="col mb-4 scrollanimation animated fadeInLeft adr-7">
                        <div class="position-relative h-100">
                            <div class="position-absolute start-0 top-0 overflow-visible"
                                style="z-index: 9999; margin-left: -1rem; margin-top: -1rem;">
                                <div class="icon-box">
                                    <i class="rtmicon rtmicon-blockquote fs-3"></i>
                                </div>
                            </div>
                            <div class="card-accent py-5">
                                <div class="bg"></div>
                                <div class="blob"></div>
                                <div class="card-content text-start">
                                    <p>Red Team təlimi sayəsində real hücum ssenarilərini tam praktiki şəkildə öyrəndim.
                                    </p>
                                    <div class="d-flex flex-xl-row flex-column gap-3 align-items-center">
                                        <div class="customer-item">
                                            <img src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/userlogo2.png"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="vr"></div>
                                        <div class="d-flex flex-column">
                                            <h5 class="m-0 team-name">Elnur Quliyev</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col mb-4 scrollanimation animated fadeIn adr-7">
                        <div class="position-relative h-100">
                            <div class="position-absolute start-0 top-0 overflow-visible"
                                style="z-index: 9999; margin-left: -1rem; margin-top: -1rem;">
                                <div class="icon-box">
                                    <i class="rtmicon rtmicon-blockquote fs-3"></i>
                                </div>
                            </div>
                            <div class="card-accent py-5">
                                <div class="bg"></div>
                                <div class="blob"></div>
                                <div class="card-content text-start">
                                    <p>İlk dəfə bu qədər dərin OSINT və digər texnikalarını burada öyrəndim. Təlim
                                        çox praktiki idi.</p>
                                    <div class="d-flex flex-xl-row flex-column gap-3 align-items-center">
                                        <div class="customer-item">
                                            <img src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/userlogo2.png"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="vr"></div>
                                        <div class="d-flex flex-column">
                                            <h5 class="m-0">Aytac Məmmədova</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col mb-4 scrollanimation animated fadeInRight adr-7">
                        <div class="position-relative h-100">
                            <div class="position-absolute start-0 top-0 overflow-visible"
                                style="z-index: 9999; margin-left: -1rem; margin-top: -1rem;">
                                <div class="icon-box">
                                    <i class="rtmicon rtmicon-blockquote fs-3"></i>
                                </div>
                            </div>
                            <div class="card-accent py-5">
                                <div class="bg"></div>
                                <div class="blob"></div>
                                <div class="card-content text-start">
                                    <p>Təlimin sonunda real dünya senarilərini tam əhatə etdik. Red Team alətlərinə
                                        praktiki yanaşma və instructor-ların dəstəyi mükəmməl idi.</p>
                                    <div class="d-flex flex-xl-row flex-column gap-3 align-items-center">
                                        <div class="customer-item">
                                            <img src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/userlogo2.png"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="vr"></div>
                                        <div class="d-flex flex-column">
                                            <h5 class="m-0 team-name">Rəşad Əliyev</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Əlavə testimonial-lar -->
                </div>
            </div>
        </div>


        <!-- Section Meet the Mentors -->
        {{-- <div class="section">
            <div class="r-container d-flex flex-column gap-5">
                <div class="row row-cols-xl-2 row-cols-1 align-items-end">
                    <div class="col col-xl-5 mb-3 scrollanimation animated fadeInLeft adr-7">
                        <div class="d-flex flex-column gap-2">
                            <h6 class="text-accent">Meet Professional Mentors</h6>
                            <h3>Learn from the Experts Behind Your Success</h3>
                        </div>
                    </div>
                    <div class="col col-xl-7 mb-3 scrollanimation animated fadeInDown adr-7">
                        <div class="w-max-content" style="justify-self: end;">
                            <a href="team.html"
                                class="btn btn-white-outline d-flex flex-row gap-2 justify-content-center">
                                <span>View All Mentors</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row row-cols-xl-4 row-cols-1 scrollanimation animated fadeInRight">
                    <div class="col mb-3">
                        <div class="card card-overlay gap-3">
                            <div class="card-image overflow-hidden rounded-4 position-relative">
                                <img src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/img13.png"
                                    alt="" class="img-fluid w-100" style="aspect-ratio: 3/4;">
                                <div class="card-body">
                                    <div class="d-flex flex-column gap-2 h-100 w-100 text-white justify-content-end">
                                        <div class="social-container p-3 w-max-content column mb-xl-0 mb-3"
                                            style="border-top-right-radius: 20px;">
                                            <a href="https://www.facebook.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-facebook-f"></i>
                                            </a>
                                            <a href="https://www.twitter.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-twitter"></i>
                                            </a>
                                            <a href="https://www.instagram.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-instagram"></i>
                                            </a>
                                            <a href="https://www.youtube.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-youtube"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer border-0 bg-transparent">
                                <div class="d-flex flex-column">
                                    <h4>John Harden</h4>
                                    <span>Full-Stack Web Development</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-3">
                        <div class="card card-overlay gap-3">
                            <div class="card-image overflow-hidden rounded-4 position-relative">
                                <img src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/img14.png"
                                    alt="" class="img-fluid w-100" style="aspect-ratio: 3/4;">
                                <div class="card-body">
                                    <div class="d-flex flex-column gap-2 h-100 w-100 text-white justify-content-end">
                                        <div class="social-container bg-accent-color-2 p-3 w-max-content column mb-xl-0 mb-3"
                                            style="border-top-right-radius: 20px;">
                                            <a href="https://www.facebook.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-facebook-f"></i>
                                            </a>
                                            <a href="https://www.twitter.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-twitter"></i>
                                            </a>
                                            <a href="https://www.instagram.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-instagram"></i>
                                            </a>
                                            <a href="https://www.youtube.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-youtube"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer border-0 bg-transparent">
                                <div class="d-flex flex-column">
                                    <h4>Emily Johnson</h4>
                                    <span class="font-3 accent-color">Front-End Web Development</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-3">
                        <div class="card card-overlay gap-3">
                            <div class="card-image overflow-hidden rounded-4 position-relative">
                                <img src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/img16.png"
                                    alt="" class="img-fluid w-100" style="aspect-ratio: 3/4;">
                                <div class="card-body">
                                    <div class="d-flex flex-column gap-2 h-100 w-100 text-white justify-content-end">
                                        <div class="social-container bg-accent-color-2 p-3 w-max-content column mb-xl-0 mb-3"
                                            style="border-top-right-radius: 20px;">
                                            <a href="https://www.facebook.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-facebook-f"></i>
                                            </a>
                                            <a href="https://www.twitter.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-twitter"></i>
                                            </a>
                                            <a href="https://www.instagram.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-instagram"></i>
                                            </a>
                                            <a href="https://www.youtube.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-youtube"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer border-0 bg-transparent">
                                <div class="d-flex flex-column">
                                    <h4>Michael Davis</h4>
                                    <span class="font-3 accent-color">Mobile App Development</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-3">
                        <div class="card card-overlay gap-3">
                            <div class="card-image overflow-hidden rounded-4 position-relative">
                                <img src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/img15.png"
                                    alt="" class="img-fluid w-100" style="aspect-ratio: 3/4;">
                                <div class="card-body">
                                    <div class="d-flex flex-column gap-2 h-100 w-100 text-white justify-content-end">
                                        <div class="social-container bg-accent-color-2 p-3 w-max-content column mb-xl-0 mb-3"
                                            style="border-top-right-radius: 20px;">
                                            <a href="https://www.facebook.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-facebook-f"></i>
                                            </a>
                                            <a href="https://www.twitter.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-twitter"></i>
                                            </a>
                                            <a href="https://www.instagram.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-instagram"></i>
                                            </a>
                                            <a href="https://www.youtube.com/" class="social-item">
                                                <i class="fa-brands fa-xs fa-youtube"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer border-0 bg-transparent">
                                <div class="d-flex flex-column">
                                    <h4>Sarah Lee</h4>
                                    <span class="font-3 accent-color">Backend Development and Databases</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        {{-- <div class="section bg-attach-cover"
            style="background-image: url(/cyber/html.rometheme.net/recode/image/bg_price.png);">
            <!-- Section Pricing -->
            <div class="r-container d-flex flex-column gap-5" style="padding-bottom: 6em;">
                <div
                    class="d-flex flex-column gap-2 align-items-center justify-content-center mx-auto text-center scrollanimation animated fadeInDown adr-7">
                    <h6 class="text-accent">Pricing Plan</h6>
                    <h3>Flexible Pricing Plans for Every Learner</h3>
                    <p style="max-width: 800px;">
                        Choose a plan that fits your goals! Whether you're looking for a full-time immersive experience
                        or a self-paced option, we offer flexible pricing to help you invest in your tech career with
                        ease.
                    </p>
                </div>
                <div class="row row-cols-xl-3 row-cols-1">
                    <div class="col mb-3 scrollanimation animated fadeInLeft adr-7">
                        <div class="card card-accent">
                            <div class="bg"></div>
                            <div class="blob price"></div>
                            <div class="d-flex flex-column gap-5 position-relative" style="z-index: 3;">
                                <div class="d-flex flex-column gap-2">
                                    <h4>Beginner Plan</h4>
                                    <div class="d-flex flex-row heading mb-3 align-items-end">
                                        <h2 class="m-0 fw-semibold">$199</h2>
                                        <h4 class="grey-hover">/month</h4>
                                    </div>
                                    <p class="m-0">
                                        Perfect for beginners who want to learn the fundamentals of programming.
                                    </p>
                                </div>
                                <div class="w-max-content">
                                    <a href="#"
                                        class="btn btn-accent d-flex flex-row gap-2 justify-content-center">
                                        <span>Choose Plan</span>
                                    </a>
                                </div>
                                <hr class="m-0">
                                <div class="d-flex flex-column gap-4">
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Basic Web Development (HTML, CSS, JavaScript)</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Weekly Live Classes (2x per week)</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Recorded Lessons Access</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Small Project Assignments</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Community Support</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-times fw-bold"></i>
                                        </div>
                                        <h6 class="grey-hover m-0">Coding Challenges</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-times fw-bold"></i>
                                        </div>
                                        <h6 class="grey-hover m-0">Career Guidance Sessions</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-3 scrollanimation animated fadeIn adr-7">
                        <div class="card card-accent">
                            <div class="bg"></div>
                            <div class="blob price"></div>
                            <div class="d-flex flex-column gap-5 position-relative" style="z-index: 3;">
                                <div class="d-flex flex-column gap-2">
                                    <h4>Ultimate Plan</h4>
                                    <div class="d-flex flex-row heading mb-3 align-items-end">
                                        <h2 class="m-0 fw-semibold">$899</h2>
                                        <h4 class="grey-hover">/month</h4>
                                    </div>
                                    <p class="m-0">
                                        Best for those who want an immersive bootcamp experience with career support.
                                    </p>
                                </div>
                                <div class="w-max-content">
                                    <a href="#"
                                        class="btn btn-accent d-flex flex-row gap-2 justify-content-center">
                                        <span>Choose Plan</span>
                                    </a>
                                </div>
                                <hr class="m-0">
                                <div class="d-flex flex-column gap-4">
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Everything in Pro Plan +</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Personalized Career Coaching</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Exclusive Tech Industry Networking</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Certificate of Completion</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Priority Access to Workshops</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Professional Portfolio Review</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Job Referral Assistance</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-3 scrollanimation animated fadeInRight adr-7">
                        <div class="card card-accent">
                            <div class="bg"></div>
                            <div class="blob price"></div>
                            <div class="d-flex flex-column gap-5 position-relative" style="z-index: 3;">
                                <div class="d-flex flex-column gap-2">
                                    <h4>Pro Plan</h4>
                                    <div class="d-flex flex-row heading mb-3 align-items-end">
                                        <h2 class="m-0 fw-semibold">$499</h2>
                                        <h4 class="grey-hover">/month</h4>
                                    </div>
                                    <p class="m-0">
                                        Ideal for those who want a complete curriculum and an intensive learning
                                        experience.
                                    </p>
                                </div>
                                <div class="w-max-content">
                                    <a href="#"
                                        class="btn btn-accent d-flex flex-row gap-2 justify-content-center">
                                        <span>Choose Plan</span>
                                    </a>
                                </div>
                                <hr class="m-0">
                                <div class="d-flex flex-column gap-4">
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Everything in Beginner Plan +</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Full-Stack Development (React, Node.js, Database)</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Live Mentorship & 1-on-1 Code Review</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Real-World Projects & Portfolio Building</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-check fw-bold"></i>
                                        </div>
                                        <h6 class="m-0">Resume & Job Interview Training</h6>
                                    </div>
                                    <div class="d-flex flex-row gap-3 align-items-center text-color-2">
                                        <div class="social-item">
                                            <i class="rtmicon rtmicon-times fw-bold"></i>
                                        </div>
                                        <h6 class="grey-hover m-0">Job Placement Assistance</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}


        <div class="section">
            <div class="r-container d-flex flex-column gap-5">
                <div class="row row-cols-xl-2 row-cols-1 align-items-center">
                    <div class="col col-xl-5 mb-3 scrollanimation animated fadeInLeft adr-7">
                        <div class="d-flex flex-column gap-2">
                            <h6 id="blog" class="text-accent">Red Team Blog & News</h6>
                            <h3>Kiber Təhlükəsizlik və Red Team Aləminə Dair Yeniliklər</h3>
                        </div>
                    </div>
                    <div
                        class="col col-xl-7 mb-3 justify-content-xl-end d-flex scrollanimation animated fadeInRight adr-7">
                        <div class="d-flex flex-column gap-3" style="max-width: 450px;">
                            <p>
                                Red Team sahəsində son yeniliklər, pentest texnikaları, real hücum ssenariləri və təlim
                                iştirakçılarımızın təcrübələri ilə daim xəbərdar olun!
                            </p>
                            <div class="w-max-content" style="justify-self: end;">
                                <a href="#"
                                    class="btn btn-white-outline d-flex flex-row gap-2 justify-content-center">
                                    <span>Bütün Paylaşımlara Bax</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row row-cols-xl-3 row-cols-md-2 row-cols-1 g-4">
                    @foreach ($blogs as $blog)
                        <div class="col mb-3 scrollanimation animated fadeInLeft">
                            <div class="card d-flex flex-column gap-4 position-relative">
                                <div class="position-absolute top-0 start-0 px-3 py-1 bg-accent-color-3 rounded-pill"
                                    style="z-index: 2; margin-left: 2rem; margin-top: 2rem;">
                                    <span class="accent-color-primary">{{ ucfirst($blog->category ?? 'Blog') }}</span>
                                </div>
                                @if ($blog->image_path)
                                    <img src="{{ Storage::url($blog->image_path) }}" alt="{{ $blog->title }}"
                                        class="img-fluid rounded-4" style="aspect-ratio: 5/3;">
                                @else
                                    <img src="https://via.placeholder.com/640x384?text=No+Image"
                                        alt="{{ $blog->title }}" class="img-fluid rounded-4"
                                        style="aspect-ratio: 5/3;">
                                @endif
                                <a href="{{ route('blog.show', $blog->slug) }}">
                                    <div class="d-flex flex-column gap-2">
                                        <p>{{ $blog->published_at ? $blog->published_at->format('d M Y, H:i') : '' }}
                                        </p>
                                        <h4 class="text-color font-1">{{ $blog->title }}</h4>
                                        <p>{{ Str::limit($blog->excerpt ?: strip_tags($blog->content), 150) }}</p>
                                    </div>
                                </a>

                                {{-- @if (auth()->guard('admin')->check())
                                    <a href=""
                                        class="btn btn-sm btn-primary mt-2">
                                        Edit
                                    </a>
                                @endif --}}

                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>

    </main>

    <footer>
        <div class="section py-5 bg-attach-cover position-relative"
            style="background: linear-gradient(135deg, #040404 0%, #1a1a1a 50%, #040404 100%); overflow: hidden;">

            <!-- Green background effects -->
            <div class="position-absolute w-100 h-100"
                style="top: 0; left: 0; 
             background: radial-gradient(circle at 20% 50%, rgba(216, 245, 153, 0.1) 0%, transparent 50%),
                         radial-gradient(circle at 80% 20%, rgba(189, 246, 168, 0.1) 0%, transparent 50%);
             pointer-events: none;">
            </div>

            <div class="container position-relative" style="z-index: 2;">
                <div class="d-flex flex-column gap-4 text-white p-5 rounded-5"
                    style="background: rgba(4, 4, 4, 0.95); 
                        border: 1px solid rgba(216, 245, 153, 0.3);
                        backdrop-filter: blur(10px);
                        box-shadow: 0 0 30px rgba(216, 245, 153, 0.2);">

                    <!-- Main Content -->
                    <div class="row g-4 align-items-center">
                        <!-- Contact Info -->
                        <div class="col-lg-6">
                            <div class="d-flex flex-column gap-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div
                                        style="width: 50px; height: 50px; background: linear-gradient(135deg, #D8F599, #BDF6A8); 
                                           border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-shield-alt fs-4" style="color: #040404;"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-1" style="color: #D8F599;">
                                            ElchinCyber Red Team
                                        </h4>
                                        <p class="mb-0 text-light opacity-75">Kiberməkanda təhlükəsizliyiniz bizim
                                            prioritetimizdir</p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                                            style="background: rgba(216, 245, 153, 0.1); border-left: 3px solid #D8F599;">
                                            <i class="fas fa-phone" style="color: #D8F599;"></i>
                                            <div class="small">
                                                <div class="text-light opacity-75">Telefon</div>
                                                <strong>+994 60 556 66 00</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                                            style="background: rgba(189, 246, 168, 0.1); border-left: 3px solid #BDF6A8;">
                                            <i class="fas fa-envelope" style="color: #BDF6A8;"></i>
                                            <div class="small">
                                                <div class="text-light opacity-75">Email</div>
                                                <strong>mmdvlechin0@gmail.com</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                                            style="background: rgba(216, 245, 153, 0.1); border-left: 3px solid #D8F599;">
                                            <i class="fa-brands fa-instagram" style="color: #D8F599;"></i>
                                            <div class="small">
                                                <div class="text-light opacity-75">Instagram</div>
                                                <strong>@elchincyber</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                                            style="background: rgba(189, 246, 168, 0.1); border-left: 3px solid #BDF6A8;">
                                            <i class="fas fa-map-marker-alt" style="color: #BDF6A8;"></i>
                                            <div class="small">
                                                <div class="text-light opacity-75">Yer</div>
                                                <strong>Naxçıvan, Azərbaycan</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Logo & Social -->
                        <div class="col-lg-6 text-center">
                            <div class="d-flex flex-column align-items-center gap-4">
                                <div class="position-relative">
                                    <img style="width: 180px; filter: drop-shadow(0 0 20px rgba(216, 245, 153, 0.5));"
                                        src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/rmlogo (1).png"
                                        class="img-fluid" alt="ElchinCyber Logo">
                                </div>

                                <!-- Social Media -->
                                {{-- <div class="d-flex gap-3">
                                    <a href="#" class="d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px; background: linear-gradient(135deg, #D8F599, #BDF6A8); 
                                          border-radius: 12px; color: #040404; text-decoration: none;
                                          transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(216, 245, 153, 0.3);"
                                        onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(216, 245, 153, 0.4)'"
                                        onmouseout="this.style.transform='translateY(0px)'; this.style.boxShadow='0 4px 15px rgba(216, 245, 153, 0.3)'">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>

                                    <a href="#" class="d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px; background: linear-gradient(135deg, #BDF6A8, #D8F599); 
                                          border-radius: 12px; color: #040404; text-decoration: none;
                                          transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(189, 246, 168, 0.3);"
                                        onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(189, 246, 168, 0.4)'"
                                        onmouseout="this.style.transform='translateY(0px)'; this.style.boxShadow='0 4px 15px rgba(189, 246, 168, 0.3)'">
                                        <i class="fab fa-twitter"></i>
                                    </a>

                                    <a href="#" class="d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px; background: linear-gradient(135deg, #D8F599, #BDF6A8); 
                                          border-radius: 12px; color: #040404; text-decoration: none;
                                          transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(216, 245, 153, 0.3);"
                                        onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(216, 245, 153, 0.4)'"
                                        onmouseout="this.style.transform='translateY(0px)'; this.style.boxShadow='0 4px 15px rgba(216, 245, 153, 0.3)'">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>

                                    <a href="#" class="d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px; background: linear-gradient(135deg, #BDF6A8, #D8F599); 
                                          border-radius: 12px; color: #040404; text-decoration: none;
                                          transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(189, 246, 168, 0.3);"
                                        onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(189, 246, 168, 0.4)'"
                                        onmouseout="this.style.transform='translateY(0px)'; this.style.boxShadow='0 4px 15px rgba(189, 246, 168, 0.3)'">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </div> --}}

                                <!-- Quick Stats -->
                                <div class="row g-3 w-100 mt-2">
                                    <div class="col-4 text-center">
                                        <div class="d-flex flex-column gap-1 p-3 rounded-3"
                                            style="background: rgba(216, 245, 153, 0.1);">
                                            <div class="fs-4 fw-bold" style="color: #D8F599;">50+</div>
                                            <small class="text-light opacity-75">Məzun</small>
                                        </div>
                                    </div>
                                    <div class="col-4 text-center">
                                        <div class="d-flex flex-column gap-1 p-3 rounded-3"
                                            style="background: rgba(189, 246, 168, 0.1);">
                                            <div class="fs-4 fw-bold" style="color: #BDF6A8;">97%</div>
                                            <small class="text-light opacity-75">Məmnunluq</small>
                                        </div>
                                    </div>
                                    <div class="col-4 text-center">
                                        <div class="d-flex flex-column gap-1 p-3 rounded-3"
                                            style="background: rgba(216, 245, 153, 0.1);">
                                            <div class="fs-4 fw-bold" style="color: #D8F599;">24/7</div>
                                            <small class="text-light opacity-75">Dəstək</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Section -->
                    <div style="border-top: 1px solid rgba(216, 245, 153, 0.3); margin-top: 2rem; padding-top: 2rem;">
                        <div class="row align-items-center g-3">
                            <div class="col-md-6 text-center text-md-start">
                                <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                                    <span class="small opacity-75">
                                        © 2025 <strong style="color: #D8F599;">ElchinCyber</strong> |
                                        Powered by ElchinCyber
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6 text-center text-md-end">
                                <div
                                    class="d-flex flex-column flex-md-row justify-content-md-end align-items-center gap-3">
                                    <a href="#" class="small text-light opacity-75 text-decoration-none"
                                        style="transition: all 0.3s ease;"
                                        onmouseover="this.style.color='#D8F599'; this.style.opacity='1'"
                                        onmouseout="this.style.color=''; this.style.opacity='0.75'">
                                        <i class="fas fa-shield-alt me-1"></i>İstifadə Şərtləri
                                    </a>
                                    <span class="small opacity-50 d-none d-md-inline">•</span>
                                    <a href="#" class="small text-light opacity-75 text-decoration-none"
                                        style="transition: all 0.3s ease;"
                                        onmouseover="this.style.color='#D8F599'; this.style.opacity='1'"
                                        onmouseout="this.style.color=''; this.style.opacity='0.75'">
                                        <i class="fas fa-lock me-1"></i>Məxfilik Siyasəti
                                    </a>
                                    <span class="small opacity-50 d-none d-md-inline">•</span>
                                    <a href="{{ route('livewire.contact') }}"
                                        class="small text-light opacity-75 text-decoration-none"
                                        style="transition: all 0.3s ease;"
                                        onmouseover="this.style.color='#D8F599'; this.style.opacity='1'"
                                        onmouseout="this.style.color=''; this.style.opacity='0.75'">
                                        <i class="fas fa-headset me-1"></i>Dəstək
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </footer>

</div>
