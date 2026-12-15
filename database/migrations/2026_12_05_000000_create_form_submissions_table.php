<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_submissions', function (Blueprint $table): void {
            $table->id();
            $table->string('form_type', 40)->index();
            $table->string('recipient_email');
            $table->string('name', 120);
            $table->string('email')->index();
            $table->string('phone', 30)->nullable();
            $table->string('subject', 180)->nullable();
            $table->string('enrollment_number', 60)->nullable();
            $table->string('batch', 60)->nullable();
            $table->unsignedSmallInteger('year_of_leaving')->nullable();
            $table->text('designation')->nullable();
            $table->text('address')->nullable();
            $table->text('message')->nullable();
            $table->json('payload');
            $table->string('mail_status', 30)->default('pending')->index();
            $table->text('mail_error')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('emailed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_submissions');
    }
};
