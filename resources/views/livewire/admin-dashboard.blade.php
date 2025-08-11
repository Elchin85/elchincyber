<div>

    <style>
        .card-accent {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background: rgba(20, 20, 20, 0.85);
            backdrop-filter: blur(6px);
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
            color: #fff;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.7);
        }

        .card-accent:hover {
            transform: translateY(-5px);
            background: rgba(10, 10, 10, 0.95);
            box-shadow: 0 0 20px rgba(216, 245, 153, 0.4),
                0 8px 25px rgba(216, 245, 153, 0.25);
        }

        .card-accent:hover .card-content {
            color: #fff;
        }

        .bg,
        .blob {
            opacity: 0.12;
            transition: opacity 0.3s ease;
        }

        .card-accent:hover .bg,
        .card-accent:hover .blob {
            opacity: 0.08;
        }
    </style>

    <div class="min-vh-100" style="background: linear-gradient(135deg, #040404 0%, #1a1a1a 50%, #040404 100%);">

        <!-- Admin Navbar -->
        <nav class="navbar navbar-expand-lg bg-accent-transparent glass-effect fixed-top" style="z-index: 9999;">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center">
                    <img style="width: 60px" src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/rmlogo (1).png"
                        alt="Logo" class="img-fluid me-3">
                    <div>
                        <h5 class="mb-0 text-accent">Admin Panel</h5>
                        <small class="">Kiber təhlükəsizlik idarəetməsi</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center gap-2"
                            type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ Auth::guard('admin')->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary">
                            <li><a class="dropdown-item text-light" href="#"><i
                                        class="fas fa-user me-2"></i>Profil</a></li>
                            <li><a class="dropdown-item text-light" href="#"><i
                                        class="fas fa-cog me-2"></i>Tənzimləmələr</a></li>
                            <li>
                                <hr class="dropdown-divider border-secondary">
                            </li>
                            <li>
                                <button wire:click="logout" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Çıxış
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main style="margin-top: 100px; padding: 2rem 0;">
            <div class="container-fluid px-4">

                <!-- Welcome Section -->
                <div class="row mb-5">
                    <div class="col-12">
                        <div class="card-accent">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h2 class="text-accent mb-2">
                                            <i class="fas fa-tachometer-alt me-2"></i>
                                            Xoş gəldiniz, {{ Auth::guard('admin')->user()->name }}!
                                        </h2>
                                        <p class="text-light mb-0">
                                            Bu admin panel red team təlimi üçün hazırlanmışdır.
                                            Sistem idarəetməsi və təhlükəsizlik testləri üçün lazım olan bütün alətlər
                                            burada toplanıb.
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="d-flex align-items-center justify-content-center"
                                            style="width: 120px; height: 120px; background: linear-gradient(135deg, #D8F599, #BDF6A8); 
                                                border-radius: 50%; margin: 0 auto;">
                                            <i class="fas fa-shield-alt" style="font-size: 3rem; color: #040404;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-4 mb-5">
                    <div class="col-xl-3 col-md-6">
                        <div class="card-accent h-100">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content text-center p-4">
                                <div class="d-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px; background: rgba(216, 245, 153, 0.2); 
                                        border-radius: 12px; margin: 0 auto;">
                                    <i class="fas fa-users" style="color: #D8F599; font-size: 1.5rem;"></i>
                                </div>
                                <h3 class="text-accent mb-1">1,247</h3>
                                <p class="text-light mb-0">İstifadəçilər</p>
                                <small class="">
                                    <i class=" fas fa-arrow-up text-success me-1"></i>12% artım
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card-accent h-100">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content text-center p-4">
                                <div class="d-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px; background: rgba(189, 246, 168, 0.2); 
                                        border-radius: 12px; margin: 0 auto;">
                                    <i class="fas fa-chart-line" style="color: #BDF6A8; font-size: 1.5rem;"></i>
                                </div>
                                <h3 class="text-accent mb-1">89.5%</h3>
                                <p class="text-light mb-0">Sistem Performansı</p>
                                <small class="">
                                    <i class="fas fa-arrow-up text-success me-1"></i>Yaxşı vəziyyət
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card-accent h-100">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content text-center p-4">
                                <div class="d-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px; background: rgba(216, 245, 153, 0.2); 
                                        border-radius: 12px; margin: 0 auto;">
                                    <i class="fas fa-bug" style="color: #D8F599; font-size: 1.5rem;"></i>
                                </div>
                                <h3 class="text-accent mb-1">47</h3>
                                <p class="text-light mb-0">Aşkar edilən zəifliklər</p>
                                <small class="">
                                    <i class="fas fa-exclamation-triangle text-warning me-1"></i>Yoxlanılmalı
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card-accent h-100">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content text-center p-4">
                                <div class="d-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px; background: rgba(189, 246, 168, 0.2); 
                                        border-radius: 12px; margin: 0 auto;">
                                    <i class="fas fa-shield-check" style="color: #BDF6A8; font-size: 1.5rem;"></i>
                                </div>
                                <h3 class="text-accent mb-1">98.2%</h3>
                                <p class="text-light mb-0">Təhlükəsizlik Səviyyəsi</p>
                                <small class="">
                                    <i class="fas fa-check text-success me-1"></i>Yüksək təhlükəsizlik
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Functions -->
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card-accent h-100">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content p-4">
                                <h4 class="text-accent mb-4">
                                    <i class="fas fa-tools me-2"></i>
                                    Admin Funksiyaları
                                </h4>
                                <div class="row g-3">
                                    <!-- Blog İdarəetməsi - YENİ -->
                                    <div class="col-md-6 col-lg-4">
                                        <a href="{{ route('admin.blogs') }}" class="text-decoration-none">
                                            <div class="p-3 rounded-3 text-center h-100 border border-secondary"
                                                style="background: rgba(255, 193, 7, 0.1); transition: all 0.3s;"
                                                onmouseover="this.style.background='rgba(255, 193, 7, 0.2)'"
                                                onmouseout="this.style.background='rgba(255, 193, 7, 0.1)'">
                                                <i class="fas fa-blog text-warning mb-2"
                                                    style="font-size: 2rem;"></i>
                                                <h6 class="text-light">Blog İdarəetməsi</h6>
                                                <small class="">Blogları yarat və idarə et</small>
                                            </div>
                                        </a>
                                    </div>

                                    {{-- <div class="col-md-6 col-lg-4">
                                        <a href="#" class="text-decoration-none">
                                            <div class="p-3 rounded-3 text-center h-100 border border-secondary"
                                                style="background: rgba(216, 245, 153, 0.1); transition: all 0.3s;"
                                                onmouseover="this.style.background='rgba(216, 245, 153, 0.2)'"
                                                onmouseout="this.style.background='rgba(216, 245, 153, 0.1)'">
                                                <i class="fas fa-users-cog text-accent mb-2"
                                                    style="font-size: 2rem;"></i>
                                                <h6 class="text-light">İstifadəçi İdarəetməsi</h6>
                                                <small class="">İstifadəçiləri idarə et</small>
                                            </div>
                                        </a>
                                    </div> --}}

                                    <div class="col-md-6 col-lg-4">
                                        <a href="{{ route('admin.logs') }}" class="text-decoration-none">
                                            <div class="p-3 rounded-3 text-center h-100 border border-secondary"
                                                style="background: rgba(189, 246, 168, 0.1); transition: all 0.3s;">
                                                <i class="fas fa-file-alt text-accent mb-2"
                                                    style="font-size: 2rem;"></i>
                                                <h6 class="text-light">Sistem Logları</h6>
                                                <small class="">Log fayllarını görüntülə</small>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <a href="#" class="text-decoration-none">
                                            <div class="p-3 rounded-3 text-center h-100 border border-secondary"
                                                style="background: rgba(216, 245, 153, 0.1); transition: all 0.3s;"
                                                onmouseover="this.style.background='rgba(216, 245, 153, 0.2)'"
                                                onmouseout="this.style.background='rgba(216, 245, 153, 0.1)'">
                                                <i class="fas fa-database text-accent mb-2"
                                                    style="font-size: 2rem;"></i>
                                                <h6 class="text-light">Database İdarəetməsi</h6>
                                                <small class="">DB sorğularını icra et</small>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <a href="#" class="text-decoration-none">
                                            <div class="p-3 rounded-3 text-center h-100 border border-secondary"
                                                style="background: rgba(189, 246, 168, 0.1); transition: all 0.3s;"
                                                onmouseover="this.style.background='rgba(189, 246, 168, 0.2)'"
                                                onmouseout="this.style.background='rgba(189, 246, 168, 0.1)'">
                                                <i class="fas fa-upload text-accent mb-2"
                                                    style="font-size: 2rem;"></i>
                                                <h6 class="text-light">Fayl Yükləmə</h6>
                                                <small class="">Faylları yüklə və idarə et</small>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <a href="#" class="text-decoration-none">
                                            <div class="p-3 rounded-3 text-center h-100 border border-secondary"
                                                style="background: rgba(216, 245, 153, 0.1); transition: all 0.3s;"
                                                onmouseover="this.style.background='rgba(216, 245, 153, 0.2)'"
                                                onmouseout="this.style.background='rgba(216, 245, 153, 0.1)'">
                                                <i class="fas fa-cog text-accent mb-2" style="font-size: 2rem;"></i>
                                                <h6 class="text-light">Sistem Tənzimləmələri</h6>
                                                <small class="">Sistem parametrləri</small>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <a href="#" class="text-decoration-none">
                                            <div class="p-3 rounded-3 text-center h-100 border border-secondary"
                                                style="background: rgba(189, 246, 168, 0.1); transition: all 0.3s;"
                                                onmouseover="this.style.background='rgba(189, 246, 168, 0.2)'"
                                                onmouseout="this.style.background='rgba(189, 246, 168, 0.1)'">
                                                <i class="fas fa-chart-pie text-accent mb-2"
                                                    style="font-size: 2rem;"></i>
                                                <h6 class="text-light">Analitika</h6>
                                                <small class="">Sistem statistikaları</small>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card-accent h-100">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content p-4">
                                <h5 class="text-accent mb-4">
                                    <i class="fas fa-bell me-2"></i>
                                    Son Fəaliyyətlər
                                </h5>
                                <div class="d-flex flex-column gap-3">
                                    <!-- Yeni blog fəaliyyəti əlavə edildi -->
                                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                                        style="background: rgba(255, 193, 7, 0.1);">
                                        <i class="fas fa-blog text-warning"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 text-light">Yeni blog yazısı paylaşıldı</h6>
                                            <small class="">3 dəqiqə əvvəl</small>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                                        style="background: rgba(216, 245, 153, 0.1);">
                                        <i class="fas fa-user-plus text-accent"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 text-light">Yeni istifadəçi qeydiyyatı</h6>
                                            <small class="">5 dəqiqə əvvəl</small>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                                        style="background: rgba(189, 246, 168, 0.1);">
                                        <i class="fas fa-shield-alt text-accent"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 text-light">Təhlükəsizlik yoxlanışı tamamlandı</h6>
                                            <small class="">15 dəqiqə əvvəl</small>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                                        style="background: rgba(216, 245, 153, 0.1);">
                                        <i class="fas fa-download text-accent"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 text-light">Backup yaradıldı</h6>
                                            <small class="">1 saat əvvəl</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <a href="#" class="btn btn-outline-light btn-sm">
                                        <i class="fas fa-list me-2"></i>Bütün fəaliyyətlər
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>
