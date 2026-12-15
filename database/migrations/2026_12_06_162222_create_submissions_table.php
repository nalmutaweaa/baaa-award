<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('full_name');
            $table->string('phone',8);
            $table->string('email');
            $table->string('cpr',9);
            $table->string('university');
            $table->string('college');
            $table->string('supervisor_name');
            $table->string('research_title');
            $table->string('research_path');
            $table->text('comment')->nullable(); #no limit on the comment length

            # new fileds
            $table->string('presentation_path'); #pptx file
            $table->string('academic_level'); #bachelor or master
            $table->string('submission_type')->default('individual'); #individual or group
            $table->text('team_members')->nullable(); #only for groups

            $table->softDeletes(); #to allow soft deletion of submissions

            $table->unsignedTinyInteger('panel')->nullable();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};