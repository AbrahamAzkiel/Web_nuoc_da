<?php

namespace Tests\Unit;

use App\Services\Telegram\TelegramBotApi;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\TestCase;

class TelegramBotApiTest extends TestCase
{
    public function test_it_skips_sending_when_the_token_or_chat_id_is_missing(): void
    {
        Http::fake();

        $this->assertFalse(TelegramBotApi::sendMessage('', 123, 'test'));
        $this->assertFalse(TelegramBotApi::sendMessage('token', 0, 'test'));

        Http::assertNothingSent();
    }

    public function test_telegram_failures_are_logged_without_reporting_again(): void
    {
        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => false], 500),
        ]);

        $channel = Mockery::mock();
        $channel->shouldReceive('error')->once()->with(
            'Failed to send Telegram message.',
            ['exception' => \Illuminate\Http\Client\RequestException::class],
        );

        Log::shouldReceive('channel')->once()->with('single')->andReturn($channel);

        $this->assertFalse(TelegramBotApi::sendMessage('test-token', 123, 'test'));
    }
}
