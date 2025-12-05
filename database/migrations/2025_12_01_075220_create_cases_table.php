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

            // Case basics
            $table->string('case_number')->unique();
            $table->string('title');

            // Foreign keys
            $table->unsignedBigInteger('case_type_id');
            $table->unsignedBigInteger('court_id')->nullable();  // <-- ADDED

            $table->integer('year');
            $table->date('filing_date');
            $table->enum('status', ['pending', 'disposed'])->default('pending');
            $table->enum('isPublic', ['1', '0'])->default('1');

            $table->text('description')->nullable();

            $table->timestamps();

            // FK Constraints
            $table->foreign('case_type_id')
                ->references('id')->on('case_types')
                ->onDelete('cascade');

            $table->foreign('court_id')
                ->references('id')->on('courts')
                ->onDelete('set null');   // If court deleted, case stays (recommended)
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
