<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sijs', function (Blueprint $table) {
            if (! Schema::hasColumn('sijs', 'status')) {
                $table->string('status', 32)->default('menunggu')->after('keperluan');
            }
            if (! Schema::hasColumn('sijs', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
        });

        if (Schema::hasColumn('sijs', 'status')) {
            DB::table('sijs')->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '');
            })->update(['status' => 'disetujui']);
        }
    }

    public function down(): void
    {
        Schema::table('sijs', function (Blueprint $table) {
            if (Schema::hasColumn('sijs', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('sijs', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
