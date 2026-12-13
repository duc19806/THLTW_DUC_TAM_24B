<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admins')) {
            Schema::create('admins', function (Blueprint $table) {
                $table->id();
                $table->string('username', 100)->unique();
                $table->string('password');
                $table->string('full_name', 150);
                $table->string('email', 191)->unique();
                $table->enum('role', ['admin', 'editor', 'sale'])->default('admin');
                $table->tinyInteger('status')->default(1);
                $table->dateTime('last_login')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
