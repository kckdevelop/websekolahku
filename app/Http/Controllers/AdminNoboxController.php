<?php

namespace App\Http\Controllers;

use App\Models\WhatsappSetting;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminNoboxController extends Controller
{
    /**
     * Tampilkan form pengaturan WhatsApp Fonnte.
     */
    public function edit()
    {
        $setting = WhatsappSetting::getSingle();
        return view('admin.nobox.edit', compact('setting'));
    }

    /**
     * Simpan perubahan pengaturan WhatsApp Fonnte.
     */
    public function update(Request $request)
    {
        $request->validate([
            'api_key' => 'required|string',
        ], [
            'api_key.required' => 'Token Fonnte wajib diisi.',
        ]);

        $setting = WhatsappSetting::getSingle();
        $setting->update([
            'api_key'     => trim($request->api_key),
            'otp_via_log' => $request->has('otp_via_log'),
        ]);

        return redirect()->route('admin.nobox.edit')
            ->with('success', 'Pengaturan WhatsApp Fonnte berhasil diperbarui!');
    }

    /**
     * Kirim pesan uji coba WhatsApp.
     */
    public function testSend(Request $request)
    {
        $request->validate([
            'test_phone'   => 'required|string|min:10|max:15',
            'test_message' => 'required|string|max:500',
        ], [
            'test_phone.required'   => 'Nomor telepon tujuan wajib diisi.',
            'test_phone.min'        => 'Nomor telepon minimal 10 digit.',
            'test_message.required' => 'Isi pesan uji coba wajib diisi.',
        ]);

        try {
            $service = new FonnteService();
            $success = $service->sendMessage($request->test_phone, $request->test_message);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => '✅ Pesan uji coba berhasil dikirim! Silakan periksa nomor tujuan.',
                ]);
            }

            $detail = $service->getLastError();
            $msg = 'Gagal mengirim pesan.' . ($detail ? " Alasan dari Fonnte: {$detail}." : '') . ' Pastikan Token Fonnte valid, device WhatsApp terhubung, dan nomor tujuan benar.';

            return response()->json([
                'success' => false,
                'message' => $msg,
            ], 400);

        } catch (\Exception $e) {
            Log::error('AdminNoboxController: testSend exception: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }
}
