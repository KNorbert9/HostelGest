<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->integer('capacity')->default(4);
            $table->enum('zone', ['restaurant','bar','terrasse','salon_prive'])->default('restaurant');
            $table->enum('status', ['available','occupied','reserved','cleaning'])->default('available');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('restaurant_tables'); }
};
