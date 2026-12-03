<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0814_record', function (Blueprint $table) {
            $table->id();
            $table->string('order_no');
            $table->string('account_name');
            $table->string('channel_name');
            $table->string('handler_name');
            $table->string('external_ref');
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0814_record');
    }
};
