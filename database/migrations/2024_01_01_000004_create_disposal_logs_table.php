<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('disposal_logs', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('medicine_id');
            $table->string('medicine_name')->nullable();
            $table->string('batch_number')->nullable();
            $table->integer('quantity_disposed');
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamp('disposed_at')->useCurrent();
            $table->string('disposed_by')->nullable();
            $table->timestamps();
            $table->index('medicine_id');
            $table->foreign('medicine_id')->references('id')->on('medicines')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('disposal_logs');
    }
};
