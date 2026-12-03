<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sms_traffics', function (Blueprint $table) {
            if (!Schema::hasColumn('sms_traffics', 'region')) {
                $table->string('region')->default('Jawa & Bali')->after('operator');
            }
            if (!Schema::hasColumn('sms_traffics', 'province')) {
                $table->string('province')->default('DKI Jakarta')->after('region');
            }
            if (!Schema::hasColumn('sms_traffics', 'supplier')) {
                $table->string('supplier')->nullable()->after('province');
            }
            if (!Schema::hasColumn('sms_traffics', 'sender')) {
                $table->string('sender')->default('OTP-SYSTEM')->after('supplier');
            }
            if (!Schema::hasColumn('sms_traffics', 'latency_ms')) {
                $table->unsignedInteger('latency_ms')->default(120)->after('total_gagal');
            }

            $table->index(['region', 'province', 'tanggal'], 'idx_region_prov_tanggal');
            $table->index(['supplier', 'operator'], 'idx_supplier_operator');
            $table->index(['sender', 'tanggal'], 'idx_sender_tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('sms_traffics', function (Blueprint $table) {
            $table->dropIndex('idx_region_prov_tanggal');
            $table->dropIndex('idx_supplier_operator');
            $table->dropIndex('idx_sender_tanggal');
        });
    }
};