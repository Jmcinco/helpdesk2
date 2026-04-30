<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSignatureFileToCpmSubmissions extends Migration
{
    public function up()
    {
        $fields = [
            'signature_file' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'submitted_file',
            ],
        ];

        $this->forge->addColumn('tblcpm_submissions', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tblcpm_submissions', 'signature_file');
    }
}
