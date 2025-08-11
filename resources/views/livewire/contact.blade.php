<div>

    <div id="header" class="fixed-top bg-accent-transparent glass-effect py-0 px-5" style="z-index: 9999;">
        <nav class="navbar navbar-expand-xl">
            <div class="container-fluid ps-3">
                <div class="logo-container">
                    <a class="navbar-brand" href="#"><img style="width: 105px"
                            src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/rmlogo.png" alt=""
                            class="img-fluid"></a>
                </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars-staggered accent-color-2"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-xl-4 ps-xl-5 me-auto mb-2 mb-xl-0 gap-1">
                        <li class="nav-item {{ Route::is('livewire.home') ? 'active' : '' }}">
                            <a class="nav-link {{ Route::is('livewire.home') ? 'active' : '' }}" aria-current="page"
                                href="{{ route('livewire.home') }}">Əsas səhifə</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#aboutModal">
                                Haqqımızda
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Blog
                            </a>
                        </li>
                        <li class="nav-item {{ Route::is('livewire.contact') ? 'active' : '' }}">
                            <a class="nav-link {{ Route::is('livewire.contact') ? 'active' : '' }}" aria-current="page"
                                href="{{ route('livewire.contact') }}">Əlaqə</a>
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


    <main>
        <!-- Banner -->
        <div class="section position-relative bg-attach-cover pb-0" style="margin-top: 6em; height: 45vh;">
            <div class="r-container">
                <div class="row row-cols-xl-2 row-cols-1">
                    <div class="col col-xl-4 mb-3">
                        <div class="d-flex flex-column gap-3 pt-xl-5">
                            <h2><span class="text-accent">Əlaqə </span></h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('livewire.home') }}">Əsas Səhifə</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Əlaqə</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    {{-- <div class="col col-xl-3 mb-3">
                        <img src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/rmlogo (1).png"
                            class="img-fluid" style=" margin-top: -5rem;" alt="">
                    </div> --}}
                </div>
            </div>
        </div>

        <!-- Section Contact -->
        <div class="section">
            <div class="r-container">
                <div class="row row-cols-xl-2 row-cols-1">
                    <div class="col col-xl-8 scrollanimation animated fadeInLeft">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex flex-column gap-3 w-100 h-100 p-5 bg-accent rounded-4">

                                <div class="d-flex flex-column gap-2">
                                    <h6 class="text-accent">Əlaqə</h6>
                                    <h3>Red Team Təlimi haqqında suallarınız var?</h3>
                                    <p>
                                        Təhlükəsizlik sahəsində karyeranızı irəli aparmaq istəyirsiniz? Komandamızla
                                        əlaqə saxlayın, sizə kömək etməkdən məmnun olarıq!
                                    </p>
                                </div>

                                <!-- Uğurlu mesaj -->
                                @if ($showSuccess)
                                    <div class="toast align-items-center w-100 shadow-none mb-3 border border-success rounded-pill my-4 show"
                                        role="alert" aria-live="assertive" aria-atomic="true">
                                        <div class="d-flex p-2">
                                            <div
                                                class="toast-body f-18 d-flex flex-row gap-3 align-items-center text-success">
                                                <i class="fa-solid fa-check f-36 text-success"></i>
                                                Mesajınız uğurla göndərildi.
                                            </div>
                                            <button type="button" wire:click="closeMessage"
                                                class="btn-close btn-close-white me-2 m-auto"
                                                aria-label="Bağla"></button>
                                        </div>
                                    </div>
                                @endif

                                <!-- Xəta mesajı -->
                                @if ($showError)
                                    <div class="toast align-items-center w-100 shadow-none border-danger mb-3 my-4 border rounded-pill show"
                                        role="alert" aria-live="assertive" aria-atomic="true">
                                        <div class="d-flex p-2">
                                            <div
                                                class="toast-body f-18 d-flex flex-row gap-3 align-items-center text-danger">
                                                <i class="fa-solid fa-triangle-exclamation f-36 text-danger"></i>
                                                Xəta baş verdi! Mesaj göndərilə bilmədi.
                                            </div>
                                            <button type="button" wire:click="closeMessage"
                                                class="btn-close btn-close-white me-2 m-auto"
                                                aria-label="Bağla"></button>
                                        </div>
                                    </div>
                                @endif

                                <form wire:submit.prevent="submitForm"
                                    class="d-flex flex-column gap-3 h-100 justify-content-center w-100 needs-validation form"
                                    novalidate>

                                    <div class="mb-3">
                                        <input type="text" wire:model="name"
                                            class="form-control py-3 px-4 @error('name') is-invalid @enderror"
                                            name="name" id="name" placeholder="Ad Soyad" required
                                            autocomplete="name" />
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Bu sahə mütləq doldurulmalıdır.</div>
                                        @enderror
                                    </div>

                                    <div class="row row-cols-xl-2 row-cols-1 g-3">
                                        <div class="col">
                                            <input type="email" wire:model="email"
                                                class="form-control py-3 px-4 @error('email') is-invalid @enderror"
                                                name="email" id="email" placeholder="E-poçt ünvanı" required
                                                autocomplete="email" />
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Zəhmət olmasa etibarlı e-poçt daxil edin.
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col">
                                            <input type="tel" wire:model="phone"
                                                class="form-control py-3 px-4 @error('phone') is-invalid @enderror"
                                                name="phone" id="phone" placeholder="Telefon nömrəsi"
                                                pattern="^\+?\d{6,15}$" required autocomplete="tel" />
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Zəhmət olmasa düzgün telefon nömrəsi daxil
                                                    edin.</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <select wire:model="subject" name="subject" id="subject"
                                        class="form-control form-select py-3 px-4 @error('subject') is-invalid @enderror"
                                        required>
                                        <option value="" disabled selected>Mövzu seçin</option>
                                        <option value="course_enrollment">Kursa yazılmaq</option>
                                        <option value="other">Digər</option>
                                    </select>
                                    @error('subject')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                    <div class="mb-3">
                                        <textarea wire:model="message" class="form-control py-3 px-4 @error('message') is-invalid @enderror" id="message"
                                            name="message" rows="4" placeholder="Mesajınız (istəyə bağlı)"></textarea>
                                        @error('message')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div>
                                        <button type="submit"
                                            class="btn btn-accent submit_form d-flex justify-content-center gap-2 rounded-4"
                                            @if ($isLoading) disabled @endif>
                                            <span>
                                                @if ($isLoading)
                                                    Göndərilir...
                                                @else
                                                    Mesaj Göndər
                                                @endif
                                            </span>
                                            @if ($isLoading)
                                                <span class="spinner-border spinner-border-sm" role="status"
                                                    aria-hidden="true"></span>
                                            @else
                                                <span class="spinner-border spinner-border-sm visually-hidden"
                                                    role="status" aria-hidden="true"></span>
                                            @endif
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>


                    <div class="col col-xl-4 scrollanimation animated fadeInRight">
                        <div class="d-flex flex-column gap-3 ps-xl-2">
                            <div class="position-relative h-100 overflow-hidden rounded-4">
                                <iframe loading="lazy" class="maps"
                                    src="https://www.openstreetmap.org/export/embed.html?bbox=45.389%2C39.207%2C45.426%2C39.227&amp;layer=mapnik&amp;marker=39.21744%2C45.40735"
                                    title="Naxçıvan şəhəri, Azərbaycan"
                                    aria-label="Naxçıvan şəhəri, Azərbaycan"></iframe>
                            </div>
                            <div
                                class="d-flex flex-column gap-3 p-5 rounded-4 bg-accent-color-primary border border-accent-5">
                                <div class="d-flex flex-row align-items-center font-2 gap-3">
                                    <i class="rtmicon rtmicon-location fs-3 accent-color"></i>
                                    <div class="d-flex flex-column">
                                        <h6>Ünvan</h6>
                                        <span class="text-color-2">Naxçıvan</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-row align-items-center font-2 gap-3">
                                    <i class="rtmicon rtmicon-classic-phone fs-3 accent-color"></i>
                                    <div class="d-flex flex-column">
                                        <h6>Telefon</h6>
                                        <span class="text-color-2">+994 60 556 66 00</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-row align-items-center font-2 gap-3">
                                    <i class="rtmicon rtmicon-envelope fs-3 accent-color"></i>
                                    <div class="d-flex flex-column">
                                        <h6>E-mail</h6>
                                        <span class="text-color-2">mmdvelchin0@gmail.com</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <footer>
        <div class="section py-5 bg-attach-cover"
            style="background-image: url(/cyber/html.rometheme.net/recode/image/bg_footer.png);">
            <div class="d-flex flex-column gap-4 bg-accent text-white p-5 rounded-5">

                <div class="row g-4 align-items-center">
                    <div class="col-lg-5">
                        <div class="d-flex flex-column gap-3 p-4 bg-dark.bg-gradient rounded-4">
                            <h4>Bizimlə Əlaqə Saxlayın</h4>
                            <p class="mb-1"><strong>Telefon:</strong> +994 60 556 66 00</p>
                            <p class="mb-1"><strong>Email:</strong> mmdvlechin0@gmail.com</p>
                            <p class="mb-1"><strong>Telegram:</strong> @elchincyber</p>
                        </div>
                    </div>

                    <div class="col-lg-7 d-flex align-items-center justify-content-lg-end justify-content-center">
                        <img style="width: 200px"
                            src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/rmlogo (1).png"
                            class="img-fluid" alt="ElchinCyber Logo">
                    </div>

                </div>

                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-center border-top border-light pt-3 mt-3">
                    <span class="small">© 2025 ElchinCyber | Powered by ElchinCyber.</span>
                    <div class="d-flex gap-3 mt-2 mt-md-0">
                        <a href="#" class="small text-white">İstifadə Şərtləri</a>
                        <a href="#" class="small text-white">Məxfilik Siyasəti</a>
                    </div>
                </div>

            </div>
        </div>
    </footer>

</div>
