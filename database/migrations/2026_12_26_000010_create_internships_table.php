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
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('location')->nullable();
            $table->string('work_mode')->default('onsite')->index();
            $table->string('duration')->nullable();
            $table->date('deadline')->nullable();
            $table->string('apply_url')->nullable();
            $table->string('apply_email')->nullable();
            $table->string('status')->default('open')->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['status', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};
