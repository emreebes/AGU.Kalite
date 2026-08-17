<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSlidersTable extends Migration
{
	public function up()
	{
		Schema::create('sliders', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->string('slug')->nullable();
			$table->string('link')->nullable();
			$table->string('title')->nullable();
			$table->boolean('show_title')->default(true);
			$table->text('description')->nullable();
			$table->boolean('show_description')->default(true);
			$table->string('text_horizontal_align')->nullable();
			$table->string('text_vertical_align')->nullable();
			$table->string('image')->nullable();
			$table->integer('sort')->default(0);
			$table->string('status')->default('PUBLISHED');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::dropIfExists('sliders');
	}
}
