<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('tickets')->insertBatch([
            [
                'requester_id' => 3, 'assigned_to' => 2, 'category_id' => 1,
                'title' => 'Printer in Room 204 is not printing',
                'description' => 'The printer shows a paper jam error even though there is no paper stuck.',
                'priority' => 'high', 'status' => 'in_progress', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'requester_id' => 4, 'assigned_to' => null, 'category_id' => 3,
                'title' => 'Slow internet in the library',
                'description' => 'Pages take more than a minute to load in the afternoon.',
                'priority' => 'medium', 'status' => 'open', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'requester_id' => 3, 'assigned_to' => null, 'category_id' => 4,
                'title' => 'Cannot log in to the school email',
                'description' => 'It says my password is incorrect after the reset.',
                'priority' => 'low', 'status' => 'open', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        $this->db->table('ticket_comments')->insertBatch([
            ['ticket_id' => 1, 'user_id' => 2, 'body' => 'I will check the printer this afternoon.', 'created_at' => $now, 'updated_at' => $now],
            ['ticket_id' => 1, 'user_id' => 3, 'body' => 'Thank you. It is the printer near the door.', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}