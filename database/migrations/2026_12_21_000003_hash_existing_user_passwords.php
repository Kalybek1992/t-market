<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Перехеширует существующие открытые пароли пользователей.
     * Идемпотентно: уже захэшированные значения не изменяются.
     */
    public function up(): void
    {
        if (!Schema::hasTable('buyer_users')) {
            return;
        }

        DB::table('buyer_users')
            ->orderBy('id')
            ->get(['id', 'password'])
            ->each(function ($row) {
                $password = (string) ($row->password ?? '');
                if ($password === '') {
                    return;
                }

                $info = password_get_info($password);
                $isHashed = ($info['algoName'] ?? 'unknown') !== 'unknown';
                if ($isHashed) {
                    return;
                }

                DB::table('buyer_users')
                    ->where('id', $row->id)
                    ->update(['password' => password_hash($password, PASSWORD_DEFAULT)]);
            });
    }

    public function down(): void
    {
        // Хеши паролей обратно в открытый вид не возвращаем.
    }
};
