<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('dokumen')
            ->where('status', 'disetujui')
            ->whereNotNull('retensi_sampai')
            ->whereDate('retensi_sampai', '<', now()->toDateString())
            ->update(['status' => 'inaktif']);

        DB::table('dokumen')
            ->where('status', 'disetujui')
            ->update(['status' => 'aktif']);
    }

    public function down(): void
    {
    }
};