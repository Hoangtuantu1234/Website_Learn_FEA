<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

final class DemoPassword
{
    public static function hash(): string
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Tài khoản mẫu chỉ dùng trong môi trường local hoặc testing.');
        }

        $password = config('auth.demo_password');

        return Hash::make(filled($password) ? $password : Str::random(40));
    }
}
