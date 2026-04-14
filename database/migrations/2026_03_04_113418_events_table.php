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
        if (!Schema::hasTable("events")) {
            Schema::create('events', function (Blueprint $table) {
                $table->id();
                $table->string('title'); // Event title
                $table->string('description');// description
                $table->string('occasion'); // Wedding, Birthday, Holy Communion, Graduation etc.
                $table->string('location'); // Optional location
                $table->string('cover_image')->nullable(); // Optional cover image path
                //column for whose events is belonging to
                $table->string('event_owner'); // Optional event owner (user email or ID)
                $table->date('event_date'); // Event date
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
