<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('client_projects', function (Blueprint $t) {
            $t->string('slug')->nullable()->unique();
            $t->longText('details')->nullable();
            $t->text('client_details')->nullable();
        });
        Schema::create('client_project_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('client_project_id')->constrained()->cascadeOnDelete();
            $t->string('image');
            $t->timestamps();
        });
        foreach (DB::table('client_projects')->get() as $p) {
            DB::table('client_projects')->where('id', $p->id)->update(['slug' => \Illuminate\Support\Str::slug($p->title).'-'.$p->id]);
        }
    }
    public function down(): void {
        Schema::dropIfExists('client_project_images');
        Schema::table('client_projects', fn (Blueprint $t) => $t->dropColumn(['slug','details','client_details']));
    }
};
