<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Categories ───────────────────────────
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_str')->nullable()->after('name');
            $table->text('description_str')->nullable()->after('description');
        });

        DB::table('categories')->get()->each(function ($row) {
            $name = json_decode($row->name, true);
            $desc = json_decode($row->description, true);
            DB::table('categories')->where('id', $row->id)->update([
                'name_str'        => is_array($name) ? ($name['en'] ?? $row->name) : $row->name,
                'description_str' => is_array($desc) ? ($desc['en'] ?? $row->description) : $row->description,
            ]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name', 'description']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->renameColumn('name_str', 'name');
            $table->renameColumn('description_str', 'description');
        });

        // ─── Products ─────────────────────────────
        Schema::table('products', function (Blueprint $table) {
            $table->string('name_str')->nullable()->after('name');
            $table->text('description_str')->nullable()->after('description');
        });

        DB::table('products')->get()->each(function ($row) {
            $name = json_decode($row->name, true);
            $desc = json_decode($row->description, true);
            DB::table('products')->where('id', $row->id)->update([
                'name_str'        => is_array($name) ? ($name['en'] ?? $row->name) : $row->name,
                'description_str' => is_array($desc) ? ($desc['en'] ?? $row->description) : $row->description,
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name', 'description']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('name_str', 'name');
            $table->renameColumn('description_str', 'description');
        });

        // ─── Sliders ──────────────────────────────
        Schema::table('sliders', function (Blueprint $table) {
            $table->string('title_str')->nullable()->after('title');
            $table->string('subtitle_str')->nullable()->after('subtitle');
            $table->string('button_text_str')->nullable()->after('button_text');
        });

        DB::table('sliders')->get()->each(function ($row) {
            $title      = json_decode($row->title, true);
            $subtitle   = json_decode($row->subtitle, true);
            $buttonText = json_decode($row->button_text, true);
            DB::table('sliders')->where('id', $row->id)->update([
                'title_str'       => is_array($title)      ? ($title['en']      ?? $row->title)       : $row->title,
                'subtitle_str'    => is_array($subtitle)   ? ($subtitle['en']   ?? $row->subtitle)    : $row->subtitle,
                'button_text_str' => is_array($buttonText) ? ($buttonText['en'] ?? $row->button_text) : $row->button_text,
            ]);
        });

        Schema::table('sliders', function (Blueprint $table) {
            $table->dropColumn(['title', 'subtitle', 'button_text']);
        });

        Schema::table('sliders', function (Blueprint $table) {
            $table->renameColumn('title_str', 'title');
            $table->renameColumn('subtitle_str', 'subtitle');
            $table->renameColumn('button_text_str', 'button_text');
        });

        // ─── About Us ─────────────────────────────
        Schema::table('about_us', function (Blueprint $table) {
            $table->string('title_str')->nullable()->after('title');
            $table->text('description_str')->nullable()->after('description');
        });

        DB::table('about_us')->get()->each(function ($row) {
            $title = json_decode($row->title, true);
            $desc  = json_decode($row->description, true);
            DB::table('about_us')->where('id', $row->id)->update([
                'title_str'       => is_array($title) ? ($title['en'] ?? $row->title)       : $row->title,
                'description_str' => is_array($desc)  ? ($desc['en']  ?? $row->description) : $row->description,
            ]);
        });

        Schema::table('about_us', function (Blueprint $table) {
            $table->dropColumn(['title', 'description']);
        });

        Schema::table('about_us', function (Blueprint $table) {
            $table->renameColumn('title_str', 'title');
            $table->renameColumn('description_str', 'description');
        });
    }

    public function down(): void
    {
        // reverse is the JSON migration — already exists
    }
};
