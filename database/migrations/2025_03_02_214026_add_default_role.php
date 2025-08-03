<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        // Tạo vai trò với guard 'admin'
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'admin']);

        $permissions = Permission::all();

        foreach ($permissions as $permission) {
            $adminRole->givePermissionTo($permission);
        }
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        Role::whereIn('name', ['admin', 'user'])->delete();

    }
};
