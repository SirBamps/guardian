<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('type')->nullable();
            $table->string('batch_number')->unique();
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->date('expiry_date');
            $table->string('manufacturer')->nullable();
            $table->string('store_number')->nullable();
            $table->string('shelf_number')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->string('resolved_by')->nullable();
            $table->timestamp('resolved_date')->nullable();
            $table->string('resolve_reason')->nullable();
            $table->text('resolve_notes')->nullable();
            $table->unsignedBigInteger('resolved_user_id')->nullable();
            $table->timestamp('date_added')->useCurrent();
            $table->timestamps();
            $table->index('expiry_date');
            $table->index('is_resolved');
            $table->foreign('resolved_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('medicines');
    }
};
