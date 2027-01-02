<?php

namespace App\Models;

use App\Enums\ReadingPlanStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'target_date',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'target_date' => 'date',
        'status' => ReadingPlanStatus::class,
        'completed_at' => 'datetime',
    ];

    /**
     * この読書計画を作成したユーザー
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * この読書計画の対象となる書籍
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * 指定した状態で絞り込むスコープ
     */
    public function scopeOfStatus(Builder $query, ReadingPlanStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * 期日を過ぎた「進行中」の計画を絞り込むスコープ（日次バッチの自動失効用）
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', ReadingPlanStatus::InProgress)
            ->whereDate('target_date', '<', today());
    }
}
