<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')
            || !Schema::hasColumn('orders', 'seller_status')
            || !Schema::hasColumn('orders', 'status')) {
            return;
        }

        DB::transaction(function (): void {
            // Canonical status IDs now match the seller workflow:
            // 0 processing, 1 processed, 2 paid, 3 transit, 4 pickup, 5 issued, 6 cancelled.
            // Keep seller_status as the source when it has a recorded stage. For older orders
            // without one, translate the previous buyer status values into the new sequence.
            DB::table('orders')->update([
                'status' => DB::raw("CASE
                    WHEN seller_status BETWEEN 1 AND 6 THEN seller_status
                    WHEN status = 1 THEN 2
                    WHEN status = 2 THEN 3
                    WHEN status = 3 THEN 4
                    WHEN status = 4 THEN 6
                    WHEN status = 5 THEN 5
                    ELSE status
                END"),
            ]);

            if (Schema::hasTable('order_status_history')) {
                DB::table('order_status_history')->update([
                    'status' => DB::raw("CASE status
                        WHEN 1 THEN 2
                        WHEN 2 THEN 3
                        WHEN 3 THEN 4
                        WHEN 4 THEN 6
                        WHEN 5 THEN 5
                        ELSE status
                    END"),
                ]);
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('orders')
            || !Schema::hasColumn('orders', 'seller_status')
            || !Schema::hasColumn('orders', 'status')) {
            return;
        }

        DB::transaction(function (): void {
            DB::table('orders')->update([
                'status' => DB::raw("CASE
                    WHEN seller_status = 1 THEN 0
                    WHEN seller_status = 2 THEN 1
                    WHEN seller_status = 3 THEN 2
                    WHEN seller_status = 4 THEN 3
                    WHEN seller_status = 5 THEN 5
                    WHEN seller_status = 6 THEN 4
                    WHEN status = 2 THEN 1
                    WHEN status = 3 THEN 2
                    WHEN status = 4 THEN 3
                    WHEN status = 6 THEN 4
                    ELSE status
                END"),
            ]);

            if (Schema::hasTable('order_status_history')) {
                DB::table('order_status_history')->update([
                    'status' => DB::raw("CASE status
                        WHEN 1 THEN 0
                        WHEN 2 THEN 1
                        WHEN 3 THEN 2
                        WHEN 4 THEN 3
                        WHEN 6 THEN 4
                        ELSE status
                    END"),
                ]);
            }
        });
    }
};
