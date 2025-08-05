<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('filters', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->json('garden_type_id')->nullable();

            $table->string('sale_method')->nullable()->comment('Buy_Property, Rent_Property');
            $table->string('location')->nullable();
            $table->decimal('price_from', 15)->nullable();
            $table->decimal('price_to', 15)->nullable();
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('property_size_from')->nullable();
            $table->integer('property_size_to')->nullable();
            $table->integer('garden_size_from')->nullable();
            $table->integer('garden_size_to')->nullable();

            $table->json('amenities')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('filters');
    }
};
