<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('location');
            $table->date('event_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('ticket_price', 10, 2);
            $table->unsignedInteger('total_tickets');
            $table->unsignedInteger('available_tickets');
            $table->string('cover_image')->nullable();
            $table->enum('status', ['draft', 'published', 'cancelled'])->default('draft')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
