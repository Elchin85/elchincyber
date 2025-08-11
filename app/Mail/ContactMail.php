<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contactData;

    public function __construct($contactData)
    {
        $this->contactData = $contactData;
    }

    public function build()
    {
        $subject = match($this->contactData['subject']) {
            'course_enrollment' => 'Yeni Kurs Qeydiyyatı Sorğusu',
            'other' => 'Əlaqə Formu Mesajı',
            default => 'Əlaqə Formu Mesajı'
        };

        $emailBody = $this->buildEmailContent();

        return $this->subject($subject)
                    ->html($emailBody);
    }

    private function buildEmailContent()
    {
        $subjectText = match($this->contactData['subject']) {
            'course_enrollment' => '📚 Kursa yazılmaq',
            'other' => '❓ Digər',
            default => $this->contactData['subject']
        };

        $html = "
        <h2>🛡️ Red Team Təlimi - Yeni Əlaqə Mesajı</h2>
        <hr>
        <p><strong>Ad Soyad:</strong> {$this->contactData['name']}</p>
        <p><strong>E-poçt:</strong> <a href='mailto:{$this->contactData['email']}'>{$this->contactData['email']}</a></p>
        <p><strong>Telefon:</strong> <a href='tel:{$this->contactData['phone']}'>{$this->contactData['phone']}</a></p>
        <p><strong>Mövzu:</strong> {$subjectText}</p>
        ";

        if (!empty($this->contactData['message'])) {
            $html .= "<p><strong>Mesaj:</strong></p><p style='background:#f8f9fa;padding:10px;border-left:4px solid #007bff;'>" . nl2br(e($this->contactData['message'])) . "</p>";
        }

        $html .= "<hr><p><small>📅 Göndərilmə tarixi: " . $this->contactData['created_at']->format('d.m.Y H:i') . "</small></p>";

        return $html;
    }
}