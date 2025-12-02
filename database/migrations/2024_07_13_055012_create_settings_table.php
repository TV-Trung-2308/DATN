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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('logo');
            $table->json('header_links')->nullable();
            $table->string('description')->nullable();
            $table->json('social_networks')->nullable();
            $table->json('services')->nullable();
            $table->json('comments')->nullable();
            $table->string('first_footer_label')->nullable();
            $table->json('first_footer_links')->nullable();
            $table->string('second_footer_label')->nullable();
            $table->json('second_footer_links')->nullable();
            $table->string('contact_label')->nullable();
            $table->json('contact_links')->nullable();
            $table->string('footer_copyright')->nullable();
            $table->json('footer_payment_services')->nullable();
            $table->json('footer_links')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
