<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_reminder_deliveries', function (Blueprint $table) {
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 32);
            $table->date('due_date');
            $table->primary(['application_id', 'user_id', 'kind', 'due_date'], 'internship_reminder_delivery_pk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_reminder_deliveries');
    }
};
