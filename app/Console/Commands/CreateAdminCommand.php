<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Role;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

#[Signature('admin:create')]
#[Description('Interactively create an admin account and assign it a role')]
class CreateAdminCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $roleNames = Role::where('guard_name', 'admin')->pluck('name')->all();

        if (empty($roleNames)) {
            $this->error('No admin roles found. Run "php artisan db:seed --class=RoleSeeder" first.');

            return Command::FAILURE;
        }

        $name = text(
            label: 'Name',
            required: true,
        );

        $email = text(
            label: 'Email',
            required: true,
            validate: fn (string $value) => match (true) {
                !filter_var($value, FILTER_VALIDATE_EMAIL) => 'Enter a valid email address.',
                Admin::where('email', $value)->exists() => 'An admin with this email already exists.',
                default => null,
            },
        );

        $password = password(
            label: 'Password',
            required: true,
            validate: fn (string $value) => strlen($value) < 8
                ? 'Password must be at least 8 characters.'
                : null,
        );

        $role = select(
            label: 'Role',
            options: $roleNames,
        );

        $admin = Admin::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $admin->assignRole($role);

        $this->info("Admin \"{$admin->name}\" created with role \"{$role}\".");

        return Command::SUCCESS;
    }
}
