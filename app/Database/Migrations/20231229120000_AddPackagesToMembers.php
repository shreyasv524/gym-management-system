<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPackagesToMembers extends Migration
{
    public function up()
    {
        $fields = [
            'gym_package' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'assigned_trainer_id',
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'after'      => 'gym_package',
            ],
        ];

        $this->forge->addColumn('Members', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('Members', 'gym_package');
        $this->forge->dropColumn('Members', 'amount');
    }
}
