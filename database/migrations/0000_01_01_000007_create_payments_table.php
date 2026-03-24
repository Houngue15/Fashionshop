<?php
// 2024_01_01_000006_create_payments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('reference')->unique();
            $table->string('external_reference')->nullable();
            $table->enum('network', ['mtn','moov','celtiis'])->default('mtn');
            $table->string('phone_number');
            $table->decimal('amount', 10, 2);
            $table->string('currency')->default('XOF');
            $table->enum('status', ['pending','processing','successful','failed','cancelled'])->default('pending');
            $table->json('api_response')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('payments'); }
};
