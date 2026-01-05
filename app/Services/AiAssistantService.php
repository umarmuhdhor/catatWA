<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

class AiAssistantService
{
    public function dailySummary(User $user): string
    {
        $today = Carbon::now()->toDateString();

        $tasks = $user->tasks()
            ->whereDate('created_at', $today)
            ->count();

        $expensesSum = $user->expenses()
            ->whereDate('spent_on', $today)
            ->sum('amount');

        return "📌 Ringkasan hari ini:\n"
            . "- Tugas dibuat: {$tasks}\n"
            . "- Pengeluaran: Rp" . number_format((int)$expensesSum, 0, ',', '.');
    }

    public function weeklySummary(User $user): string
    {
        $start = Carbon::now()->startOfWeek();
        $end = Carbon::now()->endOfWeek();

        $tasks = $user->tasks()
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $expensesSum = $user->expenses()
            ->whereBetween('spent_on', [$start->toDateString(), $end->toDateString()])
            ->sum('amount');

        return "📅 Ringkasan minggu ini:\n"
            . "- Tugas dibuat: {$tasks}\n"
            . "- Pengeluaran: Rp" . number_format((int)$expensesSum, 0, ',', '.');
    }
}
