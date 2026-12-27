<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\select;

#[Description('Command assign role to user')]
#[Signature('user:assign-role {email : user email}')]
class AssignRoleToUser extends Command
{
    public function handle(): int
    {
        $email = $this->argument('email');

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $this->error("User with email {$email} not found");

            return Command::FAILURE;
        }

        $roles = Role::query()->pluck('name')->toArray();

        $role = select(
            label: 'Оберіть роль',
            options: $roles,
        );

        $user->assignRole($role);

        $this->info("Role {$role} assigned to {$email} successfully!");

        return Command::SUCCESS;
    }
}
