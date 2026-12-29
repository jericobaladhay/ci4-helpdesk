<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $hash = password_hash('password123', PASSWORD_DEFAULT);

        $users = [
            ['name' => 'Juan dela Cruz', 'email' => 'admin@helpdesk.test', 'role' => 'admin'],
            ['name' => 'Maria Santos',   'email' => 'agent@helpdesk.test', 'role' => 'agent'],
            ['name' => 'Pedro Reyes',    'email' => 'pedro@helpdesk.test', 'role' => 'requester'],
            ['name' => 'Ana Garcia',     'email' => 'ana@helpdesk.test',   'role' => 'requester'],
        ];

        foreach ($users as &$user) {
            $user['password_hash'] = $hash;
            $user['created_at']    = $now;
            $user['updated_at']    = $now;
        }

        $this->db->table('users')->insertBatch($users);
    }
}