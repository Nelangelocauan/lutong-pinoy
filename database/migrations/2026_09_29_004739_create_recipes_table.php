<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('recipes', function(Blueprint $table) {
   $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $table->string('title'); $table->string('category'); $table->text('description');
   $table->text('ingredients'); $table->text('instructions');
   $table->unsignedInteger('minutes'); $table->unsignedInteger('servings'); $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('recipes'); }
};
