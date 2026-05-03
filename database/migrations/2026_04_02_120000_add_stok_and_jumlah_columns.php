<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->integer('stok')->default(0)->after('harga');
        });

        Schema::table('trackings', function (Blueprint $table) {
            $table->integer('jumlah')->default(0)->after('tanggal_pemesanan');
        });
    }

    public function down(): void
    {
        Schema::table('trackings', function (Blueprint $table) {
            $table->dropColumn('jumlah');
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('stok');
        });
    }
};

