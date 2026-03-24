<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        // ✅ HAPUS spasi di akhir URL
        $this->baseUrl = config('services.whatsapp.base_url', 'https://api.fonnte.com/send');
        $this->apiKey = config('services.whatsapp.api_key');
    }

    /**
     * Send OTP via WhatsApp
     */
    // app/Services/WhatsAppService.php

public function sendOTP(string $phoneNumber, string $code): bool
{
    try {
        $formattedPhone = $this->formatPhoneNumber($phoneNumber);
        
        Log::info("📤 Sending WhatsApp OTP to: {$formattedPhone}, Code: {$code}");

        // ✅ Gunakan path D: (sesuai lokasi file cacert.pem kamu)
        $caPath = 'C:/xampp/php/php-8.2.30-nts-Win32-vs16-x64/extras/ssl/cacert.pem';
        
        // Cek apakah file ada sebelum request
        if (!file_exists($caPath)) {
            Log::error("❌ CA bundle not found at: {$caPath}");
            return false;
        }

        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
        ])
        ->withOptions([
            'verify' => $caPath,  // ← Path yang benar
            'timeout' => 30,       // Tambah timeout untuk antisipasi lambat
        ])
        ->post($this->baseUrl, [
            'target' => $formattedPhone,
            'message' => "🔐 *Kode Verifikasi HRIS*\n\nKode OTP Anda: *{$code}*\n\nKode berlaku 10 menit.",
            'countryCode' => '62',
        ]);

        Log::info("📥 Fonnte Response: " . $response->body());

        if ($response->successful()) {
            $data = $response->json();
            if (isset($data['status']) && $data['status'] == true) {
                Log::info("✅ WhatsApp OTP sent successfully to {$formattedPhone}");
                return true;
            }
            Log::error("❌ Fonnte API returned error: " . json_encode($data));
            return false;
        }

        Log::error("❌ HTTP request failed: " . $response->status() . " - " . $response->body());
        return false;
        
    } catch (\Exception $e) {
        Log::error("❌ WhatsApp OTP exception: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine());
        return false;
    }
}

    /**
     * Format phone number to international format
     */
    protected function formatPhoneNumber(string $phone): string
    {
        // Remove non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Replace leading 0 with 62
        if (strpos($phone, '0') === 0) {
            $phone = '62' . substr($phone, 1);
        }

        // If already starts with 62, return as is
        if (strpos($phone, '62') === 0) {
            return $phone;
        }

        // Add 62 if no country code
        return '62' . $phone;
    }
}
