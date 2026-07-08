<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send OTP Code via WhatsApp
     */
    public static function sendOTP($phone, $otp)
    {
        $enabled = config('services.whatsapp.enabled', false);
        if (!$enabled) {
            return true;
        }

        $mode = config('services.whatsapp.mode', 'mock');
        $message = "Kode OTP Anda untuk masuk ke OrmawaWave adalah: *{$otp}*.\n\nKode ini berlaku selama 5 menit. JANGAN bagikan kode ini kepada siapa pun.";

        // Normalize phone number to international format (e.g. 08... -> 628...)
        $formattedPhone = self::formatPhoneNumber($phone);

        if ($mode === 'fonnte') {
            $token = config('services.whatsapp.token');
            try {
                $response = Http::withHeaders([
                    'Authorization' => $token
                ])->asForm()->post('https://api.fonnte.com/send', [
                    'target' => $formattedPhone,
                    'message' => $message,
                ]);

                Log::info("Fonnte WA OTP Response for {$formattedPhone}: " . $response->body());
                return $response->successful();
            } catch (\Exception $e) {
                Log::error("Fonnte WA OTP Error for {$formattedPhone}: " . $e->getMessage());
                return false;
            }
        }

        // Mock mode fallback
        Log::info("MOCK WA OTP Sent to {$formattedPhone} [Original: {$phone}]: {$message}");
        return true;
    }

    /**
     * Format Indonesian phone numbers to 628... standard
     */
    private static function formatPhoneNumber($phone)
    {
        // Remove non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Convert leading 0 to 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }
}
