<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('buyer_users', 'support_operator')) {
            Schema::table('buyer_users', function (Blueprint $table) {
                $table->boolean('support_operator')->default(false)->after('account_type');
            });
        }

        if (!Schema::hasTable('support_conversations')) {
            Schema::create('support_conversations', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('user_id')->index();
                $table->string('topic', 32)->default('other');
                $table->string('subject', 160)->nullable();
                $table->string('status', 20)->default('open')->index();
                $table->unsignedInteger('context_order_id')->nullable();
                $table->unsignedInteger('context_product_id')->nullable();
                $table->dateTime('last_message_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('support_messages')) {
            Schema::create('support_messages', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('conversation_id')->index();
                $table->unsignedInteger('user_id')->nullable()->index();
                $table->string('sender_type', 20)->default('customer')->index();
                $table->unsignedInteger('reply_to_id')->nullable()->index();
                $table->text('body')->nullable();
                $table->string('attachment_path', 512)->nullable();
                $table->string('attachment_name', 255)->nullable();
                $table->string('attachment_mime', 120)->nullable();
                $table->unsignedInteger('attachment_size')->nullable();
                $table->dateTime('read_at')->nullable()->index();
                $table->timestamps();
            });
        }

        // The seeded official T-MARKET account also handles support replies.
        if (Schema::hasTable('user_shop')) {
            $operatorIds = DB::table('user_shop')
                ->where('shop_name', 'T-MARKET Официальный')
                ->pluck('user_id')
                ->filter()
                ->map(static fn ($id) => (int) $id)
                ->all();
            if ($operatorIds) {
                DB::table('buyer_users')->whereIn('id', $operatorIds)->update(['support_operator' => true]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('support_messages');
        Schema::dropIfExists('support_conversations');
        if (Schema::hasColumn('buyer_users', 'support_operator')) {
            Schema::table('buyer_users', function (Blueprint $table) {
                $table->dropColumn('support_operator');
            });
        }
    }
};
