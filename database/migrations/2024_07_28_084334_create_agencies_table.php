<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('agencies', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable(false);
            $table->string('user_name', 100)->nullable()->unique();
            $table->string('email', 100)->nullable(false)->unique();
            $table->string('password');
            $table->string('avatar')->nullable();
            $table->enum('role', ['agency'])->default('agency');

            $table->enum('status', ['active', 'inactive'])->default('inactive');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('agencies');
    }
};
