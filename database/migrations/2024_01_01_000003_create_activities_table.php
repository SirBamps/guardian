<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->string('user_role')->nullable();
            $table->string('user_email')->nullable();
            $table->text('description');
            $table->enum('visibility', ['all', 'admin-only'])->default('all');
            $table->timestamp('timestamp')->useCurrent();
            $table->timestamps();
            $table->index('user_id');
            $table->index('timestamp');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('activities');
    }
};
