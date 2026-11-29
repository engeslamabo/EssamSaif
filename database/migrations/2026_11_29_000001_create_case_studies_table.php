<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCaseStudiesTable extends Migration
{
    public function up()
    {
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->string('category_slug')->default('restructuring'); // التصنيف للفلترة
            $table->boolean('is_illustrative')->default(1); // نموذج توضيحي أم مشروع فعلي
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('case_study_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('case_study_id');
            $table->string('locale')->index();

            $table->string('title');
            $table->string('domain_name')->nullable(); // اسم المجال الظاهر على البطاقة
            $table->string('sector')->nullable(); // القطاع
            $table->text('summary')->nullable(); // الملخص القصير في البطاقة
            $table->text('scope_items')->nullable(); // مجالات العمل (كل سطر يمثل نقطة)

            // المراحل الست لدراسة الحالة
            $table->longText('challenge')->nullable();
            $table->longText('approach')->nullable();
            $table->longText('solution')->nullable();
            $table->longText('implementation')->nullable();
            $table->longText('results')->nullable();
            $table->longText('takeaways')->nullable();

            $table->unique(['case_study_id', 'locale']);
            $table->foreign('case_study_id')->references('id')->on('case_studies')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('case_study_translations');
        Schema::dropIfExists('case_studies');
    }
}