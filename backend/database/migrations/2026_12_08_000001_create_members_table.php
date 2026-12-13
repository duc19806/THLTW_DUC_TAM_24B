<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('members')) {
            Schema::create('members', function (Blueprint $table) {
                $table->id();
                $table->string('full_name', 150);
                $table->string('email', 191)->unique();
                $table->string('password');
                $table->string('phone', 20)->nullable();
                $table->string('address', 255)->nullable();
                $table->string('avatar', 255)->nullable();
                $table->tinyInteger('status')->default(1);
                $table->string('reset_token')->nullable();
                $table->dateTime('reset_expires')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
