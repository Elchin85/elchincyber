<div>

    <div class="min-vh-100 d-flex align-items-center justify-content-center position-relative"
        style="background: linear-gradient(135deg, #040404 0%, #1a1a1a 50%, #040404 100%);">

        <!-- Background effects -->
        <div class="position-absolute w-100 h-100"
            style="top: 0; left: 0; 
                background: radial-gradient(circle at 20% 50%, rgba(216, 245, 153, 0.1) 0%, transparent 50%),
                           radial-gradient(circle at 80% 20%, rgba(189, 246, 168, 0.1) 0%, transparent 50%);
                pointer-events: none;">
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card-accent p-0">
                        <div class="bg"></div>
                        <div class="blob"></div>
                        <div class="card-content p-5">
                            <!-- Logo -->
                            <div class="text-center mb-4">
                                <img style="width: 120px; filter: drop-shadow(0 0 20px rgba(216, 245, 153, 0.5));"
                                    src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/rmlogo (1).png"
                                    class="img-fluid mb-3" alt="ElchinCyber Logo">
                                <h3 class="text-accent mb-1">Admin Panel</h3>
                                <p class="small">Kiber təhlükəsizlik idarəetmə sistemi</p>
                            </div>

                            <!-- Login Form -->
                            <form wire:submit.prevent="login">
                                <div class="mb-4">
                                    <label for="email" class="form-label text-light">Email ünvanı</label>
                                    <div class="position-relative">
                                        <input wire:model="email" type="email" required
                                            class="form-control bg-dark text-light border-secondary ps-5"
                                            style="border-radius: 12px; height: 50px;" placeholder="admin@example.com">
                                        <i
                                            class="fas fa-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-accent opacity-75"></i>
                                    </div>
                                    @error('email')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label text-light">Şifrə</label>
                                    <div class="position-relative">
                                        <input wire:model="password" type="password" required
                                            class="form-control bg-dark text-light border-secondary ps-5"
                                            style="border-radius: 12px; height: 50px;" placeholder="••••••••">
                                        <i
                                            class="fas fa-lock position-absolute top-50 start-0 translate-middle-y ms-3 text-accent opacity-75"></i>
                                    </div>
                                    @error('password')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <div class="form-check">
                                        <input wire:model="remember" class="form-check-input" type="checkbox"
                                            id="remember" style="border-color: #6c757d;">
                                        <label class="form-check-label text-light small" for="remember">
                                            Məni xatırla
                                        </label>
                                    </div>
                                </div>

                                <button type="submit"
                                    class="btn btn-accent w-100 d-flex align-items-center justify-content-center gap-2"
                                    style="height: 50px; border-radius: 12px; font-weight: 500;">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <span>Admin Panelə Giriş</span>
                                </button>
                            </form>

                            <!-- Footer -->
                            <div class="text-center mt-4">
                                <div class="d-flex align-items-center gap-2 justify-content-center">
                                    <i class="fas fa-shield-alt text-accent"></i>
                                    <small style="color: #ffffff" class="">Təhlükəsiz giriş sistemi</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card-accent {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background: rgba(20, 20, 20, 0.85);
            backdrop-filter: blur(6px);
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        }

        .card-accent:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(216, 245, 153, 0.25);
            background: rgba(20, 20, 20, 0.92);
            /* Hover zamanı yazılar daha aydın */
        }

        .card-accent .card-content {
            color: #fff;
            position: relative;
            z-index: 2;
        }

        .bg,
        .blob {
            opacity: 0.12;
            transition: opacity 0.3s ease;
        }

        .card-accent:hover .bg,
        .card-accent:hover .blob {
            opacity: 0.18;
        }
    </style>


</div>
