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
            $table->string('api_token', 80)->nullable();
            $table->string('case_number')->required()->unique();
            $table->string('title')->required();
            $table->unsignedBigInteger('case_type_id')->required()->foreign()->references('id')->on('case_types');
            $table->integer('year')->required();
            $table->date('filing_date')->required();
            $table->enum('status', ['pending', 'disposed'])->default('pending');
            $table->enum('isPublic', ['1', '0'])->default('1');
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
