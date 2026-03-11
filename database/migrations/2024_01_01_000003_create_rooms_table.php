<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();
            $table->string('number', 20)->unique();
            $table->integer('floor')->default(1);
            $table->text('description')->nullable();
            $table->enum('status', ['available','occupied','cleaning','maintenance','reserved'])->default('available');
            $table->decimal('override_price', 12, 2)->nullable();
            $table->string('image')->nullable();
            $table->json('features')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('rooms'); }
};
