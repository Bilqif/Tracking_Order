<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trackings', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->nullOnDelete();
        });

        foreach (DB::table('trackings')->whereNull('client_id')->cursor() as $row) {
            $clientId = DB::table('clients')->where('nama_client', $row->nama_client)->value('id');
            if ($clientId) {
                DB::table('trackings')->where('id', $row->id)->update(['client_id' => $clientId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('trackings', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn('client_id');
        });
    }
};
