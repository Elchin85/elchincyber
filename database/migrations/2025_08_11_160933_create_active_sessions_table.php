<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('active_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->string('ip_address');
            $table->string('user_agent')->nullable();
            $table->string('current_page')->nullable();
            $table->timestamp('last_activity');
            $table->timestamps();
            
            // Index-lər performance üçün
            $table->index(['session_id', 'last_activity']);
            $table->index('last_activity');
        });
    }

    public function down()
    {
        Schema::dropIfExists('active_sessions');
    }
};