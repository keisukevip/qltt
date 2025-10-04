<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;

class NewCenterRegistrationNotification extends Notification
{
    use Queueable;

    protected $centerName;
    protected $centerCode;

    /**
     * Create a new notification instance.
     */
    public function __construct($centerName, $centerCode)
    {
        $this->centerName = $centerName;
        $this->centerCode = $centerCode;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Yêu cầu đăng ký trung tâm mới',
            'body' => "Trung tâm {$this->centerName} ({$this->centerCode}) đã đăng ký tài khoản và đang chờ duyệt.",
            'icon' => 'heroicon-o-building-office-2',
            'color' => 'warning',
        ];
    }
}
