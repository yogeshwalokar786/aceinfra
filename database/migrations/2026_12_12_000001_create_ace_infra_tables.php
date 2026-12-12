<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category')->default('ready'); // ready, ongoing, upcoming
            $table->string('status');
            $table->string('location');
            $table->string('price');
            $table->string('acres');
            $table->string('sizes');
            $table->string('approval');
            $table->string('rera');
            $table->string('image');
            $table->text('overview');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('project_name');
            $table->string('initials', 4);
            $table->text('quote');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('press_clippings', function (Blueprint $table) {
            $table->id();
            $table->string('publication');
            $table->string('published_date');
            $table->string('title');
            $table->string('image');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('department'); // engineering, sales, legal, acquisition
            $table->string('department_label');
            $table->text('description');
            $table->string('employment_type')->default('Full-Time');
            $table->string('location');
            $table->string('experience');
            $table->string('search_keywords');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->text('bio');
            $table->string('photo')->default('assets/img/director-placeholder.svg');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('careers');
        Schema::dropIfExists('press_clippings');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('projects');
    }
};
