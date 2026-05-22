<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $notifikasi->judul ?? 'Pemberitahuan' }}</title>
</head>
<body style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8fafc; color: #334155; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: none; width: 100% !important; height: 100% !important;">
    <div class="wrapper" style="width: 100%; background-color: #f8fafc; padding: 40px 0;">
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed;">
            <tr>
                <td align="center">
                    <div class="container" style="max-width: 600px; width: 100%; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; text-align: left;">
                        <!-- Header -->
                        <div class="header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); padding: 32px; text-align: center;">
                            <h1 style="color: #ffffff; font-size: 20px; font-weight: 700; margin: 0; letter-spacing: 0.5px; text-transform: uppercase;">SIM LPPM</h1>
                            <p style="color: #bfdbfe; font-size: 13px; margin: 6px 0 0 0;">{{ $pengaturan->nama_institusi ?? (\App\Models\Pengaturan::first()->nama_institusi ?? 'Universitas Horizon Indonesia') }}</p>
                        </div>
                        
                        <!-- Content -->
                        <div class="content" style="padding: 40px 32px;">
                            <p class="greeting" style="font-size: 16px; font-weight: 600; margin-top: 0; margin-bottom: 16px; color: #1e293b;">
                                Halo, {{ $notifikasi->pengguna->nama_lengkap ?? 'User' }}
                            </p>
                            
                            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin-top: 0; margin-bottom: 24px;">
                                Anda menerima pemberitahuan baru terkait aktivitas penelitian dan pengabdian masyarakat Anda. Detail aktivitas adalah sebagai berikut:
                            </p>
                            
                            <div class="message-box" style="background-color: #f1f5f9; border-left: 4px solid #3b82f6; padding: 20px; border-radius: 0 12px 12px 0; margin-bottom: 28px;">
                                <h3 class="message-title" style="font-weight: 700; font-size: 15px; color: #1e3a8a; margin-top: 0; margin-bottom: 8px;">
                                    {{ $notifikasi->judul }}
                                </h3>
                                <p class="message-body" style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0;">
                                    {{ $notifikasi->isi }}
                                </p>
                            </div>

                            @if($notifikasi->url && $notifikasi->url !== '#')
                                <div class="cta-container" style="text-align: center; margin: 32px 0 12px 0;">
                                    <a href="{{ $notifikasi->url }}" class="btn-primary" style="display: inline-block; background-color: #2563eb; color: #ffffff !important; text-decoration: none; padding: 12px 30px; font-size: 14px; font-weight: 600; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);">
                                        Buka SIM LPPM
                                    </a>
                                </div>
                                <p class="info-text" style="font-size: 12px; color: #94a3b8; text-align: center; margin-top: 24px; line-height: 1.5; margin-bottom: 0;">
                                    Jika tombol di atas tidak dapat diklik, silakan salin tautan berikut ke browser Anda:<br>
                                    <a href="{{ $notifikasi->url }}" style="color: #2563eb; word-break: break-all; text-decoration: underline;">{{ $notifikasi->url }}</a>
                                </p>
                            @endif
                        </div>
                        
                        <!-- Footer -->
                        <div class="footer" style="background-color: #f8fafc; padding: 24px; text-align: center; border-top: 1px solid #f1f5f9;">
                            <p style="font-size: 12px; color: #64748b; margin: 0; line-height: 1.6;">
                                <strong>Lembaga Penelitian dan Pengabdian Masyarakat (LPPM)</strong><br>
                                {{ $pengaturan->nama_institusi ?? (\App\Models\Pengaturan::first()->nama_institusi ?? 'Universitas Horizon Indonesia') }}
                            </p>

                            <p style="font-size: 11px; color: #94a3b8; display: block; margin-top: 12px; margin-bottom: 0;">
                                Email ini dikirim secara otomatis oleh sistem. Mohon tidak membalas email ini.
                            </p>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
