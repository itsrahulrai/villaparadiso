<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('promo_ads')) {
            Schema::create('promo_ads', function (Blueprint $table) {
                $table->id();
                $table->string('badge', 120)->default('SEASONAL OFFER • DIRECT BOOKING');
                $table->string('title', 200);
                $table->string('subtitle', 350)->nullable();
                $table->string('cta_text', 60)->default('Claim Offer');
                $table->string('cta_url', 255)->default('/rooms');
                $table->string('image', 255)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_ads');
    }
};
