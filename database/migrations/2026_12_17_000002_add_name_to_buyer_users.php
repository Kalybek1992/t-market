<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('buyer_users', 'name')) {
            Schema::table('buyer_users', function (Blueprint $table) {
                $table->string('name', 120)->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('buyer_users', 'name')) {
            Schema::table('buyer_users', function (Blueprint $table) {
                $table->dropColumn('name');
            });
        }
    }
};
