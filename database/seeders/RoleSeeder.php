<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Admin
            'manage users',
            'manage roles',
            'manage schools',
            'manage academic master',
            'manage olympiad events',
            'manage announcements',
            'manage certificates',
            'view global reports',
            'manage system settings',

            // Guru
            'manage own questions',
            'manage own exams',
            'grade essays',
            'view exam results',

            // Pengawas
            'proctor exams',
            'manage exam tokens',
            'monitor participants',
            'record violations',

            // Siswa / Peserta
            'take exams',
            'register olympiad',
            'view own results',
            'download own certificates',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::findOrCreate(RoleName::Admin->value, 'web');
        $admin->syncPermissions($permissions);

        $guru = Role::findOrCreate(RoleName::Guru->value, 'web');
        $guru->syncPermissions([
            'manage own questions',
            'manage own exams',
            'grade essays',
            'view exam results',
        ]);

        $pengawas = Role::findOrCreate(RoleName::Pengawas->value, 'web');
        $pengawas->syncPermissions([
            'proctor exams',
            'manage exam tokens',
            'monitor participants',
            'record violations',
        ]);

        $siswa = Role::findOrCreate(RoleName::Siswa->value, 'web');
        $siswa->syncPermissions([
            'take exams',
            'register olympiad',
            'view own results',
            'download own certificates',
        ]);
    }
}
