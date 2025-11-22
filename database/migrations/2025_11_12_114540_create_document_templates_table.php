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
        Schema::create('document_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->double('version')->default(1.0);
            $table->text('content');
            $table->boolean('is_system_template')->default(false)->comment('specify if the template is predefined by system');
            $table->foreignId('reference_template_id')->nullable()->constrained('document_templates')->comment('specify the document template this instance is copied from.');
            $table->foreignId('author_id')->nullable()->constrained('users');
            $table->string('document_type')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_templates');
    }
};
