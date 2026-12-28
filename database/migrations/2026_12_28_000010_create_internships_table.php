<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('partners')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('location');
            $table->string('study_program')->nullable();
            $table->string('duration')->nullable();
            $table->unsignedInteger('quota')->default(1);
            $table->longText('description');
            $table->json('requirements')->nullable();
            $table->json('benefits')->nullable();
            $table->date('deadline');
            $table->string('status')->default('Dibuka');
            $table->string('contact_email')->nullable();
            $table->string('apply_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['status', 'deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};
