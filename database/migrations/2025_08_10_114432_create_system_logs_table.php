<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // login, system, error
            $table->string('level')->default('info'); // info, warning, error, critical
            $table->string('message');
            $table->json('data')->nullable(); // əlavə məlumatlar
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('admin_user')->nullable(); // admin adı
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('system_logs');
    }
};