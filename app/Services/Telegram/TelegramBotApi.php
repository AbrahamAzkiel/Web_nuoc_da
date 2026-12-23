<?php

namespace App\Services\Telegram;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Gửi thông báo văn bản đến Telegram Bot, dùng cho ghi log/sự kiện hệ thống. */
class TelegramBotApi
{
    public const HOST = 'https://api.telegram.org/bot';

    public static function sendMessage(string $token, int $chatId, string $text): bool
    {
        $token = trim($token);

        if ($token === '' || $chatId === 0) {
            return false;
        }

        $text = (str($text))
            ->replace("<", "&lt")
            ->replace(">", "&gt")
            ->replace("&", "&amp")
            ->rtrim(" [] [] \n")
            ->limit(1000)
            ->toString();

        try {
            $response = Http::get(self::HOST . $token . '/sendMessage', [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ])->throw()->json();

            return $response['ok'] ?? false;
        } catch (Throwable $e) {
            Log::channel('single')->error('Failed to send Telegram message.', [
                'exception' => $e::class,
            ]);

            return false;
        }

    }
}
