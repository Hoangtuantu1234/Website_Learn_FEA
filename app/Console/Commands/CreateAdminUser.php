<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create
                            {email : Email quản trị viên}
                            {name : Họ tên}
                            {--password= : Mật khẩu, bỏ trống để nhập ẩn}
                            {--super : Tạo Super Admin}';

    protected $description = 'Tạo tài khoản Admin hoặc Super Admin';

    public function handle(): int
    {
        $email = $this->argument('email');
        $name = $this->argument('name');
        $password = $this->option('password');
        if ($password === null && $this->input->isInteractive()) {
            $password = $this->secret('Mật khẩu quản trị viên');
        }
        $role = $this->option('super') ? UserRole::SuperAdmin->value : UserRole::Admin->value;

        $validator = Validator::make(
            ['email' => $email, 'name' => $name, 'password' => $password],
            [
                'email' => 'required|email|unique:users,email',
                'name' => 'required|string|max:255',
                'password' => 'required|min:8',
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        DB::transaction(function () use ($name, $email, $password, $role): void {
            // Dashboard middleware uses the primary role. Extra roles live in role_user.
            $user = new User([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => UserRole::Admin->value,
                'account_status' => 'active',
                'is_active' => true,
            ]);
            $user->email_verified_at = now();
            $user->save();

            if ($role === UserRole::SuperAdmin->value) {
                $user->roles()->syncWithoutDetaching([Role::where('slug', $role)->firstOrFail()->id]);
            }
        });

        $this->info("Đã tạo {$role}: {$email}");

        return self::SUCCESS;
    }
}
