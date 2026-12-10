<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // 1. Database View Agregasi Trafik per Region, Supplier, dan Status
        if (Schema::hasTable('log_final_sms_transaction')) {
            DB::statement("
                CREATE OR REPLACE VIEW vw_sms_traffic_summary AS
                SELECT
                    COALESCE(NULLIF(TRIM(region_area), ''), 'Lainnya / Unmapped') AS region,
                    COALESCE(NULLIF(TRIM(province_area), ''), 'Lainnya / Unmapped') AS province,
                    COALESCE(NULLIF(TRIM(supplier), ''), NULLIF(TRIM(supplier_systemid), ''), 'Direct-Gateway') AS supplier,
                    COALESCE(NULLIF(TRIM(senderid), ''), 'UNKNOWN-SENDER') AS sender,
                    DATE_TRUNC('day', created_at) AS traffic_date,
                    EXTRACT(HOUR FROM created_at)::int AS traffic_hour,
                    COUNT(*) AS total_sms,
                    SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) AS delivered_sms,
                    SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) AS failed_sms
                FROM log_final_sms_transaction
                GROUP BY 1, 2, 3, 4, 5, 6
            ");
        }

        // 2. Stored Function & Trigger PostgreSQL untuk Pencatatan Otomatis Audit Login saat User Update
        if (Schema::hasTable('users') && Schema::hasTable('login_logs')) {
            DB::statement("
                CREATE OR REPLACE FUNCTION fn_audit_user_security_change()
                RETURNS TRIGGER AS \$\$
                BEGIN
                    IF OLD.password IS DISTINCT FROM NEW.password THEN
                        INSERT INTO login_logs (user_id, email, ip_address, user_agent, status, logged_in_at, created_at, updated_at)
                        VALUES (NEW.id, NEW.email, '127.0.0.1', 'DB-TRIGGER: Password Changed', 'success', NOW(), NOW(), NOW());
                    END IF;
                    RETURN NEW;
                END;
                \$\$ LANGUAGE plpgsql;
            ");

            DB::statement("DROP TRIGGER IF EXISTS trg_audit_user_security_change ON users;");
            DB::statement("
                CREATE TRIGGER trg_audit_user_security_change
                AFTER UPDATE ON users
                FOR EACH ROW
                EXECUTE FUNCTION fn_audit_user_security_change();
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement("DROP TRIGGER IF EXISTS trg_audit_user_security_change ON users;");
        DB::statement("DROP FUNCTION IF EXISTS fn_audit_user_security_change();");
        DB::statement("DROP VIEW IF EXISTS vw_sms_traffic_summary;");
    }
};