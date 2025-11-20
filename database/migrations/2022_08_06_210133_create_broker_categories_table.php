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
        Schema::create('broker_categories', function (Blueprint $table) {
            $table->id();
            $table->string('broker_category_name',255);
            $table->string('broker_category_image');
            $table->string('slug', 255);
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->integer('status')->comment('1=Active, 0=Deactive')->default(1);
            $table->softDeletes();
            $table->unique(['broker_category_name', 'slug', 'deleted_at']);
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
        Schema::dropIfExists('broker_categories');
    }
};
