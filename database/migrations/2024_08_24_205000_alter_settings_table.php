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
        Schema::table('settings', function (Blueprint $table) {
            $table->integer('freeship_price')->default(0);
            $table->integer('cod')->default(0);
            $table->tinyInteger('default_payment_type')->nullable();
            $table->string('payment_image')->nullable();
            $table->json('payment_detail')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('freeship_price');
            $table->dropColumn('cod');
            $table->dropColumn('default_payment_type');
            $table->dropColumn('payment_image');
            $table->dropColumn('payment_detail');
        });
    }
};
