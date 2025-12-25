<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('listing_photos', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedBigInteger('listing_id');

            $table->string('file_path', 255);
            $table->boolean('is_main')->default(false);
            $table->integer('sort_order')->default(0);

            $table->foreign('listing_id')
                ->references('id')
                ->on('listings')
                ->cascadeOnDelete();

            $table->index(['listing_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_photos');
    }
};
