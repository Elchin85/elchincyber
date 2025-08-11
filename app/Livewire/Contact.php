<?php

namespace App\Livewire;

use App\Models\Contacts;
use Livewire\Component;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class Contact extends Component
{
    public $name = '';
    public $email = '';
    public $phone = '';
    public $subject = '';
    public $message = '';
    public $honeypot = ''; // Anti-spam sahəsi
    public $isLoading = false;
    public $showSuccess = false;
    public $showError = false;
    public $errorMessage = '';

    protected $rules = [
        'name' => 'required|string|min:2|max:100',
        'email' => 'required|email|max:255',
        'phone' => 'required|min:10|max:15',
        'subject' => 'required|in:course_enrollment,other',
        'message' => 'nullable|string|max:1000',
        'honeypot' => 'max:0',
    ];

    protected $messages = [
        'name.required' => 'Ad Soyad sahəsi mütləq doldurulmalıdır.',
        'name.min' => 'Ad Soyad ən azı 2 simvol olmalıdır.',
        'name.max' => 'Ad Soyad ən çox 100 simvol ola bilər.',
        'email.required' => 'E-poçt ünvanı mütləq doldurulmalıdır.',
        'email.email' => 'Zəhmət olmasa etibarlı e-poçt daxil edin.',
        'email.max' => 'E-poçt ünvanı çox uzundur.',
        'phone.required' => 'Telefon nömrəsi mütləq doldurulmalıdır.',
        'phone.min' => 'Telefon nömrəsi ən azı 10 rəqəm olmalıdır.',
        'phone.max' => 'Telefon nömrəsi çox uzundur.',
        'subject.required' => 'Mövzu seçilməlidir.',
        'subject.in' => 'Etibarlı mövzu seçin.',
        'message.max' => 'Mesaj ən çox 1000 simvol ola bilər.',
        'honeypot.max' => 'Spam aşkarlandı.',
    ];

    public function mount()
    {
        // CSRF token yoxlanması (Livewire avtomatik edir)
        // Session yoxlanması
        if (!session()->isStarted()) {
            session()->start();
        }
    }

    public function updated($propertyName)
    {
        // XSS qorunması - HTML tag-ları təmizlə
        if (in_array($propertyName, ['name', 'message'])) {
            $this->$propertyName = strip_tags($this->$propertyName);
        }

        // E-poçt üçün əlavə təmizlik
        if ($propertyName === 'email') {
            $this->email = filter_var($this->email, FILTER_SANITIZE_EMAIL);
        }

        $this->validateOnly($propertyName);
        $this->resetMessages();
    }

    public function submitForm()
    {


        Log::info('Form submission started', [
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject
        ]);

        // Rate limiting yoxlanması
        if ($this->shouldThrottle()) {
            $this->showError = true;
            $this->errorMessage = 'Çox tez-tez cəhd edirsiniz. Zəhmət olmasa gözləyin.';
            return;
        }

        $this->isLoading = true;
        $this->resetMessages();

        try {
            // Honeypot yoxlanması
            if (!empty($this->honeypot)) {
                Log::warning('Spam cəhdi aşkarlandı', [
                    'ip' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ]);
                throw new \Exception('Spam aşkarlandı');
            }

            // Validasiya
            $validatedData = $this->validate();

            // Honeypot-u çıxar
            unset($validatedData['honeypot']);

            // Məlumatları bazaya əlavə et
            $contact = Contacts::create([
                'name' => trim($validatedData['name']),
                'email' => strtolower(trim($validatedData['email'])),
                'phone' => $this->formatPhoneNumber($validatedData['phone']),
                'subject' => $validatedData['subject'],
                'message' => $validatedData['message'] ? trim($validatedData['message']) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Log məlumat
            Log::info('🛡️ RED TEAM - Yeni əlaqə mesajı:', [
                'id' => $contact->id,
                'name' => $contact->name,
                'email' => $contact->email,
                'subject' => $this->getSubjectText($contact->subject),
                'ip' => $contact->ip_address,
            ]);

            // Mail göndər (queue istifadə edin)
            $this->sendEmailNotification($contact);

            // Rate limit artır
            RateLimiter::hit($this->getRateLimitKey(), 300); // 5 dəqiqə

            $this->showSuccess = true;
            $this->resetForm();
        } catch (ValidationException $e) {
            // Validasiya xətası - Livewire avtomatik handle edir
            throw $e;
        } catch (QueryException $e) {
            $this->showError = true;
            $this->errorMessage = 'Məlumat bazası xətası baş verdi. Daha sonra yenidən cəhd edin.';
            Log::error('Contact form database error', [
                'error' => $e->getMessage(),
                'email' => $this->email,
                'ip' => request()->ip()
            ]);
        } catch (\Exception $e) {
            $this->showError = true;
            $this->errorMessage = 'Xəta baş verdi. Zəhmət olmasa daha sonra cəhd edin.';
            Log::error('Contact form error', [
                'error' => $e->getMessage(),
                'email' => $this->email,
                'ip' => request()->ip()
            ]);
        } finally {
            $this->isLoading = false;
        }
    }

    // public function submitForm(){
    //     dd($this->name, $this->subject);
    // }

    /**
     * Rate limiting yoxlanması
     */
    private function shouldThrottle(): bool
    {
        $key = $this->getRateLimitKey();
        return RateLimiter::tooManyAttempts($key, 3); // 5 dəqiqədə 3 cəhd
    }

    /**
     * Rate limit açarı
     */
    private function getRateLimitKey(): string
    {
        return 'contact_form:' . request()->ip();
    }

    /**
     * Telefon nömrəsini formatla
     */
    private function formatPhoneNumber(string $phone): string
    {
        // 0501234567 -> +994501234567
        if (str_starts_with($phone, '0')) {
            return '+994' . substr($phone, 1);
        }

        // +994501234567 formatında saxla
        return str_starts_with($phone, '+994') ? $phone : '+994' . $phone;
    }

    /**
     * Mövzu mətni
     */
    private function getSubjectText(string $subject): string
    {
        return match ($subject) {
            'course_enrollment' => 'Kursa yazılmaq',
            'other' => 'Digər',
            default => 'Naməlum'
        };
    }

    /**
     * Email bildirişi göndər
     */
    private function sendEmailNotification($contact): void
    {
        try {
            $adminEmail = config('mail.admin_email', '185anonim@gmail.com');

            if ($adminEmail && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                // Queue istifadə etmək daha yaxşıdır
                // Mail::to($adminEmail)->queue(new ContactFormMail($contact));

                // Sadə mail göndər
                Mail::raw($this->buildEmailContent($contact), function ($message) use ($adminEmail, $contact) {
                    $message->to($adminEmail)
                        ->subject('🛡️ Red Team - Yeni Əlaqə: ' . $this->getSubjectText($contact->subject))
                        ->from(config('mail.from.address'), config('mail.from.name'));
                });

                Log::info('Contact notification email sent', ['contact_id' => $contact->id]);
            }
        } catch (\Exception $e) {
            // Mail xətası əsas prosesi dayandırmasın
            Log::warning('Contact notification email failed', [
                'error' => $e->getMessage(),
                'contact_id' => $contact->id ?? null
            ]);
        }
    }

    /**
     * Mail məzmunu
     */
    private function buildEmailContent($contact): string
    {
        return sprintf(
            "
🛡️ RED TEAM TƏLİMİ - YENİ ƏLAQƏ MESAJI

👤 Ad Soyad: %s
📧 E-poçt: %s  
📱 Telefon: %s
📋 Mövzu: %s
💬 Mesaj: %s
📅 Tarix: %s
🌐 IP: %s

Bu mesaj Red Team təlimi saytından avtomatik göndərilib.
Cavab vermək üçün birbaşa müştərinin e-poçtuna yazın: %s
        ",
            $contact->name,
            $contact->email,
            $contact->phone,
            $this->getSubjectText($contact->subject),
            $contact->message ?: 'Boş',
            $contact->created_at->format('d.m.Y H:i'),
            $contact->ip_address,
            $contact->email
        );
    }

    /**
     * Formu sıfırla
     */
    public function resetForm(): void
    {
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->subject = '';
        $this->message = '';
        $this->honeypot = '';
        $this->resetErrorBag();
        $this->resetMessages();
    }

    /**
     * Mesajları sıfırla
     */
    private function resetMessages(): void
    {
        $this->showSuccess = false;
        $this->showError = false;
        $this->errorMessage = '';
    }

    /**
     * Mesaj pəncərəsini bağla
     */
    public function closeMessage(): void
    {
        $this->resetMessages();
    }

    /**
     * Component render
     */
    public function render()
    {
        return view('livewire.contact');
    }
}
