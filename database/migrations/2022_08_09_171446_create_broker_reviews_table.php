<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('broker_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('broker_id')->constrained();
            $table->string('title',255);
            $table->string('thumbnail');
            $table->string('slug',255);
            $table->text('meta_tags')->nullable();
            $table->text('meta_description')->nullable();
            $table->longText('body');
            $table->softDeletes();
            $table->unique(['title', 'slug' ,'deleted_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('broker_reviews');
    }
};
