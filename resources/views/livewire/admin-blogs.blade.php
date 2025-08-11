<div>

    <main>
        <!-- Banner -->
        <div class="section position-relative bg-attach-cover pb-0" style="margin-top: 6em; height: 45vh;">
            <div class="r-container">
                <div class="row row-cols-xl-2 row-cols-1">
                    <div class="col col-xl-4 mb-3">
                        <div class="d-flex flex-column gap-3 pt-xl-5">
                            <h2><span class="text-accent">{{ __(' Bloq') }}</span></h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a
                                            href="{{ route('livewire.home') }}">{{ __('Əsas səhifə') }}</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ __(' Bloq') }}</li>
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
                    <div class="col col-xl-12 scrollanimation animated fadeInLeft">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex flex-column gap-3 w-100 h-100 p-5 bg-accent rounded-4">

                                <div class="d-flex flex-column gap-2">
                                    <h6 class="text-accent">{{ __(' Yeni Yazı') }}</h6>
                                    <h3>{{ __(' Bloq və ya xəbər yaradın') }} </h3>
                                </div>

                                <!-- Uğurlu mesaj -->
                                @if ($showSuccess)
                                    <div class="toast align-items-center w-100 shadow-none mb-3 border border-success rounded-pill my-4 show"
                                        role="alert" aria-live="assertive" aria-atomic="true">
                                        <div class="d-flex p-2">
                                            <div
                                                class="toast-body f-18 d-flex flex-row gap-3 align-items-center text-success">
                                                <i class="fa-solid fa-check f-36 text-success"></i>
                                                {{ __(' Yazınız uğurla əlavə edildi. ') }}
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
                                                {{ $errorMessage ?: 'Xəta baş verdi! Yazınızı əlavə etmək mümkün olmadı.' }}
                                            </div>
                                            <button type="button" wire:click="closeMessage"
                                                class="btn-close btn-close-white me-2 m-auto"
                                                aria-label="Bağla"></button>
                                        </div>
                                    </div>
                                @endif

                                <form wire:submit.prevent="createBlog"
                                    class="d-flex flex-column gap-3 h-100 justify-content-center w-100 needs-validation form"
                                    enctype="multipart/form-data" novalidate>

                                    @csrf

                                    <!-- Anti-spam honeypot sahəsi -->
                                    <input type="text" wire:model="honeypot" style="display:none;" tabindex="-1"
                                        autocomplete="off" aria-hidden="true">

                                    {{-- Başlıq --}}
                                    <div class="mb-3">
                                        <label for="title" class="form-label">{{ __(' Blog Başlığı ') }}<span
                                                class="text-danger">*</span></label>
                                        <input type="text" wire:model.live="title"
                                            class="form-control py-3 px-4 @error('title') is-invalid @enderror"
                                            id="title" name="title" placeholder="{{ __(' Blog Başlığı ') }}"
                                            required aria-describedby="title-help" aria-required="true" autofocus />
                                        <div id="title-help" class="form-text">
                                            {{ __(' Blog Başlığınızı yazın (SEO üçün önəmlidir) ') }}
                                        </div>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">{{ __(' Bu sahə mütləq doldurulmalıdır.') }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- URL Slug --}}
                                    <div class="mb-3">
                                        <label for="slug" class="form-label">URL Slug</label>
                                        <input type="text" wire:model="slug"
                                            class="form-control py-3 px-4 @error('slug') is-invalid @enderror"
                                            id="slug" name="slug" placeholder="url-slug (avtomatik yaradılır)"
                                            aria-describedby="slug-help" />
                                        <div id="slug-help" class="form-text">Blog URL-i (boş buraxsanız avtomatik
                                            yaradılacaq)</div>
                                        @error('slug')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Qısa məzmun (excerpt) --}}
                                    <div class="mb-3">
                                        <label for="excerpt" class="form-label">Qısa Məzmun</label>
                                        <textarea wire:model="excerpt" class="form-control py-3 px-4 @error('excerpt') is-invalid @enderror" id="excerpt"
                                            name="excerpt" rows="2" placeholder="Qısa məzmun - blog kartında görünəcək" aria-describedby="excerpt-help"
                                            maxlength="300"></textarea>
                                        <div id="excerpt-help" class="form-text">Blog üçün qısa təsvir (maksimum 300
                                            simvol)</div>
                                        @error('excerpt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Əsas məzmun --}}
                                    <div class="mb-3">
                                        <label for="content" class="form-label">Blog Məzmunu <span
                                                class="text-danger">*</span></label>
                                        <textarea wire:model="content" class="form-control py-3 px-4 @error('content') is-invalid @enderror" id="content"
                                            name="content" rows="8" placeholder="Blog məzmununuzu buraya yazın..." required
                                            aria-describedby="content-help" aria-required="true"></textarea>
                                        <div id="content-help" class="form-text">Blog məzmunu - HTML istifadə edə
                                            bilərsiniz</div>
                                        @error('content')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">{{ __(' Bu sahə mütləq doldurulmalıdır.') }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- {{ __(' Kateqoriya') }} --}}
                                    <div class="mb-3">
                                        <label for="category" class="form-label">{{ __(' Kateqoriya') }}</label>
                                        <select wire:model="category" id="category" name="category"
                                            class="form-control form-select py-3 px-4 @error('category') is-invalid @enderror"
                                            aria-describedby="category-help">
                                            <option value="">{{ __(' Kateqoriya seçin (istəyə bağlı)') }}
                                            </option>
                                            <option style="color: #e6f2d9" value="cybersecurity">
                                                {{ __(' Kibertəhlükəsizlik') }}</option>
                                            <option style="color: #e6f2d9" value="red-team">{{ __(' Red Team') }}
                                            </option>
                                            <option style="color: #e6f2d9" value="penetration-testing">
                                                {{ __('Penetrasiya Testi') }}</option>
                                            <option style="color: #e6f2d9" value="ethical-hacking">
                                                {{ __('Etik Hacking') }}</option>
                                            <option style="color: #e6f2d9" value="news">{{ __('Xəbərlər') }}
                                            </option>
                                            <option style="color: #e6f2d9" value="tutorials">{{ __('Dərsliklər') }}
                                            </option>
                                        </select>
                                        <div id="category-help" class="form-text">
                                            {{ __('Blog Kateqoriyasını seçin') }}</div>
                                        @error('category')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- {{ __('Etiketlər') }} --}}
                                    <div class="mb-3">
                                        <label for="tags" class="form-label">{{ __('Etiketlər') }}</label>
                                        <input type="text" wire:model="tags"
                                            class="form-control py-3 px-4 @error('tags') is-invalid @enderror"
                                            id="tags" name="tags"
                                            placeholder="hacking, cybersecurity, {{ __(' Red Team') }}"
                                            aria-describedby="tags-help" />
                                        <div id="tags-help" class="form-text">
                                            {{ __('Etiketləri vergüllə ayırın (məs:
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    hacking, cybersecurity)') }}
                                        </div>
                                        @error('tags')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Meta Description (SEO) --}}
                                    <div class="mb-3">
                                        <label for="meta_description"
                                            class="form-label">{{ __('Meta Təsvir (SEO)') }}</label>
                                        <textarea wire:model="meta_description" class="form-control py-3 px-4 @error('meta_description') is-invalid @enderror"
                                            id="meta_description" name="meta_description" rows="2"
                                            placeholder="Axtarış nəticələrində görünəcək təsvir..." aria-describedby="meta-help" maxlength="160"></textarea>
                                        <div id="meta-help" class="form-text">
                                            {{ __('SEO üçün meta təsvir (maksimum 160
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    simvol)') }}
                                        </div>
                                        @error('meta_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Status seçimi --}}
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status <span
                                                class="text-danger">*</span></label>
                                        <select wire:model="status" id="status" name="status"
                                            class="form-control form-select py-3 px-4 @error('status') is-invalid @enderror"
                                            required aria-describedby="status-help" aria-required="true">
                                            <option value="" disabled selected>Blog statusunu seçin</option>
                                            <option style="color: #e6f2d9" value="draft">📝 Qaralama</option>
                                            <option style="color: #e6f2d9" value="published">✅ Yayımlandı</option>
                                            <option style="color: #e6f2d9" value="archived">📦 Arxiv</option>
                                        </select>
                                        <div id="status-help" class="form-text">Blog statusunu seçin</div>
                                        @error('status')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Şəkil yükləmə --}}
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Blog Şəkli</label>
                                        <input type="file" wire:model="image" id="image"
                                            class="form-control @error('image') is-invalid @enderror"
                                            accept=".jpg,.jpeg,.png,.webp,.gif" aria-describedby="image-help">
                                        <div id="image-help" class="form-text">JPG, PNG, WebP və ya GIF formatında
                                            şəkil yükləyin (maksimum 2MB)</div>
                                        @error('image')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        <!-- Yükləmə vəziyyəti -->
                                        <div wire:loading wire:target="image" class="mt-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="spinner-border spinner-border-sm text-primary"
                                                    role="status">
                                                    <span class="visually-hidden">Yüklənir...</span>
                                                </div>
                                                <span class="">Şəkil yüklənir...</span>
                                            </div>
                                        </div>

                                        <!-- Şəkil önizləməsi -->
                                        @if ($image)
                                            <div class="mt-3">
                                                <div class="card" style="max-width: 300px;">
                                                    <img src="{{ $image->temporaryUrl() }}" alt="Yüklənən Şəkil"
                                                        class="card-img-top"
                                                        style="height: 200px; object-fit: cover;">
                                                    <div class="card-body p-2">
                                                        <small class="">Şəkil önizləməsi</small>
                                                        <button type="button" wire:click="removeImage"
                                                            class="btn btn-sm btn-outline-danger float-end">
                                                            <i class="fa-solid fa-trash"></i> Sil
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Yayım tarixi --}}
                                    <div class="mb-3">
                                        <label for="published_at" class="form-label">Yayım Tarixi</label>
                                        <input type="datetime-local" wire:model="published_at"
                                            class="form-control py-3 px-4 @error('published_at') is-invalid @enderror"
                                            id="published_at" name="published_at"
                                            aria-describedby="published-help" />
                                        <div id="published-help" class="form-text">Boş buraxsanız hazırkı tarix
                                            istifadə ediləcək</div>
                                        @error('published_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Submit düyməsi --}}
                                    <div>
                                        <button type="submit"
                                            class="btn btn-accent submit_form d-flex justify-content-center gap-2 rounded-4 w-100"
                                            @if ($isLoading ?? false) disabled @endif>
                                            <span>
                                                @if ($isLoading ?? false)
                                                    ⏳ Yaradılır...
                                                @else
                                                    ✨ Blog Yarat
                                                @endif
                                            </span>
                                            @if ($isLoading ?? false)
                                                <span class="spinner-border spinner-border-sm" role="status"
                                                    aria-hidden="true"></span>
                                            @else
                                                <span class="spinner-border spinner-border-sm visually-hidden"
                                                    role="status" aria-hidden="true"></span>
                                            @endif
                                        </button>
                                    </div>

                                    <!-- Form yükləmə vəziyyəti -->
                                    <div wire:loading.class="opacity-50" wire:target="createBlog">
                                        <!-- Form məzmunu yükləmə zamanı şəffaflaşır -->
                                    </div>
                                </form>

                            </div>

                            <style>
                                /* Custom CSS əlavələri */
                                .form-control:focus {
                                    border-color: #0d6efd;
                                    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
                                }

                                .form-label {
                                    font-weight: 500;
                                    margin-bottom: 0.5rem;
                                }

                                .text-danger {
                                    color: #dc3545 !important;
                                }

                                /* Honeypot sahəsi üçün əlavə gizləmə */
                                input[wire\\:model="honeypot"] {
                                    position: absolute !important;
                                    left: -9999px !important;
                                    width: 1px !important;
                                    height: 1px !important;
                                    opacity: 0 !important;
                                }

                                /* Loading overlay */
                                .loading-overlay {
                                    position: absolute;
                                    top: 0;
                                    left: 0;
                                    right: 0;
                                    bottom: 0;
                                    background: rgba(255, 255, 255, 0.8);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    z-index: 10;
                                }
                            </style>


                            <script>

                                // Keyboard shortcuts
                                document.addEventListener('keydown', function(e) {
                                    // Ctrl + Enter = Submit form
                                    if (e.ctrlKey && e.key === 'Enter') {
                                        e.preventDefault();
                                        document.querySelector('form').dispatchEvent(new Event('submit'));
                                    }

                                    // Auto-generate slug from title
                                    const titleInput = document.getElementById('title');
                                    const slugInput = document.getElementById('slug');

                                    if (titleInput && slugInput && !slugInput.value) {
                                        titleInput.addEventListener('input', function() {
                                            const slug = this.value
                                                .toLowerCase()
                                                .replace(/[ə]/g, 'e')
                                                .replace(/[ı]/g, 'i')
                                                .replace(/[ş]/g, 's')
                                                .replace(/[ç]/g, 'c')
                                                .replace(/[ğ]/g, 'g')
                                                .replace(/[ü]/g, 'u')
                                                .replace(/[ö]/g, 'o')
                                                .replace(/[^\w\s-]/g, '')
                                                .replace(/\s+/g, '-')
                                                .replace(/-+/g, '-')
                                                .trim();

                                            @this.set('slug', slug);
                                        });
                                    }
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>


    <div>
        <style>
            /* Ümumi container üçün yumşaq arxa fon */
            .section.py-5.bg-attach-cover>.d-flex.bg-accent {
                background: #f0f6e9;
                /* çox açıq yaşıl-pastel ton */
                color: #2c3e22;
                /* tünd yaşıl-qara oxşar */
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                border-radius: 1rem;
            }

            /* Cədvəl stili */
            table.table {
                background: #fcfff7;
                /* çox açıq krem-bej */
                border-radius: 0.8rem;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.07);
                border-collapse: separate !important;
                /* radius işləsin */
                border-spacing: 0 0.5rem;
                /* sətirlər arası boşluq */
            }

            table.table thead {
                background: #d9f598;
                /* pastel açıq yaşıl başlıq */
                color: #040404;
                border-radius: 0.8rem;
            }

            table.table thead tr th {
                border: none !important;
                font-weight: 600;
            }

            table.table tbody tr {
                background: #e6f2d9;
                /* açıq yaşıl pastel sətirlər */
                transition: background-color 0.3s ease;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                border-radius: 0.6rem;
            }

            table.table tbody tr:hover {
                background-color: #cde4a0;
                /* hoverda bir az tünd pastel */
            }

            table.table tbody tr td {
                border: none !important;
                vertical-align: middle;
                color: #2c3e22;
            }

            /* Badge rənglər yumşaq olsun */
            .badge.bg-success {
                background-color: #a2d149 !important;
                color: #1a2900 !important;
                font-weight: 600;
            }

            .badge.bg-secondary {
                background-color: #b0b6aa !important;
                color: #333c31 !important;
                font-weight: 600;
            }

            .badge.bg-warning {
                background-color: #f0f3bd !important;
                color: #6e7000 !important;
                font-weight: 600;
            }

            /* Modallar üçün yumşaq arxa fon */
            .modal-content {
                background: linear-gradient(135deg, #d9f598 0%, #f0f6e9 70%, #aff7b1 100%);
                color: #1e2d16;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                border-radius: 1rem;
            }

            /* Modal header */
            .modal-header .modal-title {
                color: #1e2d16;
                font-weight: 700;
            }

            /* Input, select, textarea */
            input.form-control,
            select.form-select,
            textarea.form-control {
                background-color: #f9fcef;
                border: 1.8px solid #8bc34a;
                border-radius: 0.5rem;
                color: #2a3a13;
                font-weight: 600;
                box-shadow: inset 0 1px 3px rgba(139, 195, 74, 0.3);
                transition: all 0.3s ease;
            }

            input.form-control::placeholder,
            textarea.form-control::placeholder {
                color: #9caf88;
                font-style: italic;
            }

            input.form-control:focus,
            select.form-select:focus,
            textarea.form-control:focus {
                background-color: #e6f7b7;
                border-color: #7cb342;
                box-shadow: 0 0 10px 3px rgba(124, 179, 66, 0.5);
                outline: none;
                color: #1e2d16;
            }

            /* Modal footer buttonlar */
            .modal-footer .btn-primary {
                background-color: #a2d149;
                border-color: #7cb342;
                color: #1e2d16;
                font-weight: 700;
                box-shadow: 0 4px 12px rgba(124, 179, 66, 0.4);
                transition: background-color 0.3s ease;
            }

            .modal-footer .btn-primary:hover {
                background-color: #7cb342;
                border-color: #689f38;
                color: #f9fcef;
                box-shadow: 0 0 15px 4px #7cb342;
            }

            .modal-footer .btn-secondary {
                background-color: #566d2d;
                border-color: #9caf88;
                color: #f9fcef;
                font-weight: 600;
                box-shadow: 0 3px 8px rgba(89, 109, 45, 0.3);
                transition: background-color 0.3s ease;
            }

            .modal-footer .btn-secondary:hover {
                background-color: #435822;
                border-color: #7cb342;
                color: #d9f598;
                box-shadow: 0 0 15px 4px #7cb342;
            }
        </style>
        <div class="section py-5 bg-attach-cover"
            style="background-image: url(/cyber/html.rometheme.net/recode/image/bg_footer.png);">
            <div class="d-flex flex-column gap-4 bg-accent text-white p-5 rounded-5">

                <div>

                    {{-- Success/Error Alert --}}
                    @if ($showSuccess)
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Əməliyyat uğurla tamamlandı.
                            <button type="button" wire:click="closeMessage" class="btn-close"></button>
                        </div>
                    @endif

                    @if ($showError)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $errorMessage }}
                            <button type="button" wire:click="closeMessage" class="btn-close"></button>
                        </div>
                    @endif

                    {{-- Bloglar cədvəli --}}
                    <table class="table align-middle mb-0 bg-white">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 120px;">Şəkil</th>
                                <th>Başlıq</th>
                                <th>Status</th>
                                <th>Kateqoriya</th>
                                <th>Yaradılma tarixi</th>
                                <th style="width: 130px;">Əməliyyatlar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blogs as $blog)
                                <tr>
                                    <td>
                                        @if ($blog->image_path)
                                            <!-- şəkil varsa -->
                                            <img src="{{ asset('storage/' . $blog->image_path) }}"
                                                alt="{{ $blog->title }}"
                                                style="width: 100px; height: 60px; object-fit: cover; border-radius: 6px;">
                                        @else
                                            <span class="">Şəkil yoxdur</span>
                                        @endif
                                    </td>
                                    <td>{{ $blog->title }}</td>
                                    <td>
                                        <span
                                            class="badge 
                            @if ($blog->status == 'published') bg-success
                            @elseif($blog->status == 'draft') bg-secondary
                            @elseif($blog->status == 'archived') bg-warning
                            @else bg-light text-dark @endif
                        ">
                                            {{ ucfirst($blog->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $blog->category ?? '-' }}</td>
                                    <td>{{ $blog->created_at->format('d.m.Y H:i') }}</td>
                                    <td>
                                        <button wire:click="openEditModal({{ $blog->id }})"
                                            class="btn btn-sm btn-primary">Edit</button>
                                        <button wire:click="openDeleteModal({{ $blog->id }})"
                                            class="btn btn-sm btn-danger ms-1">Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Blog tapılmadı.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    <div class="mt-3">
                        {{ $blogs->links() }}
                    </div>

                    {{-- EDIT MODAL --}}
                    <div class="modal fade @if ($showEditModal) show d-block @endif" tabindex="-1"
                        @if ($showEditModal) style="background-color: rgba(0,0,0,0.5);" @endif>

                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content rounded-3 p-2">

                                <form wire:submit.prevent="updateBlog">
                                    <div class="modal-header border-0 pb-1">
                                        <h5 class="modal-title">{{ __('Blog redaktə et') }}</h5>
                                        <button type="button" wire:click="closeModals" class="btn-close"
                                            aria-label="Bağla"></button>
                                    </div>

                                    <div class="modal-body p-2">
                                        <div class="row g-2">

                                            <div class="col-12 col-lg-6">

                                                <div class="mb-2">
                                                    <label class="form-label">{{ __('Başlıq') }}</label>
                                                    <input type="text" wire:model.defer="title"
                                                        class="form-control form-control-sm @error('title') is-invalid @enderror">
                                                    @error('title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-2">
                                                    <label class="form-label">{{ __('Slug (URL)') }}</label>
                                                    <input type="text" wire:model.defer="slug"
                                                        class="form-control form-control-sm @error('slug') is-invalid @enderror"
                                                        placeholder="{{ __('avtomatik yaradıla bilər') }}">
                                                    @error('slug')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-2">
                                                    <label class="form-label">{{ __('Status') }}</label>
                                                    <select wire:model.defer="status"
                                                        class="form-select form-select-sm @error('status') is-invalid @enderror">
                                                        <option value="draft">{{ __('Draft') }}</option>
                                                        <option value="published">{{ __('Published') }}</option>
                                                        <option value="archived">{{ __('Archived') }}</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-2">
                                                    <label class="form-label">{{ __('Yayınlanma tarixi') }}</label>
                                                    <input type="datetime-local" wire:model.defer="published_at"
                                                        class="form-control form-control-sm @error('published_at') is-invalid @enderror">
                                                    @error('published_at')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6">

                                                <div class="mb-2">
                                                    <label class="form-label">{{ __('Kateqoriya') }}</label>
                                                    <select wire:model.defer="category"
                                                        class="form-select form-select-sm @error('category') is-invalid @enderror">
                                                        <option value="">{{ __('Seçin') }}</option>
                                                        <option value="cybersecurity">{{ __('Cybersecurity') }}
                                                        </option>
                                                        <option value="red-team">{{ __('Red Team') }}</option>
                                                        <option value="penetration-testing">
                                                            {{ __('Penetration Testing') }}</option>
                                                        <option value="ethical-hacking">{{ __('Ethical Hacking') }}
                                                        </option>
                                                        <option value="news">{{ __('News') }}</option>
                                                        <option value="tutorials">{{ __('Tutorials') }}</option>
                                                    </select>
                                                    @error('category')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-2">
                                                    <label class="form-label">{{ __('Şəkil') }}</label>

                                                    @if ($image)
                                                        <div class="mb-1 d-flex align-items-center gap-2">
                                                            <img src="{{ $image->temporaryUrl() }}" alt="Preview"
                                                                style="max-height: 100px; border-radius: 0.5rem;">
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-danger p-1"
                                                                wire:click="removeImage" title="Sil">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    @elseif($currentImagePath)
                                                        <div class="mb-1">
                                                            <img src="{{ asset('storage/' . $currentImagePath) }}"
                                                                alt="Current Image"
                                                                style="max-height: 100px; border-radius: 0.5rem;">
                                                        </div>
                                                    @endif

                                                    <input type="file" wire:model="image"
                                                        class="form-control form-control-sm @error('image') is-invalid @enderror"
                                                        accept=".jpg,.jpeg,.png,.webp,.gif">
                                                    @error('image')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label">{{ __('Məzmun') }}</label>
                                                <textarea wire:model.defer="content" class="form-control form-control-sm @error('content') is-invalid @enderror"
                                                    rows="4"></textarea>
                                                @error('content')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <input type="text" wire:model="honeypot" style="display:none"
                                                tabindex="-1" autocomplete="off">

                                        </div>
                                    </div>

                                    <div class="modal-footer border-0 pt-2">
                                        <button type="button" wire:click="closeModals"
                                            class="btn btn-secondary rounded-4 py-1 px-3">{{ __('İmtina') }}</button>
                                        <button type="submit" class="btn btn-primary rounded-4 py-1 px-3"
                                            @if ($isLoading) disabled @endif>
                                            @if ($isLoading)
                                                {{ __('Yüklənir...') }}
                                            @else
                                                {{ __('Yadda saxla') }}
                                            @endif
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                    {{-- DELETE MODAL --}}
                    @if ($showDeleteModal)
                        <div class="modal-backdrop fade show"></div>
                        <div class="modal d-block" tabindex="-1" role="dialog" aria-modal="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content rounded-4 p-4">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title text-danger">{{ __('Silinmə təsdiqi') }}</h5>
                                        <button type="button" class="btn-close" wire:click="closeModals"
                                            aria-label="Bağla"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p style="color: black">
                                            {{ __('Seçilmiş blogu silmək istədiyinizdən əminsiniz?') }}</p>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary rounded-4"
                                            wire:click="closeModals">{{ __('Ləğv et') }}</button>
                                        <button type="button" class="btn btn-danger rounded-4"
                                            wire:click="confirmDelete">{{ __('Sil') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <script>
                    Livewire.on('closeModal', () => {
                        const modals = document.querySelectorAll('.modal.show.d-block');
                        modals.forEach(modal => {
                            modal.classList.remove('show', 'd-block');
                            modal.style.backgroundColor = '';
                        });
                    });
                </script>

            </div>
        </div>
    </div>

</div>
