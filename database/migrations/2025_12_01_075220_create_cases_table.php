<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('case_number');
            $table->string('title');
            $table->unsignedBigInteger('case_type_id');
            $table->integer('year');
            $table->date('filing_date');
            $table->enum('status', ['pending', 'disposed']);
            $table->text('description')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('case_type_id')->references('id')->on('case_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
