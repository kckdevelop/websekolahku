<?php

namespace App\Services;

use App\Models\WhatsappSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * FonnteService — Kirim WhatsApp via Fonnte (api.fonnte.com)
 *
 * Endpoint: POST https://api.fonnte.com/send
 * Header  : Authorization: <token>
 *
 * Token diambil dari tabel whatsapp_settings (kolom api_key) atau .env (FONNTE_TOKEN).
 */
class FonnteService
{
    protected const API_URL = 'https://api.fonnte.com/send';

    protected string $token = '';
    protected bool   $otpViaLog = false;
    protected string $lastError = '';

    public function __construct()
    {
        try {
            $setting = WhatsappSetting::getSingle();
            $this->token     = trim($setting->api_key ?? '');
            $this->otpViaLog = (bool) ($setting->otp_via_log ?? false);
        } catch (\Throwable $e) {
            $this->token     = trim((string) env('FONNTE_TOKEN', ''));
            $this->otpViaLog = false;
        }

        if (empty($this->token) && !empty(env('FONNTE_TOKEN'))) {
            $this->token = trim((string) env('FONNTE_TOKEN'));
        }

        // Hapus prefix 'Bearer ' jika admin tidak sengaja menyalinnya bersama token
        $this->token = preg_replace('/^Bearer\s+/i', '', $this->token);
    }

    /**
     * Ambil pesan error terakhir (untuk debugging / notifikasi).
     */
    public function getLastError(): string
    {
        return $this->lastError;
    }

    /**
     * Format nomor WA ke format internasional (62xxx).
     */
    public static function formatNomor(string $no): string
    {
        $no = preg_replace('/\D/', '', $no);
        if (str_starts_with($no, '620')) {
            $no = '62' . substr($no, 3);
        } elseif (str_starts_with($no, '0')) {
            $no = '62' . substr($no, 1);
        } elseif (!str_starts_with($no, '62')) {
            $no = '62' . $no;
        }
        return $no;
    }

    /**
     * Generate OTP 6 digit angka.
     */
    public static function generateOTP(): string
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Kirim OTP via WhatsApp.
     */
    public function sendOTP(string $noWa, string $otp): bool
    {
        if ($this->otpViaLog) {
            Log::info("FonnteService [DEV MODE]: OTP for {$noWa} is {$otp}");
            return true;
        }

        if (empty($this->token)) {
            $this->lastError = 'Token Fonnte belum dikonfigurasi di Pengaturan WhatsApp atau file .env.';
            Log::warning('FonnteService: ' . $this->lastError);
            return false;
        }

        $noWa    = self::formatNomor($noWa);
        $message = "🔐 *Kode OTP SPMB SMK Muhammadiyah 1 Bantul*\n\n"
                 . "Kode verifikasi Anda: *{$otp}*\n\n"
                 . "⏱ Kode berlaku selama *5 menit*.\n"
                 . "Jangan bagikan kode ini kepada siapapun.";

        return $this->sendMessage($noWa, $message);
    }

    /**
     * Kirim pesan WhatsApp via Fonnte API.
     *
     * @param string $noWa    Nomor tujuan (format 62xxx atau 08xxx)
     * @param string $message Isi pesan teks
     */
    public function sendMessage(string $noWa, string $message): bool
    {
        $noWa = self::formatNomor($noWa);

        if (empty($this->token)) {
            $this->lastError = 'Token Fonnte belum dikonfigurasi di Pengaturan WhatsApp atau file .env.';
            Log::warning('FonnteService: ' . $this->lastError);
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])
            ->timeout(15)
            ->asForm()
            ->post(self::API_URL, [
                'target'      => $noWa,
                'message'     => $message,
                'countryCode' => '62',
            ]);

            $status = $response->status();
            $body   = $response->json();

            Log::info('FonnteService: Kirim pesan', [
                'to'     => $noWa,
                'status' => $status,
                'body'   => $response->body(),
                'token'  => substr($this->token, 0, 8) . '...',
            ]);

            // Fonnte mengembalikan {"status":true} jika berhasil
            if ($response->successful() && !empty($body['status']) && ($body['status'] === true || $body['status'] === 'true')) {
                return true;
            }

            $reason = $body['reason'] ?? ($body['detail'] ?? ($body['message'] ?? $response->body()));
            $this->lastError = is_string($reason) ? $reason : json_encode($reason);

            Log::error('FonnteService: Kirim pesan gagal', [
                'status' => $status,
                'reason' => $this->lastError,
                'body'   => $response->body(),
            ]);
            return false;

        } catch (\Throwable $e) {
            $this->lastError = $e->getMessage();
            Log::error('FonnteService: Exception: ' . $e->getMessage());
            return false;
        }
    }
}
