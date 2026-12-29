<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Email nội dung đơn đặt đá nhanh gửi đến địa chỉ cửa hàng đã cấu hình. */
class DonHangNhanh extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $orderDetails)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Yêu cầu đặt nước đá mới');
    }

    public function content(): Content
    {
        return new Content(view: 'admin.emails.ThongBaoDonHang');
    }
}
