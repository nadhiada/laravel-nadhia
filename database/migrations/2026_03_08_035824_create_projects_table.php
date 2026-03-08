<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->text('description');
            $table->string('icon')->default('fa-code-branch');
            $table->json('technologies');
            $table->string('github_link')->nullable();
            $table->string('demo_link')->nullable();
            $table->string('youtube_link')->nullable();
            $table->boolean('is_winner')->default(false);
            $table->string('achievement')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('projects');
    }
};