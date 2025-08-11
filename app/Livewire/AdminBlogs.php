<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Blog;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class AdminBlogs extends Component
{
    use WithPagination, WithFileUploads;

    // Alert sistemi
    public $showSuccess = false;
    public $showError = false;
    public $errorMessage = '';
    public $isLoading = false;

    // Filter və axtarış
    public $search = '';
    public $statusFilter = 'all';
    public $categoryFilter = 'all';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';

    // Modal sistemi
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $selectedBlog = null;

    // Blog form sahələri
    public $title = '';
    public $slug = '';
    public $content = '';
    public $excerpt = '';
    public $meta_description = '';
    public $category = '';
    public $tags = '';
    public $status = 'draft';
    public $published_at = null;
    public $image = null;
    public $currentImagePath = null;
    public $honeypot = ''; // Anti-spam

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
        'categoryFilter' => ['except' => 'all'],
        'page' => ['except' => 1],
    ];

    protected $rules = [
        'title' => 'required|string|min:5|max:255',
        'slug' => 'nullable|string|max:255|regex:/^[a-z0-9-]+$/',
        'content' => 'required|string|min:10',
        'excerpt' => 'nullable|string|max:300',
        'meta_description' => 'nullable|string|max:160',
        'category' => 'nullable|string|in:cybersecurity,red-team,penetration-testing,ethical-hacking,news,tutorials',
        'tags' => 'nullable|string|max:500',
        'status' => 'required|in:draft,published,archived',
        'published_at' => 'nullable|date',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        'honeypot' => 'max:0',
    ];

    protected $messages = [
        'title.required' => 'Blog başlığı mütləqdir.',
        'title.min' => 'Blog başlığı ən azı 5 simvol olmalıdır.',
        'title.max' => 'Blog başlığı çox uzundur.',
        'slug.regex' => 'URL slug yalnız kiçik hərflər, rəqəmlər və tire içərə bilər.',
        'content.required' => 'Blog məzmunu mütləqdir.',
        'content.min' => 'Blog məzmunu çox qısadır.',
        'excerpt.max' => 'Qısa məzmun 300 simvoldan çox ola bilməz.',
        'meta_description.max' => 'Meta təsvir 160 simvoldan çox ola bilməz.',
        'category.in' => 'Etibarlı kateqoriya seçin.',
        'tags.max' => 'Etiketlər çox uzundur.',
        'status.required' => 'Status seçilməlidir.',
        'status.in' => 'Etibarlı status seçin.',
        'image.image' => 'Yalnız şəkil faylları yüklənə bilər.',
        'image.mimes' => 'Yalnız JPG, PNG, WebP və GIF formatları dəstəklənir.',
        'image.max' => 'Şəkil ölçüsü 2MB-dan çox ola bilməz.',
        'honeypot.max' => 'Spam aşkarlandı.',
    ];

    public function mount()
    {
        $this->published_at = now()->format('Y-m-d\TH:i');
    }

    public function render()
    {
        $blogs = Blog::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('content', 'like', '%' . $this->search . '%')
                        ->orWhere('tags', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->categoryFilter !== 'all', function ($query) {
                $query->where('category', $this->categoryFilter);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        // Statistikalar
        $statistics = [
            'total' => Blog::count(),
            'published' => Blog::where('status', 'published')->count(),
            'draft' => Blog::where('status', 'draft')->count(),
            'archived' => Blog::where('status', 'archived')->count(),
        ];

        return view('livewire.admin-blogs', compact('blogs', 'statistics'));
    }

    public function updated($propertyName)
    {
        // Real-time validasiya
        if (in_array($propertyName, ['title', 'content', 'excerpt', 'meta_description', 'tags'])) {
            $this->validateOnly($propertyName);
        }

        // Title-dan avtomatik slug yaratma
        if ($propertyName === 'title' && empty($this->slug)) {
            $this->slug = $this->generateSlug($this->title);
        }

        // XSS qorunması
        if (in_array($propertyName, ['title', 'excerpt', 'meta_description'])) {
            $this->$propertyName = strip_tags($this->$propertyName);
        }

        $this->resetMessages();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal($blogId)
    {
        try {
            $this->selectedBlog = Blog::findOrFail($blogId);
            $this->fillFormFromBlog($this->selectedBlog);
            $this->showEditModal = true;
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Blog tapılmadı.';
        }
    }

    public function openDeleteModal($blogId)
    {
        try {
            $this->selectedBlog = Blog::findOrFail($blogId);
            $this->showDeleteModal = true;
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Blog tapılmadı.';
        }
    }

    public function createBlog()
    {
        if ($this->shouldThrottle()) {
            $this->showError = true;
            $this->errorMessage = 'Çox tez-tez cəhd edirsiniz. Gözləyin.';

            // ❌ Toast xəbərdarlıq
            $this->dispatch('toast', [
                'type' => 'warning',
                'message' => 'Çox tez-tez cəhd edirsiniz. Bir az gözləyin.'
            ]);
            return;
        }

        $this->isLoading = true;
        $this->resetMessages();

        try {
            // Honeypot yoxlanması
            if (!empty($this->honeypot)) {
                Log::warning('Blog spam cəhdi', ['ip' => request()->ip()]);
                throw new \Exception('Spam aşkarlandı');
            }

            $validatedData = $this->validate();
            unset($validatedData['honeypot']);

            // Slug yaratma/yoxlama
            if (empty($validatedData['slug'])) {
                $validatedData['slug'] = $this->generateSlug($validatedData['title']);
            }

            // Slug unikallığını yoxla
            $validatedData['slug'] = $this->ensureUniqueSlug($validatedData['slug']);

            // Şəkil yükləmə
            $imagePath = null;
            if ($this->image) {
                $imagePath = $this->uploadImage($this->image);
            }

            // Tags formatla
            $validatedData['tags'] = $this->formatTags($validatedData['tags']);

            // Blog yarat
            Blog::create([
                'title' => $validatedData['title'],
                'slug' => $validatedData['slug'],
                'content' => $validatedData['content'],
                'excerpt' => $validatedData['excerpt'],
                'meta_description' => $validatedData['meta_description'],
                'category' => $validatedData['category'],
                'tags' => $validatedData['tags'],
                'status' => $validatedData['status'],
                'published_at' => $validatedData['published_at'] ?
                    \Carbon\Carbon::parse($validatedData['published_at']) : ($validatedData['status'] === 'published' ? now() : null),
                'image_path' => $imagePath,
                'author_id' => auth()->id(),
            ]);

            Log::info('Blog yaradıldı', [
                'title' => $validatedData['title'],
                'slug' => $validatedData['slug'],
                'author' => auth()->user()->name ?? 'Admin'
            ]);

            $this->showSuccess = true;
            $this->closeModals();
            $this->resetPage();

            // ✅ Toast uğurlu əməliyyat
            $this->dispatch('toast', [
                'type' => 'success',
                'message' => 'Blog uğurla yaradıldı!'
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Blog yaradılarkən xəta baş verdi.';
            Log::error('Blog yaradılması xətası', [
                'error' => $e->getMessage(),
                'user' => auth()->id()
            ]);

            // ❌ Toast xəta
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Blog yaradılarkən xəta baş verdi.'
            ]);
        } finally {
            $this->isLoading = false;
        }
    }


    public function updateBlog()
    {
        $this->isLoading = true;
        $this->resetMessages();

        try {
            $validatedData = $this->validate();
            unset($validatedData['honeypot']);

            // Slug yoxlanması (edit zamanı)
            if (empty($validatedData['slug'])) {
                $validatedData['slug'] = $this->generateSlug($validatedData['title']);
            }

            // Əgər slug dəyişibsə unikallığını yoxla
            if ($validatedData['slug'] !== $this->selectedBlog->slug) {
                $validatedData['slug'] = $this->ensureUniqueSlug($validatedData['slug'], $this->selectedBlog->id);
            }

            // Şəkil yeniləmə
            $imagePath = $this->currentImagePath;
            if ($this->image) {
                // Köhnə şəkli sil
                if ($this->selectedBlog->image_path) {
                    Storage::disk('public')->delete($this->selectedBlog->image_path);
                }
                $imagePath = $this->uploadImage($this->image);
            }

            // Tags formatla
            $validatedData['tags'] = $this->formatTags($validatedData['tags']);

            // Blog yenilə
            $this->selectedBlog->update([
                'title' => $validatedData['title'],
                'slug' => $validatedData['slug'],
                'content' => $validatedData['content'],
                'excerpt' => $validatedData['excerpt'],
                'meta_description' => $validatedData['meta_description'],
                'category' => $validatedData['category'],
                'tags' => $validatedData['tags'],
                'status' => $validatedData['status'],
                'published_at' => $validatedData['published_at'] ?
                    \Carbon\Carbon::parse($validatedData['published_at']) : ($validatedData['status'] === 'published' && !$this->selectedBlog->published_at ? now() : $this->selectedBlog->published_at),
                'image_path' => $imagePath,
            ]);

            Log::info('Blog yeniləndi', [
                'id' => $this->selectedBlog->id,
                'title' => $validatedData['title']
            ]);

            $this->showSuccess = true;
            $this->closeModals();

            // ✅ Toast mesajı
            $this->dispatch('toast', [
                'type' => 'success',
                'message' => 'Blog uğurla yeniləndi!'
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Blog yenilənərkən xəta baş verdi.';
            Log::error('Blog yeniləmə xətası', [
                'error' => $e->getMessage(),
                'blog_id' => $this->selectedBlog->id ?? null
            ]);

            // ❌ Xəta üçün toast mesajı
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Xəta baş verdi. Zəhmət olmasa yenidən cəhd edin.'
            ]);
        } finally {
            $this->isLoading = false;
        }
    }


    public function confirmDelete()
    {
        try {
            // Şəkili sil
            if ($this->selectedBlog->image_path) {
                Storage::disk('public')->delete($this->selectedBlog->image_path);
            }

            $blogTitle = $this->selectedBlog->title;
            $this->selectedBlog->delete();

            Log::info('Blog silindi', ['title' => $blogTitle]);

            $this->showSuccess = true;
            $this->showDeleteModal = false;
            $this->selectedBlog = null;
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Blog silinərkən xəta baş verdi.';
            Log::error('Blog silmə xətası', [
                'error' => $e->getMessage(),
                'blog_id' => $this->selectedBlog->id ?? null
            ]);
        }
    }

    public function quickStatusChange($blogId, $status)
    {
        try {
            $blog = Blog::findOrFail($blogId);
            $oldStatus = $blog->status;

            $blog->update([
                'status' => $status,
                'published_at' => $status === 'published' && !$blog->published_at ? now() : $blog->published_at
            ]);

            Log::info('Blog status dəyişdi', [
                'id' => $blogId,
                'from' => $oldStatus,
                'to' => $status
            ]);

            $this->showSuccess = true;
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Status dəyişdirilə bilmədi.';
        }
    }

    public function removeImage()
    {
        $this->image = null;
    }

    // Helper metodları
    private function generateSlug($title)
    {
        return Str::slug($title, '-', 'az');
    }

    private function ensureUniqueSlug($slug, $excludeId = null)
    {
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $query = Blog::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }

            if (!$query->exists()) {
                break;
            }

            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function uploadImage($image)
    {
        $filename = Str::random(20) . '.' . $image->getClientOriginalExtension();
        return $image->storeAs('blog-images', $filename, 'public');
    }

    private function formatTags($tags)
    {
        if (empty($tags)) return null;

        $tagsArray = array_map('trim', explode(',', $tags));
        $tagsArray = array_filter($tagsArray);
        return implode(', ', $tagsArray);
    }

    private function fillFormFromBlog($blog)
    {
        $this->title = $blog->title;
        $this->slug = $blog->slug;
        $this->content = $blog->content;
        $this->excerpt = $blog->excerpt;
        $this->meta_description = $blog->meta_description;
        $this->category = $blog->category;
        $this->tags = $blog->tags;
        $this->status = $blog->status;
        $this->published_at = $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : null;
        $this->currentImagePath = $blog->image_path;
        $this->image = null;
    }

    private function shouldThrottle()
    {
        // Sadə throttling - session əsaslı
        $lastAction = session('last_blog_action', 0);
        return (time() - $lastAction) < 2; // 2 saniyə throttle
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->selectedBlog = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->title = '';
        $this->slug = '';
        $this->content = '';
        $this->excerpt = '';
        $this->meta_description = '';
        $this->category = '';
        $this->tags = '';
        $this->status = 'draft';
        $this->published_at = now()->format('Y-m-d\TH:i');
        $this->image = null;
        $this->currentImagePath = null;
        $this->honeypot = '';
        $this->resetErrorBag();
        $this->resetMessages();
    }

    private function resetMessages()
    {
        $this->showSuccess = false;
        $this->showError = false;
        $this->errorMessage = '';
    }

    public function closeMessage()
    {
        $this->resetMessages();
    }

    // Sorting metodları
    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    // Bulk actions
    public function bulkDelete($blogIds)
    {
        try {
            Blog::whereIn('id', $blogIds)->delete();
            $this->showSuccess = true;
            Log::info('Bulk blog deletion', ['count' => count($blogIds)]);
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Toplu silmə əməliyyatında xəta.';
        }
    }

    public function bulkStatusChange($blogIds, $status)
    {
        try {
            Blog::whereIn('id', $blogIds)->update(['status' => $status]);
            $this->showSuccess = true;
            Log::info('Bulk status change', ['count' => count($blogIds), 'status' => $status]);
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Toplu status dəyişikliyində xəta.';
        }
    }
}
