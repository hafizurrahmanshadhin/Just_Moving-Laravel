<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unsignedBigInteger('agency_id')->nullable();

            $table->unsignedBigInteger('property_type_id');
            $table->foreign('property_type_id')->references('id')->on('property_types')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unsignedBigInteger('garden_type_id')->nullable();
            $table->foreign('garden_type_id')->references('id')->on('garden_types')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->string('property_name')->nullable(false);
            $table->string('property_number')->unique();
            $table->string('property_location')->nullable(false);
            $table->decimal('price', 10)->nullable(false);
            $table->integer('bedroom');
            $table->integer('bathroom');
            $table->string('car_space');
            $table->integer('property_size');
            $table->string('construction_status');
            $table->string('sale_method');
            $table->string('keywords');
            $table->text('overview')->nullable();
            $table->boolean('is_wild_card_property')->default(false);
            $table->boolean('is_sold')->default(false);
            $table->boolean('is_scheduled')->default(false);
            $table->integer('bids_count')->default(0);

            $table->integer('garden_size')->nullable();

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
        Schema::dropIfExists('properties');
    }
};
