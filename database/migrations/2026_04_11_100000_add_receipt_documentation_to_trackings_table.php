<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trackings', function (Blueprint $table) {
            $table->text('received_note')->nullable()->after('status');
            $table->json('received_photos')->nullable()->after('received_note');
            $table->timestamp('received_submitted_at')->nullable()->after('received_photos');
        });
    }

    public function down(): void
    {
        Schema::table('trackings', function (Blueprint $table) {
            $table->dropColumn(['received_note', 'received_photos', 'received_submitted_at']);
        });
    }
};
