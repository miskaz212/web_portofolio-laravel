<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email',
            'message' => 'required|string|max:2000'
        ]);

        // Kirim email ke admin (opsional)
        Mail::raw("Pesan dari: {$data['name']} ({$data['email']})\n\n{$data['message']}", function($msg) use ($data){
            $msg->to('your@email.com')
                ->subject('Kontak dari Portfolio: '.$data['name']);
        });

        // === Kirim ke Telegram ===
        $botToken = env('TELEGRAM_BOT_TOKEN'); // simpan di .env
        $chatId   = env('TELEGRAM_CHAT_ID');   // simpan chat id di .env

        $text = "📩 Pesan Baru dari Portfolio\n\n"
              . "👤 Nama: {$data['name']}\n"
              . "📧 Email: {$data['email']}\n"
              . "💬 Pesan:\n{$data['message']}";

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text'    => $text,
            'parse_mode' => 'HTML'
        ]);

        return back()->with('success','Pesan berhasil terkirim — terima kasih!');
    }
}
