<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'requester_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'assigned_to'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'category_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'description'  => ['type' => 'TEXT'],
            'priority'     => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'medium'],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'open'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('requester_id', 'users', 'id', '', 'CASCADE');
        $this->forge->addForeignKey('assigned_to', 'users', 'id', '', 'SET NULL');
        $this->forge->addForeignKey('category_id', 'categories', 'id', '', 'RESTRICT');
        $this->forge->createTable('tickets');
    }

    public function down()
    {
        $this->forge->dropTable('tickets');
    }
}