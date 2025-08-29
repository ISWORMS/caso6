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
        Schema::create('ingredients', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->date('expiration_date');
            $table->string('categories');
            $table->string('unit_measurement');
            $table->integer('amount');

            $table->integer('raw_material_id')->unsigned();
            $table->foreign('raw_material_id')
                  ->references('id')
                  ->on('raw_materials')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->integer('supplier_id')->unsigned();
            $table->foreign('supplier_id')
                  ->references('id')
                  ->on('suppliers')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
