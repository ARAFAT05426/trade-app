<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EmailSetting>
 */
class EmailSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => 465,
            'mail_username' => 'arafatkhan2723285426@gmail.com',
            'mail_password' => 'larabdzwwarqmctx',
            'mail_encryption' => 'ssl',
            'mail_from_address' => 'arafatkhan2723285426@gmail.com',
            'mail_from_name' => 'khan05426',
        ];
    }
}
