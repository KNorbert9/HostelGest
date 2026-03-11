<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->string('phone_alt')->nullable();
            $table->string('nationality')->nullable();
            $table->string('id_type')->nullable(); // passport, cni, etc.
            $table->string('id_number')->nullable();
            $table->date('id_expiry')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->enum('type', ['individual','corporate'])->default('individual');
            $table->string('company_name')->nullable();
            $table->string('company_tax')->nullable();
            $table->decimal('total_spent', 14, 2)->default(0);
            $table->integer('stays_count')->default(0);
            $table->date('last_stay')->nullable();
            $table->enum('status', ['active','blacklisted','vip'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('clients'); }
};
