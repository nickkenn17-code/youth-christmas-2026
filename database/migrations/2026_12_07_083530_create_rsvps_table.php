<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 100);
            $table->string('whatsapp', 25);
            $table->enum('attendance', ['yes', 'maybe'])->default('yes');
            $table->unsignedTinyInteger('guest_count')->default(0);
            $table->timestamps();

            // Quick lookups for the ministry team when exporting the guest list.
            $table->index('attendance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
