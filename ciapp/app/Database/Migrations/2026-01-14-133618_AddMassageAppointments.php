<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMassageAppointments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            "id" => [
                "type"              => "INT",
                "null"              => false,
                "auto_increment"    => true,
            ],
            "name" => [
                "type" => "VARCHAR",
                "constraint" => "255",
                "null" => false
            ],
            "appointment_datetime" => [
                "type" => "DATETIME",
                "null" => false
            ],
            "description" => [
                "type" => "TEXT",
                "null" => false
            ]
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addKey('appointment_datetime');

        $this->forge->createTable("massage_appointments");
    }

    public function down()
    {
        $this->forge->dropTable("massage_appointments");
    }
}
