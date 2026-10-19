<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('status_anggota');
            $table->string('alasan_nonaktif')->nullable()->after('is_active');
            $table->timestamp('tgl_nonaktif')->nullable()->after('alasan_nonaktif');
            $table->text('catatan_nonaktif')->nullable()->after('tgl_nonaktif');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'alasan_nonaktif', 'tgl_nonaktif', 'catatan_nonaktif']);
        });
    }
};
