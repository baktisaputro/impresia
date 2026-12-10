<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Model data PRD §5. Semua tabel konten punya is_visible + sort_order bila relevan.
 * Hanya tipe kolom umum agar jalan di SQLite (dev) dan MySQL/MariaDB (produksi).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('editor')->after('password');
            // Kolom 2FA aplikasi autentikator Filament (PRD: two_factor_secret).
            $t->text('app_authentication_secret')->nullable();
            $t->text('app_authentication_recovery_codes')->nullable();
        });

        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->string('type', 10); // image | video | embed
            $t->string('title')->nullable();
            $t->string('disk', 20)->default('public');
            $t->string('path')->nullable();
            $t->string('embed_url')->nullable();
            $t->string('embed_provider', 10)->nullable(); // youtube | vimeo
            $t->string('embed_id', 40)->nullable();
            $t->string('thumbnail_url')->nullable();
            $t->foreignId('poster_id')->nullable()->constrained('media')->nullOnDelete();
            $t->string('mime', 100)->nullable();
            $t->unsignedBigInteger('size')->nullable();
            $t->unsignedInteger('width')->nullable();
            $t->unsignedInteger('height')->nullable();
            $t->unsignedInteger('duration')->nullable(); // detik
            $t->string('alt')->nullable();
            $t->string('caption')->nullable();
            $t->json('conversions')->nullable(); // {"400": "path.webp", ...}
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index('type');
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug', 60)->unique();
            $t->string('title');
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 300)->nullable();
            $t->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('sections', function (Blueprint $t) {
            $t->id();
            $t->foreignId('page_id')->constrained()->cascadeOnDelete();
            $t->string('key', 60);
            $t->string('title')->nullable();
            $t->text('subtitle')->nullable();
            $t->text('body')->nullable();
            $t->json('buttons')->nullable();
            $t->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->json('settings')->nullable();
            $t->boolean('is_visible')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
            $t->unique(['page_id', 'key']);
        });

        Schema::create('section_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('section_id')->constrained()->cascadeOnDelete();
            $t->string('title')->nullable();
            $t->text('description')->nullable();
            $t->string('icon', 40)->nullable();
            $t->string('value', 60)->nullable();
            $t->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->string('link')->nullable();
            $t->boolean('is_visible')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 80);
            $t->string('slug', 80)->unique();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('clients', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->foreignId('logo_media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->string('url')->nullable();
            $t->boolean('is_visible')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedSmallInteger('year')->nullable();
            $t->string('summary', 300)->nullable();
            $t->text('body')->nullable();
            $t->text('scope')->nullable();
            $t->text('credits')->nullable();
            $t->foreignId('cover_media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->foreignId('main_media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->string('status', 12)->default('draft'); // draft | ongoing | completed
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_visible')->default(true);
            $t->boolean('show_on_home')->default(false);
            $t->unsignedInteger('sort_order')->default(0);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 300)->nullable();
            $t->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete();
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
            $t->index(['status', 'is_visible']);
        });

        Schema::create('project_media', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('project_progress', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->unique()->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('percent')->default(0);
            $t->string('stage', 20)->default('pre_production');
            $t->date('started_at')->nullable();
            $t->date('target_at')->nullable();
            $t->boolean('hide_client')->default(false);
            $t->boolean('hide_percent')->default(false);
            $t->timestamps();
        });

        Schema::create('progress_updates', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            $t->unsignedTinyInteger('percent')->nullable();
            $t->text('note')->nullable();
            $t->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->boolean('is_visible')->default(true);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('slug', 120)->unique();
            $t->string('icon', 40)->nullable();
            $t->string('summary', 400)->nullable();
            $t->text('body')->nullable();
            $t->json('deliverables')->nullable();
            $t->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('is_visible')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('position', 120)->nullable();
            $t->string('company', 120)->nullable();
            $t->foreignId('photo_media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->text('quote');
            $t->unsignedTinyInteger('rating')->nullable();
            $t->boolean('is_visible')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('company', 160)->nullable();
            $t->string('email', 160);
            $t->string('phone', 40)->nullable();
            $t->string('service', 120)->nullable();
            $t->string('budget', 60)->nullable();
            $t->text('body');
            $t->string('status', 20)->default('new'); // new | read | followed_up
            $t->text('note')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('user_agent', 300)->nullable();
            $t->timestamps();
            $t->index('status');
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key', 80)->unique();
            $t->json('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'messages', 'testimonials', 'services', 'progress_updates', 'project_progress', 'project_media',
            'projects', 'clients', 'categories', 'section_items', 'sections', 'pages', 'media'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'app_authentication_secret', 'app_authentication_recovery_codes']));
    }
};
