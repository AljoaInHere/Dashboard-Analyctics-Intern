<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6fb; padding: 30px; margin: 0;">
    <div style="max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.06);">
        <div style="background: linear-gradient(135deg, #4f46e5, #06b6d4); padding: 24px; text-align: center; color: #ffffff;">
            <h2 style="margin: 0; font-size: 20px;">SIE SMS A2P — Verifikasi Akun</h2>
            <p style="margin: 6px 0 0; font-size: 12px; opacity: 0.9;">PT Triple One Global</p>
        </div>
        <div style="padding: 28px; color: #1e293b;">
            <p style="margin-top: 0;">Halo, <strong><?php echo e($userName); ?></strong>!</p>
            <p style="font-size: 14px; line-height: 1.6; color: #475569;">
                Gunakan kode OTP 6 digit di bawah ini untuk memverifikasi alamat email dan mengaktifkan akses dashboard Anda. Kode berlaku selama <strong>5 menit</strong>.
            </p>
            <div style="margin: 24px 0; text-align: center;">
                <span style="display: inline-block; background: #eef2ff; color: #4338ca; font-size: 30px; font-weight: 800; letter-spacing: 8px; padding: 14px 28px; border-radius: 12px; border: 1px dashed #6366f1;">
                    <?php echo e($otpCode); ?>

                </span>
            </div>
            <p style="font-size: 12px; color: #94a3b8; margin-bottom: 0;">
                Jangan bagikan kode ini kepada siapa pun. Jika Anda tidak merasa mendaftar, abaikan email ini.
            </p>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\resources\views/emails/otp.blade.php ENDPATH**/ ?>