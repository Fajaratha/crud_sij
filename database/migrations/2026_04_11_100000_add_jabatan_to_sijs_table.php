<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sijs', function (Blueprint $table) {
            if (! Schema::hasColumn('sijs', 'jabatan')) {
                $table->string('jabatan', 191)->nullable()->after('nrp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sijs', function (Blueprint $table) {
            if (Schema::hasColumn('sijs', 'jabatan')) {
                $table->dropColumn('jabatan');
            }
        });
    }
};
