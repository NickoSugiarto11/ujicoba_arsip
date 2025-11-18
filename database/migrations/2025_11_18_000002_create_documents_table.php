<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('filename');
            $table->string('original_filename');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('doc_number')->nullable();
            $table->string('sender')->nullable();
            $table->string('recipient')->nullable();
            $table->date('doc_date')->nullable();
            $table->text('summary')->nullable();
            $table->string('tags')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
}
