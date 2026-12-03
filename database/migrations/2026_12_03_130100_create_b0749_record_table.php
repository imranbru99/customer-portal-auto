<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0749_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_card');
            $table->string('plate_no');
            $table->date('due_on')->nullable();
            $table->string('channel_name');
            $table->string('handler_name');
            $table->string('external_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0749_record');
    }
};
