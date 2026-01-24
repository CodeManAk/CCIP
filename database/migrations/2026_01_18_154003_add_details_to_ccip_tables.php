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
    Schema::table('cases', function (Blueprint $table) {
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Link Case to Client
      });

    Schema::table('judgments', function (Blueprint $table) {
    if (!Schema::hasColumn('judgments', 'judgment_pdf')) {
        $table->string('judgment_pdf')->nullable();
    }
    if (!Schema::hasColumn('judgments', 'summary')) {
        $table->text('summary')->nullable();
    }
    if (!Schema::hasColumn('judgments', 'delivery_date')) {
        $table->date('delivery_date')->nullable();
    }
});



    Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // Notify specific client
        $table->string('message');
        $table->boolean('is_read')->default(false);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ccip_tables', function (Blueprint $table) {
            //
        });
    }
};
