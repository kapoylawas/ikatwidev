import base64
import os

# Read logo
logo_path = "public/assets/images/logo.png"
logo_b64 = ""
if os.path.exists(logo_path):
    with open(logo_path, "rb") as f:
        logo_b64 = base64.b64encode(f.read()).decode("utf-8")

html_content = f"""<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Pembaruan Sistem IKATWI - Oktober 2026</title>
<style>
    @page {{
        size: A4 portrait;
        margin: 10mm 12mm 10mm 12mm;
    }}
    * {{
        box-sizing: border-box;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }}
    body {{
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #1e293b;
        background-color: #ffffff;
        margin: 0;
        padding: 0;
        font-size: 8.8pt;
        line-height: 1.42;
    }}
    
    /* HEADER KOP */
    .header-table {{
        width: 100%;
        border-bottom: 2px solid #059669;
        padding-bottom: 8px;
        margin-bottom: 10px;
    }}
    .header-logo {{
        width: 60px;
        vertical-align: middle;
    }}
    .header-logo img {{
        width: 55px;
        height: auto;
    }}
    .header-text {{
        vertical-align: middle;
        padding-left: 12px;
    }}
    .header-org {{
        font-size: 12.5pt;
        font-weight: 800;
        color: #065f46;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        margin: 0 0 1px 0;
    }}
    .header-sub {{
        font-size: 8.5pt;
        font-weight: 700;
        color: #0f766e;
        margin: 0 0 1px 0;
    }}
    .header-address {{
        font-size: 7.5pt;
        color: #64748b;
        margin: 0;
    }}
    
    /* SUB HEADER FOR PAGE 2 */
    .page-header-mini {{
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1.5px solid #059669;
        padding-bottom: 5px;
        margin-bottom: 10px;
        font-size: 8pt;
        color: #065f46;
        font-weight: 700;
    }}

    /* METADATA BOX */
    .doc-meta {{
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-left: 4px solid #059669;
        border-radius: 5px;
        padding: 6px 10px;
        margin-bottom: 10px;
    }}
    .doc-title {{
        font-size: 11pt;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 3px 0;
        text-transform: uppercase;
    }}
    .meta-grid {{
        display: flex;
        justify-content: space-between;
        font-size: 7.8pt;
        color: #475569;
        border-top: 1px dashed #cbd5e1;
        padding-top: 4px;
        margin-top: 3px;
    }}
    .meta-item strong {{
        color: #1e293b;
    }}

    h2 {{
        font-size: 9.8pt;
        color: #065f46;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 3px;
        margin-top: 10px;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        font-weight: 800;
    }}
    h3 {{
        font-size: 9pt;
        color: #0f172a;
        margin-top: 8px;
        margin-bottom: 4px;
        font-weight: 700;
    }}
    p {{
        margin: 0 0 6px 0;
        text-align: justify;
    }}
    ul, ol {{
        margin: 3px 0 6px 0;
        padding-left: 16px;
    }}
    li {{
        margin-bottom: 2.5px;
    }}

    /* STATS ROW */
    .stats-container {{
        display: flex;
        gap: 8px;
        margin-bottom: 8px;
    }}
    .stat-card {{
        flex: 1;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        padding: 5px 8px;
        text-align: center;
    }}
    .stat-num {{
        font-size: 12pt;
        font-weight: 800;
        color: #047857;
        line-height: 1.1;
    }}
    .stat-label {{
        font-size: 6.8pt;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        margin-top: 2px;
    }}

    /* FEATURE CARDS */
    .feature-card {{
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        padding: 8px 10px;
        margin-bottom: 8px;
    }}
    .feature-card-primary {{
        background: #f0fdf4;
        border-color: #bbf7d0;
    }}
    .feature-badge {{
        display: inline-block;
        font-size: 7pt;
        font-weight: 700;
        padding: 1.5px 6px;
        border-radius: 3px;
        margin-bottom: 3px;
        text-transform: uppercase;
    }}

    /* TABLE */
    table.data-table {{
        width: 100%;
        border-collapse: collapse;
        font-size: 7.8pt;
        margin: 6px 0 8px 0;
    }}
    table.data-table th {{
        background-color: #f1f5f9;
        color: #334155;
        font-weight: 700;
        text-align: left;
        padding: 5px 7px;
        border: 1px solid #cbd5e1;
    }}
    table.data-table td {{
        padding: 4.5px 7px;
        border: 1px solid #cbd5e1;
        vertical-align: top;
    }}
    table.data-table tr:nth-child(even) {{
        background-color: #f8fafc;
    }}

    .badge-git {{
        display: inline-block;
        padding: 1px 5px;
        font-size: 6.8pt;
        font-weight: 700;
        border-radius: 3px;
        text-transform: uppercase;
    }}
    .bg-feat {{ background-color: #dcfce7; color: #15803d; border: 1px solid #86efac; }}
    .bg-fix {{ background-color: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }}
    .bg-style {{ background-color: #e0f2fe; color: #0369a1; border: 1px solid #7dd3fc; }}

    /* IMPACT BOX */
    .impact-box {{
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        padding: 8px 12px;
        margin-bottom: 12px;
    }}

    .footer-doc {{
        border-top: 1px solid #e2e8f0;
        padding-top: 6px;
        margin-top: 18px;
        font-size: 7.5pt;
        color: #94a3b8;
        display: flex;
        justify-content: space-between;
    }}

    .page-break-exact {{
        page-break-after: always;
        break-after: page;
    }}
</style>
</head>
<body>

<!-- ==================== HALAMAN 1 ==================== -->
<div class="page-break-exact">
    <!-- KOP SURAT -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="header-logo">
                {'<img src="data:image/png;base64,' + logo_b64 + '" alt="IKATWI Logo">' if logo_b64 else ''}
            </td>
            <td class="header-text">
                <div class="header-org">Ikatan Terapis Wicara Indonesia (IKATWI)</div>
                <div class="header-sub">TIM PENGEMBANGAN TEKNOLOGI INFORMASI & SISTEM APLIKASI WEB</div>
                <div class="header-address">Sekretariat Pusat IKATWI &bull; Sistem Informasi Manajemen Anggota & Organisasi &bull; https://ikatwi.or.id</div>
            </td>
        </tr>
    </table>

    <!-- METADATA DOKUMEN -->
    <div class="doc-meta">
        <div class="doc-title">Laporan Pembaruan & Rilis Sistem Aplikasi (Oktober 2026)</div>
        <div class="meta-grid">
            <div class="meta-item"><strong>No. Dokumen:</strong> REP-IT/IKATWI/2026/10-01</div>
            <div class="meta-item"><strong>Periode Rilis:</strong> 01 &ndash; 31 Oktober 2026</div>
            <div class="meta-item"><strong>Tanggal Terbit:</strong> 02 November 2026</div>
            <div class="meta-item"><strong>Status:</strong> Resmi / Selesai (Production)</div>
        </div>
    </div>

    <!-- 1. RINGKASAN EKSEKUTIF -->
    <h2>1. Ringkasan Eksekutif</h2>
    <p>
        Pada bulan Oktober 2026, pengembangan sistem aplikasi <strong>IKATWI</strong> difokuskan pada penegakan tata kelola keorganisasian, penertiban administrasi keanggotaan berbasis AD/ART, serta modernisasi alur ubah profil pengguna. Seluruh modul telah diuji dan dirilis secara penuh ke server produksi.
    </p>

    <!-- STATISTIK RILIS -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-num">5</div>
            <div class="stat-label">Total Commit Git</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">2</div>
            <div class="stat-label">Pilar Modul Utama</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">5</div>
            <div class="stat-label">Standar Alasan SOP</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">100%</div>
            <div class="stat-label">Status Penerapan</div>
        </div>
    </div>

    <!-- 2. RINCIAN PEMBARUAN UTAMA: MODUL A -->
    <h2>2. Rincian Pembaruan Fitur Utama</h2>

    <div class="feature-card feature-card-primary">
        <div class="feature-badge" style="background:#dcfce7; color:#15803d; border:1px solid #86efac;">
            Fitur Utama 1 &bull; 19 Oktober 2026
        </div>
        <h3 style="margin-top:2px; color:#065f46;">
            A. Tata Kelola Keaktifan Anggota (Deactivation & SOP Re-Registration)
        </h3>
        <p>
            Memberikan wewenang administratif terstruktur bagi Admin Pusat & Admin Wilayah (DPW) untuk menonaktifkan dan mereaktivasi status keanggotaan dengan alur pencatatan audit yang sah:
        </p>
        <ul>
            <li><strong>Skema Database Baru (Migration):</strong> Penambahan kolom pelacakan keaktifan pada tabel <code>users</code>:
                <ul>
                    <li><code>is_active</code> (boolean) &mdash; Flag status aktif/non-aktif akun.</li>
                    <li><code>alasan_nonaktif</code> (enum) &mdash; Kategori alasan resmi penonaktifan.</li>
                    <li><code>catatan_nonaktif</code> (text) &mdash; Catatan spesifik alasan penonaktifan.</li>
                    <li><code>nonaktif_at</code> &amp; <code>nonaktif_by</code> &mdash; Waktu dan admin pelaksana penonaktifan.</li>
                </ul>
            </li>
            <li><strong>5 Alasan Penonaktifan Baku (Sesuai AD/ART):</strong>
                <ol>
                    <li><em>Permintaan Sendiri</em> &mdash; Anggota mengajukan non-aktif sukarela.</li>
                    <li><em>Pelanggaran Kode Etik / AD-ART</em> &mdash; Berdasarkan keputusan dewan etik.</li>
                    <li><em>Cuti / Nonaktif Sementara</em> &mdash; Mengambil masa rehat profesi atau pendidikan.</li>
                    <li><em>Nonaktif Karena Tunggakan Iuran</em> &mdash; Penangguhan akibat kewajiban iuran tertunggak.</li>
                    <li><em>Meninggal Dunia</em> &mdash; Penutupan akun anggota yang telah berpulang.</li>
                </ol>
            </li>
            <li><strong>Proteksi Login & SOP Re-registrasi:</strong> Akun non-aktif dicegah masuk sistem. Tampilan login menyajikan pesan ramah pengguna mengenai alasan penonaktifan beserta prosedur SOP pendaftaran ulang.</li>
            <li><strong>Dashboard & Monitoring Pengurus:</strong>
                <ul>
                    <li>Ringkasan visual: <em>Total Anggota</em>, <em>Anggota Aktif</em>, dan <em>Anggota Non-Aktif</em>.</li>
                    <li>Filter status keaktifan dan kategori alasan pada daftar direktori anggota.</li>
                    <li>Modal dialog penonaktifan dengan alasan wajib dan tombol <strong>Aktifkan Kembali</strong>.</li>
                </ul>
            </li>
            <li><strong>Verifikasi Publik:</strong> Sinkronisasi status keaktifan anggota pada halaman direktori pencarian publik.</li>
        </ul>
    </div>

    <div class="footer-doc">
        <div>Dokumen Resmi IKATWI &bull; Sistem Informasi Manajemen Organisasi</div>
        <div>Halaman 1 dari 2</div>
    </div>
</div>

<!-- ==================== HALAMAN 2 ==================== -->
<div>
    <!-- PAGE 2 HEADER -->
    <div class="page-header-mini">
        <div>IKATAN TERAPIS WICARA INDONESIA (IKATWI) &bull; DIVISI PENGEMBANGAN IT</div>
        <div>Laporan Rilis Sistem &bull; Oktober 2026 (Hal. 2)</div>
    </div>

    <!-- MODUL B -->
    <div class="feature-card">
        <div class="feature-badge" style="background:#e0f2fe; color:#0369a1; border:1px solid #7dd3fc;">
            Fitur Utama 2 &bull; 08 Oktober 2026
        </div>
        <h3 style="margin-top:2px; color:#0f172a;">
            B. Modernisasi & Keamanan Modul Edit Data Anggota (User Edit Module)
        </h3>
        <p>
            Meningkatkan akurasi data profil, keamanan penanganan file, dan kenyamanan antarmuka pengguna pada form edit profil:
        </p>
        <ul>
            <li><strong>Input Nomor Telepon/WhatsApp:</strong> Penambahan kolom <code>phone</code> pada form edit dan controller untuk kemudahan koordinasi organisasi.</li>
            <li><strong>Live Preview Foto Profil:</strong> Menampilkan pratinjau gambar foto profil secara instan sebelum berkas disimpan ke server.</li>
            <li><strong>Indikator Pintar Masa Berlaku STR:</strong> Sistem mendeteksi tanggal kedaluwarsa STR (<code>date_exprd</code>) secara otomatis dan memberi badge: <span style="color:#065f46; font-weight:bold;">STR Aktif</span>, <span style="color:#92400e; font-weight:bold;">Segera Berakhir (&le; 90 hari)</span>, atau <span style="color:#991b1b; font-weight:bold;">STR Kedaluwarsa</span>.</li>
            <li><strong>Toggle Password Visibility:</strong> Ikon mata interaktif untuk menampilkan/menyembunyikan password baru dan konfirmasi password.</li>
            <li><strong>Manajemen Berkas & Garbage Collection:</strong> Otomatis menghapus file foto lama di <code>public/storage/users</code> saat diganti, dilengkapi validasi ketat (JPEG, PNG, JPG, WEBP & maksimal 2 MB).</li>
            <li><strong>Perbaikan Visual Tombol Unggah:</strong> Memperbaiki kontras tombol upload foto agar tetap berlatar belakang biru solid tegas dan teks putih saat status <em>active/focus/hover</em>.</li>
        </ul>
    </div>

    <!-- 3. LOG GIT COMMIT -->
    <h2>3. Catatan Rilis & Log Git Commit (Oktober 2026)</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Tanggal & Waktu</th>
                <th style="width: 11%;">Commit ID</th>
                <th style="width: 8%;">Tipe</th>
                <th style="width: 26%;">Komponen / File</th>
                <th style="width: 40%;">Ringkasan Pembaruan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>19 Okt 2026, 08:28</td>
                <td><code>e865a5a9</code></td>
                <td><span class="badge-git bg-feat">FEAT</span></td>
                <td>UserController, Migrations, Index.jsx</td>
                <td>Fitur penonaktifan & reaktivasi anggota, 5 alasan terstandarisasi, filter keaktifan, dan SOP re-registrasi.</td>
            </tr>
            <tr>
                <td>08 Okt 2026, 10:55</td>
                <td><code>06f8fb6b</code></td>
                <td><span class="badge-git bg-fix">FIX</span></td>
                <td>Edit.jsx (CSS & State)</td>
                <td>Menjaga tombol pilih foto tetap terlihat dengan background biru solid dan teks putih saat status active/focus.</td>
            </tr>
            <tr>
                <td>08 Okt 2026, 10:52</td>
                <td><code>5d50c212</code></td>
                <td><span class="badge-git bg-style">STYLE</span></td>
                <td>Edit.jsx (SVG Avatar)</td>
                <td>Peningkatan kontras avatar profil SVG sharp fallback dan tombol aksi utama.</td>
            </tr>
            <tr>
                <td>08 Okt 2026, 10:37</td>
                <td><code>284fa0b9</code></td>
                <td><span class="badge-git bg-fix">FIX</span></td>
                <td>Edit.jsx (Upload Card)</td>
                <td>Perbaikan bug preview foto profil yang rusak dan modernisasi layout kartu upload.</td>
            </tr>
            <tr>
                <td>08 Okt 2026, 10:02</td>
                <td><code>8a069d86</code></td>
                <td><span class="badge-git bg-feat">FEAT</span></td>
                <td>UserController & Edit Form</td>
                <td>Upgrade edit user: input no telepon, live preview foto, badge STR, toggle password, dan upload aman.</td>
            </tr>
        </tbody>
    </table>

    <!-- 4. DAMPAK & REKOMENDASI -->
    <h2>4. Dampak Operasional & Rekomendasi Lanjutan</h2>
    <div class="impact-box">
        <ul style="margin: 0; padding-left: 15px;">
            <li><strong>Integritas Database:</strong> Data keanggotaan terverifikasi secara real-time dan bebas dari data ganda/ilegal.</li>
            <li><strong>Ketertiban Iuran & AD/ART:</strong> Pengurus memiliki instrumen legal untuk penegakan iuran tanpa menghapus histori anggota.</li>
            <li><strong>Efisiensi Storage:</strong> Mekanisme pembersihan berkas lama berhasil mencegah pembengkakan ruang penyimpanan hosting server.</li>
            <li><strong>Rekomendasi Tindak Lanjut:</strong> Sosialisasi panduan SOP penonaktifan & reaktivasi kepada seluruh Admin Wilayah (DPW).</li>
        </ul>
    </div>

    <div class="footer-doc">
        <div>Dokumen Resmi IKATWI &bull; Sistem Informasi Manajemen Organisasi</div>
        <div>Halaman 2 dari 2 &bull; Periode Laporan: Oktober 2026</div>
    </div>
</div>

</body>
</html>
"""

with open("laporan_update_oktober_2026.html", "w", encoding="utf-8") as f:
    f.write(html_content)

print("laporan_update_oktober_2026.html generated successfully")
