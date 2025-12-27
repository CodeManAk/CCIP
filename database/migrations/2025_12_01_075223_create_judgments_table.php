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
    Schema::create('judgments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('case_id');
        $table->date('judgment_date');
        $table->string('title');
        $table->longText('summary');
        $table->string('document')->nullable();
        $table->timestamps();

        $table->foreign('case_id')
              ->references('id')->on('cases')
              ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('judgments');
    }
};
