<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('phone', 9);
            $table->date('event_date')->nullable();
            $table->string('event_type', 40);
            $table->string('package', 60);
            $table->string('location', 120)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('nueva')->index();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_requests');
    }
};
