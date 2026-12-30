<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('buyer_users', 'account_type')) {
            Schema::table('buyer_users', function (Blueprint $table) {
                $table->string('account_type', 20)->default('buyer')->after('phone')->index();
            });
        }

        DB::table('buyer_users')
            ->whereIn('id', DB::table('user_shop')->select('user_id'))
            ->update(['account_type' => 'seller']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('buyer_users', 'account_type')) {
            Schema::table('buyer_users', function (Blueprint $table) {
                $table->dropIndex(['account_type']);
                $table->dropColumn('account_type');
            });
        }
    }
};
