<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('company_package_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('company_order_id')->constrained('company_orders')->cascadeOnDelete();
            $table->unsignedBigInteger('job_id')->nullable()->index();
            $table->unsignedBigInteger('actor_id')->nullable(); // user_id người thao tác (HR hoặc Admin)
            $table->enum('hanh_dong', [
                'kich_hoat_goi',
                'dang_tin',
                'mo_khoa_cv',
                'gan_tin_uu_tien',
                'gan_tin_hot',
                'hoan_luot',
            ]);
            $table->string('loai_han_muc', 30)->nullable(); // so_luot | tin_xem_cv | tin_uu_tien | tin_hot
            $table->integer('so_luong_thay_doi')->default(0); // -1 khi trừ lượt, +1 khi hoàn lượt
            $table->string('ghi_chu', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['company_id', 'created_at'], 'idx_company_logs_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_package_logs');
    }
};