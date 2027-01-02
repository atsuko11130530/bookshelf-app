<?php

namespace App\Policies;

use App\Models\ReadingPlan;
use App\Models\User;

class ReadingPlanPolicy
{
    /**
     * 一覧表示の認可
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * 詳細表示の認可（自分の読書計画のみ）
     */
    public function view(User $user, ReadingPlan $readingPlan): bool
    {
        return $user->id === $readingPlan->user_id;
    }

    /**
     * 新規作成の認可
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * 更新・完了の認可（自分の読書計画のみ）
     */
    public function update(User $user, ReadingPlan $readingPlan): bool
    {
        return $user->id === $readingPlan->user_id;
    }

    /**
     * 削除の認可（自分の読書計画のみ）
     */
    public function delete(User $user, ReadingPlan $readingPlan): bool
    {
        return $user->id === $readingPlan->user_id;
    }

    /**
     * 復元の認可
     */
    public function restore(User $user, ReadingPlan $readingPlan): bool
    {
        return $user->id === $readingPlan->user_id;
    }

    /**
     * 完全削除の認可
     */
    public function forceDelete(User $user, ReadingPlan $readingPlan): bool
    {
        return $user->id === $readingPlan->user_id;
    }
}

