<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeUserAdmin extends Command
{
    protected $signature = 'user:make-admin {email : Email pengguna yang akan dijadikan admin}';

    protected $description = 'Menetapkan role admin ke pengguna berdasarkan email';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Pengguna dengan email tersebut tidak ditemukan.');

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->warn("{$user->name} ({$user->email}) sudah berstatus admin.");

            return self::SUCCESS;
        }

        $user->update(['role' => User::ROLE_ADMIN]);

        $this->info("Berhasil! {$user->name} ({$user->email}) sekarang admin.");

        return self::SUCCESS;
    }
}
