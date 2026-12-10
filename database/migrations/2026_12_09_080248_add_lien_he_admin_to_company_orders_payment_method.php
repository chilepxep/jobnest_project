<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE `company_orders`
            MODIFY `phuong_thuc_thanh_toan`
            ENUM('chuyen_khoan', 'vi_dien_tu', 'the_tin_dung', 'lien_he_admin')
            CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE `company_orders`
            MODIFY `phuong_thuc_thanh_toan`
            ENUM('chuyen_khoan', 'vi_dien_tu', 'the_tin_dung')
            CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
        ");
    }
};