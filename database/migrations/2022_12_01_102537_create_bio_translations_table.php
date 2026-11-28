<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBioTranslationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bio_translations', function (Blueprint $table) {
            $table->id();
            $table->integer("bio_id");
            $table->string("locale");
            $table->string("title");
            $table->text("description");
            $table->string("title_about");
            $table->text("about");
            $table->text("vision");
            $table->string("mission");
            $table->text("goal");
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
        Schema::dropIfExists('bio_translations');
    }
}
