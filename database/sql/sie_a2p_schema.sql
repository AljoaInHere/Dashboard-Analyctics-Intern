-- ============================================================================
-- LAMPIRAN SKRIP SQL (DDL, INDEX, VIEW, STORED FUNCTION & TRIGGER)
-- Proyek: SMS A2P Traffic Command Center — PT Triple One Global
-- Mata Kuliah Rekognisi: Structured Query Language (Advanced) - 3 SKS
-- ============================================================================

-- 1. INDEXING UNTUK OPTIMASI QUERY AGREGASI (QUERY PERFORMANCE TUNING)
CREATE INDEX IF NOT EXISTS idx_sms_traffic_created_at ON log_final_sms_transaction (created_at);
CREATE INDEX IF NOT EXISTS idx_sms_traffic_region_status ON log_final_sms_transaction (region_area, sms_status);
CREATE INDEX IF NOT EXISTS idx_sms_traffic_supplier_status ON log_final_sms_transaction (supplier, sms_status);
CREATE INDEX IF NOT EXISTS idx_sms_traffic_senderid ON log_final_sms_transaction (senderid);

-- 2. DATABASE VIEW UNTUK AGREGASI RINGKASAN DASHBOARD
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
GROUP BY 1, 2, 3, 4, 5, 6;

-- 3. STORED FUNCTION & TRIGGER UNTUK AUDIT KEAMANAN AKUN
CREATE OR REPLACE FUNCTION fn_audit_user_security_change()
RETURNS TRIGGER AS $$
BEGIN
    IF OLD.password IS DISTINCT FROM NEW.password THEN
        INSERT INTO login_logs (user_id, email, ip_address, user_agent, status, logged_in_at, created_at, updated_at)
        VALUES (NEW.id, NEW.email, '127.0.0.1', 'DB-TRIGGER: Password Changed', 'success', NOW(), NOW(), NOW());
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trg_audit_user_security_change ON users;
CREATE TRIGGER trg_audit_user_security_change
AFTER UPDATE ON users
FOR EACH ROW
EXECUTE FUNCTION fn_audit_user_security_change();

-- 4. CONTOH ANALISIS JALUR EKSEKUSI KUERI (EXPLAIN ANALYZE)
EXPLAIN ANALYZE
SELECT
    COALESCE(NULLIF(TRIM(supplier), ''), 'Direct-Gateway') AS supplier,
    COUNT(*) AS total_trafik,
    ROUND(SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(*), 0), 2) AS delivery_rate
FROM log_final_sms_transaction
GROUP BY 1
ORDER BY total_trafik DESC;