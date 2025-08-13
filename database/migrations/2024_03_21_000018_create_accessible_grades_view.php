<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create a view that shows grades only for students who have paid fees for the term
        DB::statement("
            CREATE VIEW accessible_grades AS
            SELECT 
                g.*,
                fp.status as fee_status,
                fp.amount_paid,
                fp.balance
            FROM grades g
            INNER JOIN fee_payments fp ON g.student_id = fp.student_id 
                AND g.academic_term_id = fp.academic_term_id
            WHERE fp.status = 'paid' 
                AND g.is_published = 1
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS accessible_grades");
    }
}; 