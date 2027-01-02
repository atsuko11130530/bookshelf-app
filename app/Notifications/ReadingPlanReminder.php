<?php

namespace App\Notifications;

use App\Models\ReadingPlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReadingPlanReminder extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public ReadingPlan $readingPlan,
        public string $timing
    ) {}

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
        $bookTitle = $this->readingPlan->book->title;
        $targetDate = $this->readingPlan->target_date->format('Y-m-d');

        [$title, $body] = match ($this->timing) {
            'three_days_before' => [
                '読書計画の期日が近づいています',
                "「{$bookTitle}」の期日まであと3日です。",
            ],
            'on_due_date' => [
                '本日は読書計画の期日です',
                "「{$bookTitle}」の期日当日です。",
            ],
            'three_days_after' => [
                '読書計画の期日を過ぎています',
                "「{$bookTitle}」の期日から3日が経過しました。",
            ],
            default => [
                '読書計画のリマインダー',
                "「{$bookTitle}」の期日は {$targetDate} です。",
            ],
        };
        
        return [
            'reading_plan_id' => $this->readingPlan->id,
            'book_id' => $this->readingPlan->book_id,
            'timing' => $this->timing,
            'title' => $title,
            'body' => $body,
            'target_date' => $targetDate,
        ];
    }
}
