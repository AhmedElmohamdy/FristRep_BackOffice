<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // ─── Branding ─────────────────────────────────────
            $table->string('app_name')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();

            // ─── Contact ──────────────────────────────────────
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();

            // ─── Social Media ─────────────────────────────────
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();

            // ─── About ────────────────────────────────────────
            $table->text('about_us')->nullable();
            $table->string('since_year')->nullable();
            $table->string('about_image')->nullable();
            $table->string('about_video_url')->nullable();

            // ─── SEO ──────────────────────────────────────────
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            // ─── Shipping ─────────────────────────────────────
            $table->decimal('shipping_fee', 10, 2)->default(0);
            $table->decimal('free_shipping_above', 10, 2)->default(50);

            // ─── Payment ──────────────────────────────────────
            $table->string('vodafone_cash_number')->nullable();
            $table->string('vodafone_cash_name')->nullable();

            // ─── Footer ───────────────────────────────────────
            $table->text('footer_text')->nullable();
            $table->string('copyright_text')->nullable();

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
