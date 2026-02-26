<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('medicine_id');
            $table->enum('alert_type', ['critical', 'warning', 'expired']);
            $table->enum('priority', ['high', 'medium', 'low']);
            $table->enum('status', ['active', 'snoozed', 'resolved', 'priority_flagged'])->default('active');
            $table->integer('days_until_expiry')->nullable();
            $table->timestamp('snooze_until')->nullable();
            $table->text('snooze_reason')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->string('processed_by')->nullable();
            $table->timestamps();
            $table->index('status');
            $table->index('alert_type');
            $table->index('medicine_id');
            $table->foreign('medicine_id')->references('id')->on('medicines')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('alerts');
    }
};
