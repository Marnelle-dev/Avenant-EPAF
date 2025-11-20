<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create default permissions
        Permission::create(['name' => 'list adminguots']);
        Permission::create(['name' => 'view adminguots']);
        Permission::create(['name' => 'create adminguots']);
        Permission::create(['name' => 'update adminguots']);
        Permission::create(['name' => 'delete adminguots']);

        Permission::create(['name' => 'list aeroports']);
        Permission::create(['name' => 'view aeroports']);
        Permission::create(['name' => 'create aeroports']);
        Permission::create(['name' => 'update aeroports']);
        Permission::create(['name' => 'delete aeroports']);

        Permission::create(['name' => 'list assures']);
        Permission::create(['name' => 'view assures']);
        Permission::create(['name' => 'create assures']);
        Permission::create(['name' => 'update assures']);
        Permission::create(['name' => 'delete assures']);

        Permission::create(['name' => 'list contrats']);
        Permission::create(['name' => 'view contrats']);
        Permission::create(['name' => 'create contrats']);
        Permission::create(['name' => 'update contrats']);
        Permission::create(['name' => 'delete contrats']);

        Permission::create(['name' => 'list contratdocuments']);
        Permission::create(['name' => 'view contratdocuments']);
        Permission::create(['name' => 'create contratdocuments']);
        Permission::create(['name' => 'update contratdocuments']);
        Permission::create(['name' => 'delete contratdocuments']);

        Permission::create(['name' => 'list contratvalidations']);
        Permission::create(['name' => 'view contratvalidations']);
        Permission::create(['name' => 'create contratvalidations']);
        Permission::create(['name' => 'update contratvalidations']);
        Permission::create(['name' => 'delete contratvalidations']);

        Permission::create(['name' => 'list departements']);
        Permission::create(['name' => 'view departements']);
        Permission::create(['name' => 'create departements']);
        Permission::create(['name' => 'update departements']);
        Permission::create(['name' => 'delete departements']);

        Permission::create(['name' => 'list emails']);
        Permission::create(['name' => 'view emails']);
        Permission::create(['name' => 'create emails']);
        Permission::create(['name' => 'update emails']);
        Permission::create(['name' => 'delete emails']);

        Permission::create(['name' => 'list enregistrements']);
        Permission::create(['name' => 'view enregistrements']);
        Permission::create(['name' => 'create enregistrements']);
        Permission::create(['name' => 'update enregistrements']);
        Permission::create(['name' => 'delete enregistrements']);

        Permission::create(['name' => 'list facturations']);
        Permission::create(['name' => 'view facturations']);
        Permission::create(['name' => 'create facturations']);
        Permission::create(['name' => 'update facturations']);
        Permission::create(['name' => 'delete facturations']);

        Permission::create(['name' => 'list garanties']);
        Permission::create(['name' => 'view garanties']);
        Permission::create(['name' => 'create garanties']);
        Permission::create(['name' => 'update garanties']);
        Permission::create(['name' => 'delete garanties']);

        Permission::create(['name' => 'list marchandises']);
        Permission::create(['name' => 'view marchandises']);
        Permission::create(['name' => 'create marchandises']);
        Permission::create(['name' => 'update marchandises']);
        Permission::create(['name' => 'delete marchandises']);

        Permission::create(['name' => 'list massages']);
        Permission::create(['name' => 'view massages']);
        Permission::create(['name' => 'create massages']);
        Permission::create(['name' => 'update massages']);
        Permission::create(['name' => 'delete massages']);

        Permission::create(['name' => 'list modules']);
        Permission::create(['name' => 'view modules']);
        Permission::create(['name' => 'create modules']);
        Permission::create(['name' => 'update modules']);
        Permission::create(['name' => 'delete modules']);

        Permission::create(['name' => 'list partenaires']);
        Permission::create(['name' => 'view partenaires']);
        Permission::create(['name' => 'create partenaires']);
        Permission::create(['name' => 'update partenaires']);
        Permission::create(['name' => 'delete partenaires']);

        Permission::create(['name' => 'list allpays']);
        Permission::create(['name' => 'view allpays']);
        Permission::create(['name' => 'create allpays']);
        Permission::create(['name' => 'update allpays']);
        Permission::create(['name' => 'delete allpays']);

        Permission::create(['name' => 'list ports']);
        Permission::create(['name' => 'view ports']);
        Permission::create(['name' => 'create ports']);
        Permission::create(['name' => 'update ports']);
        Permission::create(['name' => 'delete ports']);

        Permission::create(['name' => 'list postes']);
        Permission::create(['name' => 'view postes']);
        Permission::create(['name' => 'create postes']);
        Permission::create(['name' => 'update postes']);
        Permission::create(['name' => 'delete postes']);

        Permission::create(['name' => 'list primecontrats']);
        Permission::create(['name' => 'view primecontrats']);
        Permission::create(['name' => 'create primecontrats']);
        Permission::create(['name' => 'update primecontrats']);
        Permission::create(['name' => 'delete primecontrats']);

        Permission::create(['name' => 'list routesnationales']);
        Permission::create(['name' => 'view routesnationales']);
        Permission::create(['name' => 'create routesnationales']);
        Permission::create(['name' => 'update routesnationales']);
        Permission::create(['name' => 'delete routesnationales']);

        Permission::create(['name' => 'list statuts']);
        Permission::create(['name' => 'view statuts']);
        Permission::create(['name' => 'create statuts']);
        Permission::create(['name' => 'update statuts']);
        Permission::create(['name' => 'delete statuts']);

        Permission::create(['name' => 'list typeassures']);
        Permission::create(['name' => 'view typeassures']);
        Permission::create(['name' => 'create typeassures']);
        Permission::create(['name' => 'update typeassures']);
        Permission::create(['name' => 'delete typeassures']);

        Permission::create(['name' => 'list typepartenaires']);
        Permission::create(['name' => 'view typepartenaires']);
        Permission::create(['name' => 'create typepartenaires']);
        Permission::create(['name' => 'update typepartenaires']);
        Permission::create(['name' => 'delete typepartenaires']);

        Permission::create(['name' => 'list validations']);
        Permission::create(['name' => 'view validations']);
        Permission::create(['name' => 'create validations']);
        Permission::create(['name' => 'update validations']);
        Permission::create(['name' => 'delete validations']);

        Permission::create(['name' => 'list voyages']);
        Permission::create(['name' => 'view voyages']);
        Permission::create(['name' => 'create voyages']);
        Permission::create(['name' => 'update voyages']);
        Permission::create(['name' => 'delete voyages']);

        // Create user role and assign existing permissions
        $currentPermissions = Permission::all();
        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo($currentPermissions);

        // Create admin exclusive permissions
        Permission::create(['name' => 'list roles']);
        Permission::create(['name' => 'view roles']);
        Permission::create(['name' => 'create roles']);
        Permission::create(['name' => 'update roles']);
        Permission::create(['name' => 'delete roles']);

        Permission::create(['name' => 'list permissions']);
        Permission::create(['name' => 'view permissions']);
        Permission::create(['name' => 'create permissions']);
        Permission::create(['name' => 'update permissions']);
        Permission::create(['name' => 'delete permissions']);

        Permission::create(['name' => 'list users']);
        Permission::create(['name' => 'view users']);
        Permission::create(['name' => 'create users']);
        Permission::create(['name' => 'update users']);
        Permission::create(['name' => 'delete users']);

        // Create admin role and assign all permissions
        $allPermissions = Permission::all();
        $adminRole = Role::create(['name' => 'super-admin']);
        $adminRole->givePermissionTo($allPermissions);

        $user = \App\Models\User::whereEmail('admin@admin.com')->first();

        if ($user) {
            $user->assignRole($adminRole);
        }
    }
}
