<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->enum('type', ['lost', 'found']);
            $table->text('description')->nullable();
            $table->string('location');
            $table->date('event_date');
            $table->string('image')->nullable();
            $table->enum('status', ['pending', 'approved', 'returned', 'rejected'])->default('pending');
            $table->string('contact_phone')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
