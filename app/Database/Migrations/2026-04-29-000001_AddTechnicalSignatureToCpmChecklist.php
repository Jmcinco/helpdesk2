<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTechnicalSignatureToCpmChecklist extends Migration
{
    public function up()
    {
        $fields = [
            'technical_signed_file' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'inspected_by',
            ],
            'technical_signature_data' => [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'technical_signed_file',
            ],
            'technical_signed_date' => [
                'type'       => 'DATETIME',
                'null'       => true,
                'after'      => 'technical_signature_data',
            ],
            'email_sent_to_employee' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'technical_signed_date',
            ],
        ];

        $this->forge->addColumn('tblcpm_checklist', $fields);
        
        // Add indexes
        $this->forge->addKey('email_sent_to_employee', false, false, 'idx_email_sent');
        $this->forge->addKey('technical_signed_date', false, false, 'idx_technical_signed');
    }

    public function down()
    {
        // Drop indexes first
        $this->forge->dropKey('tblcpm_checklist', 'idx_email_sent');
        $this->forge->dropKey('tblcpm_checklist', 'idx_technical_signed');
        
        // Drop columns
        $this->forge->dropColumn('tblcpm_checklist', [
            'technical_signed_file',
            'technical_signature_data',
            'technical_signed_date',
            'email_sent_to_employee'
        ]);
    }
}
