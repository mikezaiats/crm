<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

/**
 * The PermissionsTableSeeder class is responsible for populating the permissions table with initial data.
 * It dynamically adds permissions based on the application's configuration, supporting operations such as:
 * - CREATE: Allows the creation of new records.
 * - EDIT: Grants permission to modify existing records.
 * - DELETE: Enables the deletion of records.
 * - VIEW: Permits viewing the details of records.
 * This seeder utilizes configurations defined in 'adminroutes.config' to determine the permissions for various models.
 */
class PermissionsTableSeeder extends Seeder
{
    /**
     * Runs the database seeds.
     *
     * This method iterates over the model configurations, checks for the presence of CRUD operations and custom permissions,
     * and accordingly updates or creates permission entries in the database.
     *
     * @return void
     */
    public function run()
    {
        // Retrieve the configuration for models.
        $modelsConfig = config('adminroutes.config');

        $this->command->info('Permissions table seeded with initial data.');

        // $this->command->info('Truncating existing permissions...');
        // Permission::query()->truncate();

        foreach ($modelsConfig as $config) {
            $permissionBase = $config['permission'];
            $tableName = $config['table'];
            $description = $config['description'] ?? null;

            $supportsCrud = $config['has_crud'] ?? false;
            $actions = $config['actions'] ?? ['view'];

            if (!$description || !array_key_exists('has_crud', $config)) {
                $this->command->warn('Description is missing for ' . $permissionBase);
            }

            $actions = $supportsCrud ? ['create', 'edit', 'delete', 'view'] : $actions;

            if (array_key_exists('other_permissions', $config)) {
                $other_permissions = [];
                foreach ($config['other_permissions'] as $other_permission) {
                    if (empty($other_permission['permission'])) {
                        $other_permissions[] = $other_permission['name'];
                    }
                }
                $actions = array_merge($actions, $other_permissions);
            }

            // Iterate over the actions and create permission entries in the database.
            foreach ($actions as $action) {
                $permissionData = [
                    'name' => $action . '-' . $permissionBase,
                    'table' => !empty($tableName) ? $tableName : $permissionBase,
                    'description' => $this->generateDescription($action, $description)
                ];

                // Update or create the permission entry in the database.
                Permission::query()->updateOrCreate([
                    'permission' => $action . '-' . $permissionBase,
                ], $permissionData);
            }
        }

        // run php artisan o:c
        $this->command->info('Clearing and caching all permissions...');
        $this->command->call('o:c');

        $this->command->info('Permissions table seeded successfully.');
    }

    /**
     * Generates a descriptive text for a permission based on its action and the model's description.
     *
     * @param string $action The action (create, edit, delete, view) associated with the permission.
     * @param string|null $modelDescription An optional description of the model for more context.
     * @return string|null The generated description for the permission, or null if no description is provided.
     */
    protected function generateDescription($action, $modelDescription)
    {
        if (empty($modelDescription)) {
            return;
        }

        switch ($action) {
            case 'create':
                $prefix = 'create a new';

                break;
            case 'edit':
                $prefix = 'modify an existing';

                break;

            case 'delete':
                $prefix = 'delete an existing';

                break;
            case 'view':
                $prefix = 'view main page of';

                break;

            default:
                $prefix = str_replace(['-', '_'], ' ', $action);

                break;
        }

        return ucfirst($prefix . ' ' . $modelDescription);
    }
}
