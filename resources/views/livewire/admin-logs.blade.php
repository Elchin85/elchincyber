<div>

    <div class="min-vh-100" style="background: linear-gradient(135deg, #040404 0%, #1a1a1a 50%, #040404 100%);">

        <!-- Admin Navbar (Dashboard-dan kopyala) -->
        <nav class="navbar navbar-expand-lg bg-accent-transparent glass-effect fixed-top" style="z-index: 9999;">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center">
                    <img style="width: 60px" src="{{ asset('/cyber/html.rometheme.net/recode') }}/image/rmlogo (1).png"
                        alt="Logo" class="img-fluid me-3">
                    <div>
                        <h5 class="mb-0 text-accent">Admin Panel</h5>
                        <small class="">Sistem Logları</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Dashboard
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center gap-2"
                            type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ Auth::guard('admin')->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary">
                            <li><a class="dropdown-item text-light" href="#"><i
                                        class="fas fa-user me-2"></i>Profil</a></li>
                            <li>
                                <hr class="dropdown-divider border-secondary">
                            </li>
                            <li>
                                <a href="#" wire:click="$emit('logout')" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Çıxış
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main style="margin-top: 100px; padding: 2rem 0;">
            <div class="container-fluid px-4">

                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card-accent">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content text-center p-3">
                                <i class="fas fa-list text-accent mb-2" style="font-size: 2rem;"></i>
                                <h4 class="text-accent mb-1">{{ $stats['total'] }}</h4>
                                <small class="">Ümumi Log</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card-accent">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content text-center p-3">
                                <i class="fas fa-sign-in-alt text-accent mb-2" style="font-size: 2rem;"></i>
                                <h4 class="text-accent mb-1">{{ $stats['login'] }}</h4>
                                <small class="">Login Logları</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card-accent">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content text-center p-3">
                                <i class="fas fa-exclamation-triangle text-accent mb-2" style="font-size: 2rem;"></i>
                                <h4 class="text-accent mb-1">{{ $stats['error'] }}</h4>
                                <small class="">Xəta Logları</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card-accent">
                            <div class="bg"></div>
                            <div class="blob"></div>
                            <div class="card-content text-center p-3">
                                <i class="fas fa-calendar-day text-accent mb-2" style="font-size: 2rem;"></i>
                                <h4 class="text-accent mb-1">{{ $stats['today'] }}</h4>
                                <small class="">Bu gün</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter və Actions -->
                <div class="card-accent mb-4">
                    <div class="bg"></div>
                    <div class="blob"></div>
                    <div class="card-content p-4">
                        <div class="row g-3 align-items-end">
                            <!-- Search -->
                            <div class="col-md-3">
                                <label class="form-label text-light small">Axtarış</label>
                                <input wire:model="search" type="text"
                                    class="form-control bg-dark text-light border-secondary"
                                    placeholder="Mesaj, admin, IP...">
                            </div>

                            <!-- Type Filter -->
                            <div class="col-md-2">
                                <label class="form-label text-light small">Növ</label>
                                <select wire:model="filterType" class="form-select bg-dark text-light border-secondary">
                                    <option value="">Hamısı</option>
                                    <option value="login">Login</option>
                                    <option value="system">Sistem</option>
                                    <option value="error">Xəta</option>
                                </select>
                            </div>

                            <!-- Level Filter -->
                            <div class="col-md-2">
                                <label class="form-label text-light small">Səviyyə</label>
                                <select wire:model="filterLevel"
                                    class="form-select bg-dark text-light border-secondary">
                                    <option value="">Hamısı</option>
                                    <option value="info">Info</option>
                                    <option value="warning">Warning</option>
                                    <option value="error">Error</option>
                                    <option value="critical">Critical</option>
                                </select>
                            </div>

                            <!-- Date Filter -->
                            <div class="col-md-2">
                                <label class="form-label text-light small">Tarix</label>
                                <input wire:model="filterDate" type="date"
                                    class="form-control bg-dark text-light border-secondary">
                            </div>

                            <!-- Actions -->
                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <button wire:click="clearFilters" class="btn btn-outline-light btn-sm">
                                        <i class="fas fa-times me-1"></i>Təmizlə
                                    </button>
                                    <button wire:click="generateTestLogs" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-plus me-1"></i>Test
                                    </button>
                                    <button wire:click="clearLogs" class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Bütün loglar silinəcək. Əminsiniz?')">
                                        <i class="fas fa-trash me-1"></i>Hamısını Sil
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logs Table -->
                <div class="card-accent">
                    <div class="bg"></div>
                    <div class="blob"></div>
                    <div class="card-content p-0">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0">
                                <thead class="table-secondary">
                                    <tr>
                                        <th>ID</th>
                                        <th>Növ</th>
                                        <th>Səviyyə</th>
                                        <th>Mesaj</th>
                                        <th>Admin</th>
                                        <th>IP</th>
                                        <th>Tarix</th>
                                        <th>Əməliyyat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($logs as $log)
                                        <tr>
                                            <td><small class="">#{{ $log->id }}</small></td>
                                            <td>
                                                <span class="badge {{ $log->type_badge }}">
                                                    @if ($log->type == 'login')
                                                        <i class="fas fa-sign-in-alt me-1"></i>Login
                                                    @elseif($log->type == 'system')
                                                        <i class="fas fa-cog me-1"></i>Sistem
                                                    @else
                                                        <i class="fas fa-exclamation me-1"></i>Xəta
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $log->level_badge }}">
                                                    {{ ucfirst($log->level) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div style="max-width: 300px;" class="text-truncate"
                                                    title="{{ $log->message }}">
                                                    {{ $log->message }}
                                                </div>
                                            </td>
                                            <td>
                                                @if ($log->admin_user)
                                                    <small class="text-accent">{{ $log->admin_user }}</small>
                                                @else
                                                    <small class="">-</small>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="">{{ $log->ip_address }}</small>
                                            </td>
                                            <td>
                                                <small class="">
                                                    {{ $log->created_at->format('d.m.Y H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                <button wire:click="deleteLog({{ $log->id }})"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('Bu log silinsin?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                <i class="fas fa-inbox fa-3x  mb-3"></i>
                                                <p class="">Heç bir log tapılmadı</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($logs->hasPages())
                            <div class="p-3 border-top border-secondary">
                                {{ $logs->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        window.addEventListener('alert', event => {
            const alertClass = event.detail.type === 'success' ? 'alert-success' :
                event.detail.type === 'error' ? 'alert-danger' : 'alert-info';

            const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3" 
                 style="z-index: 99999; min-width: 300px;" role="alert">
                ${event.detail.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
            document.body.insertAdjacentHTML('beforeend', alertHtml);
        });
    </script>

</div>
