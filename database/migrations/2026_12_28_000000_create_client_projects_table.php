<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('client_projects', function (Blueprint $t) {
            $t->id();
            $t->string('client_name'); $t->string('title'); $t->string('image');
            $t->string('category')->nullable(); $t->string('location')->nullable(); $t->string('year',20)->nullable();
            $t->text('description')->nullable();
            $t->integer('serial')->default(0); $t->boolean('status')->default(1);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('client_projects'); }
};
