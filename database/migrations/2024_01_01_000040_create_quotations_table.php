<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('rfq_number')->unique();
            $table->string('company_name');
            $table->text('shipping_address')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('menunggu'); // menunggu | diproses | ditawarkan | disetujui | ditolak
            $table->string('sph_number')->nullable();
            $table->date('sph_issued_at')->nullable();
            $table->date('sph_valid_until')->nullable();
            $table->decimal('total_price', 15, 2)->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
