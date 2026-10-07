<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('qr_presensis', function (Blueprint $table) {
        $table->dropColumn('berlaku_sampai');
    });
}

public function down(): void
{
    Schema::table('qr_presensis', function (Blueprint $table) {
        $table->timestamp('berlaku_sampai')->nullable();
    });
}
};
