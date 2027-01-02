<?php

namespace App\Console\Commands;

use App\Enums\ReadingPlanStatus;
use App\Models\ReadingPlan;
use App\Notifications\ReadingPlanReminder;
use Illuminate\Console\Command;

class SendReadingPlanReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reading-plans:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '期限切れ読書計画の自動失効とリマインダー通知を送信する';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $today = today();

        // 処理1: 自動失効（期日を過ぎた進行中を期限切れに更新）
        $expiredCount = ReadingPlan::overdue()->update([
            'status' => ReadingPlanStatus::Expired,
        ]);

        // 処理2: リマインダー通知（3日前・当日・3日後）
        $targets = [
            'three_days_before' => [
                'date' => $today->copy()->addDays(3),
                'status' => ReadingPlanStatus::InProgress,
            ],
            'on_due_date' => [
                'date' => $today,
                'status' => ReadingPlanStatus::InProgress,
            ],
            'three_days_after' => [
                'date' => $today->copy()->subDays(3),
                'status' => ReadingPlanStatus::Expired,
            ],
        ];

        $notifiedCount = 0;

        foreach ($targets as $timing => $condition) {
            $plans = ReadingPlan::with(['user', 'book'])
                ->ofStatus($condition['status'])
                ->whereDate('target_date', $condition['date'])
                ->get();

            foreach ($plans as $plan) {
                $plan->user->notify(new ReadingPlanReminder($plan, $timing));
                $notifiedCount++;
            }
        }

        $this->info("期限切れ更新: {$expiredCount}件 / リマインダー送信: {$notifiedCount}件");

        return self::SUCCESS;
    }
}
