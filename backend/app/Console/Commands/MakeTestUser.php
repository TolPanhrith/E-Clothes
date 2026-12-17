<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeTestUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:test
                            {--email= : Login email}
                            {--password=password : Login password}
                            {--name=Test User : Display name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or update one test login account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->option('email');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Provide a valid email: --email=you@example.com');

            return self::FAILURE;
        }

        $password = $this->option('password');

        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $this->option('name'),
                'password' => $password,
            ],
        );

        $this->info('Login ready:');
        $this->line("  email:    {$user->email}");
        $this->line('  password: '.$password);

        return self::SUCCESS;
    }
}
