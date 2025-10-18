<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToTask extends Migration
{
    public function up()
    {
        // Agregar la columna user_id usando Forge
        $fields = [
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id',
            ],
        ];
        $this->forge->addColumn('tasks', $fields);

        // Agregar clave foránea usando Forge
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
    }

    public function down()
    {
        // Eliminar clave foránea primero
        $this->forge->dropForeignKey('tasks', 'user_id');

        // Luego la columna
        $this->forge->dropColumn('tasks', 'user_id');
    }
}

