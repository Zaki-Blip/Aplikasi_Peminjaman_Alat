<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DemoAccountSeeder extends Seeder
{
    public const PASSWORD = 'password';

    /**
     * Membuat akun demo beserta peran dan permission-nya.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionMap = $this->createPermissions();

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $student = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        $panelUser = Role::firstOrCreate(['name' => 'panel_user', 'guard_name' => 'web']);

        $superAdmin->syncPermissions($permissionMap->values());

        $staff->syncPermissions($this->permissionsFor($permissionMap, [
            'Ticket' => ['viewAny', 'view', 'update'],
            'AssetReturn' => ['viewAny', 'view', 'create', 'update'],
            'Asset' => ['viewAny', 'view'],
            'Category' => ['viewAny', 'view'],
            'Student' => ['viewAny', 'view'],
            'Classroom' => ['viewAny', 'view'],
            'Major' => ['viewAny', 'view'],
        ]));

        $student->syncPermissions($this->permissionsFor($permissionMap, [
            'Ticket' => ['viewAny', 'view', 'create'],
        ]));

        $panelUser->syncPermissions([]);

        $accounts = [
            ['name' => 'Raka Pratama', 'email' => 'admin@sekolah.test', 'role' => $superAdmin],
            ['name' => 'Sari Wulandari', 'email' => 'staff@sekolah.test', 'role' => $staff],
            ['name' => 'Alya Putri Ramadhani', 'email' => 'siswa1@sekolah.test', 'role' => $student],
            ['name' => 'Bagas Aditya Nugraha', 'email' => 'siswa2@sekolah.test', 'role' => $student],
            ['name' => 'Citra Lestari', 'email' => 'siswa3@sekolah.test', 'role' => $student],
            ['name' => 'Dimas Arya Saputra', 'email' => 'siswa4@sekolah.test', 'role' => $student],
            ['name' => 'Eka Salsabila', 'email' => 'siswa5@sekolah.test', 'role' => $student],
            ['name' => 'Fajar Ramadhan', 'email' => 'siswa6@sekolah.test', 'role' => $student],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrCreate(
                ['email' => $account['email']],
                ['name' => $account['name'], 'password' => self::PASSWORD],
            );

            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            $user->syncRoles([$account['role']]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command?->info('Akun demo siap dipakai (' . count($accounts) . ' akun): admin, staff, dan siswa1-siswa6 @sekolah.test.');
    }

    /**
     * @return \Illuminate\Support\Collection<string, Permission>
     */
    protected function createPermissions()
    {
        $defaultAbilities = [
            'viewAny', 'view', 'create', 'update', 'delete', 'deleteAny',
            'restore', 'forceDelete', 'forceDeleteAny', 'restoreAny', 'replicate', 'reorder',
        ];

        $resources = [
            'Ticket' => $defaultAbilities,
            'AssetReturn' => $defaultAbilities,
            'Asset' => $defaultAbilities,
            'Category' => $defaultAbilities,
            'Student' => $defaultAbilities,
            'Classroom' => $defaultAbilities,
            'Major' => $defaultAbilities,
            'User' => $defaultAbilities,
            'Role' => ['viewAny', 'view', 'create', 'update', 'delete'],
        ];

        $permissions = collect();

        foreach ($resources as $resource => $abilities) {
            foreach ($abilities as $ability) {
                $name = Str::studly($ability) . ':' . $resource;

                $permissions->put(
                    $resource . '.' . $ability,
                    Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']),
                );
            }
        }

        return $permissions;
    }

    /**
     * @param  \Illuminate\Support\Collection<string, Permission>  $permissionMap
     * @param  array<string, array<int, string>>  $grants
     * @return \Illuminate\Support\Collection<int, Permission>
     */
    protected function permissionsFor($permissionMap, array $grants)
    {
        $selected = collect();

        foreach ($grants as $resource => $abilities) {
            foreach ($abilities as $ability) {
                if ($permissionMap->has($resource . '.' . $ability)) {
                    $selected->push($permissionMap->get($resource . '.' . $ability));
                }
            }
        }

        return $selected->values();
    }
}
