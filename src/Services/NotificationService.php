<?php

namespace SrDev93\LaravelGuardian\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Send Telegram notification
     */
    public function sendTelegram(string $text): bool
    {
        if (!config('guardian.notifications.telegram.enabled')) {
            return false;
        }

        $token = config('guardian.notifications.telegram.bot_token');
        $chatId = config('guardian.notifications.telegram.chat_id');

        if (!$token || !$chatId) {
            return false;
        }

        try {
            Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'Markdown',
            ]);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Send Email notification
     */
    public function sendEmail(string $subject, string $body): bool
    {
        if (!config('guardian.notifications.email.enabled')) {
            return false;
        }

        $to = config('guardian.notifications.email.to');

        try {
            Mail::raw($body, function ($message) use ($subject, $to) {
                $message->to($to)->subject($subject);
            });
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
