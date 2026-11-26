<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Batch update users.no_str with the latest STR from surat_strs
        $sql = "
            UPDATE users u
            JOIN (
                SELECT s1.user_id, s1.no_str
                FROM surat_strs s1
                JOIN (
                    SELECT user_id, MAX(id) as max_id
                    FROM surat_strs
                    WHERE no_str IS NOT NULL AND no_str != ''
                    GROUP BY user_id
                ) s2 ON s1.id = s2.max_id
            ) latest_str ON u.id = latest_str.user_id
            SET u.no_str = latest_str.no_str
            WHERE u.no_str IS NULL OR u.no_str = ''
        ";

        DB::update($sql);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No reverse needed as we only backfill missing STR numbers
    }
};
