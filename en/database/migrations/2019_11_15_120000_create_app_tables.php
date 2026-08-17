<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAppTables extends Migration
{
    public function up()
    {
        // Announcements
        Schema::create('announcements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('PUBLISHED');
            $table->unsignedBigInteger('category_id')->nullable();
            $table->date('date')->nullable();
            $table->timestamps();
        });

        // Banners
        Schema::create('banners', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('type')->nullable();
            $table->string('link')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('PUBLISHED');
            $table->timestamps();
        });

        // Cards
        Schema::create('cards', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->integer('position')->nullable();
            $table->string('type')->nullable();
            $table->string('link')->nullable();
            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->string('status')->default('PUBLISHED');
            $table->timestamps();
        });

        // Events
        Schema::create('events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('PUBLISHED');
            $table->unsignedBigInteger('category_id')->nullable();
            $table->date('begin_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('location')->nullable();
            $table->timestamps();
        });

        // Icons
        Schema::create('icons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        // Features
        Schema::create('features', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->integer('position')->nullable();
            $table->string('type')->nullable();
            $table->string('link')->nullable();
            $table->string('color')->nullable();
            $table->integer('sort')->default(0);
            $table->unsignedBigInteger('icon_id')->nullable();
            $table->string('status')->default('PUBLISHED');
            $table->timestamps();
        });

        // News
        Schema::create('news', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('PUBLISHED');
            $table->unsignedBigInteger('category_id')->nullable();
            $table->date('date')->nullable();
            $table->timestamps();
        });

        // Persons
        Schema::create('persons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->nullable();
            $table->string('title')->nullable();
            $table->string('position')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->text('description')->nullable();
            $table->text('master')->nullable();
            $table->text('doctorate')->nullable();
            $table->text('research')->nullable();
            $table->string('email')->nullable();
            $table->string('web')->nullable();
            $table->string('avesis')->nullable();
            $table->string('research_gate')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter')->nullable();
            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->integer('sort')->default(0);
            $table->string('type')->nullable();
            $table->string('status')->default('PUBLISHED');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('persons');
        Schema::dropIfExists('news');
        Schema::dropIfExists('features');
        Schema::dropIfExists('icons');
        Schema::dropIfExists('events');
        Schema::dropIfExists('cards');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('announcements');
    }
}
