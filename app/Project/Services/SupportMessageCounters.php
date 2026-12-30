<?php

namespace App\Project\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SupportMessageCounters
{
    public static function forCustomer(int $userId): int
    {
        if ($userId < 1 || !self::tablesExist()) {
            return 0;
        }

        return (int) DB::table('support_messages as m')
            ->join('support_conversations as c', 'c.id', '=', 'm.conversation_id')
            ->where('c.user_id', $userId)
            ->where('m.sender_type', 'support')
            ->whereNull('m.read_at')
            ->count();
    }

    public static function forOperator(): int
    {
        if (!self::tablesExist()) {
            return 0;
        }

        return (int) DB::table('support_messages')
            ->where('sender_type', 'customer')
            ->whereNull('read_at')
            ->count();
    }

    private static function tablesExist(): bool
    {
        return Schema::hasTable('support_conversations') && Schema::hasTable('support_messages');
    }
}
