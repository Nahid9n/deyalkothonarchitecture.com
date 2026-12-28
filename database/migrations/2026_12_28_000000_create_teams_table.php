<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration {
    private array $permissions = ['team.list', 'team.create', 'team.edit', 'team.delete'];

    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('designation');
            foreach (['image', 'email', 'phone', 'location', 'working_hours', 'facebook', 'instagram', 'linkedin', 'dribbble'] as $column) {
                $table->string($column)->nullable();
            }
            $table->text('about')->nullable();
            $table->text('expertise')->nullable();
            $table->text('skills')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // testimonial permission ache emon role gulo team permission o pabe
        $roles = DB::table('role_has_permissions')
            ->join('permissions', 'permissions.id', '=', 'permission_id')
            ->where('permissions.name', 'testimonial.list')->pluck('role_id');

        foreach ($this->permissions as $name) {
            $permission = Permission::findOrCreate($name, 'web');
            foreach ($roles as $roleId) {
                DB::table('role_has_permissions')->insertOrIgnore(['permission_id' => $permission->id, 'role_id' => $roleId]);
            }
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
        Permission::whereIn('name', $this->permissions)->delete();
    }
};
