<table>
    <thead>
        <tr>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold; text-align: center;">No</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">No Anggota</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Nama Lengkap</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">NIK</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Email</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">No. HP / WhatsApp</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">DPW (Provinsi)</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">DPC (Kota/Kab)</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold; text-align: center;">Status Keaktifan</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Alasan Nonaktif</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Jenjang Pendidikan</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Institusi Pendidikan</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">No. STR</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Masa Berlaku STR</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Status Kepegawaian</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Jenis Unit Kerja</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Nama Instansi / Faskes</th>
            <th style="background-color: #059669; color: #ffffff; font-weight: bold;">Alamat Tempat Kerja</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $index => $user)
            @php
                $isActive = ($user->is_active === true || $user->is_active === null || $user->is_active === 1 || $user->is_active === '1');
                $statusKeaktifan = $isActive ? 'Aktif' : 'Non-Aktif';
                
                $alasanMap = [
                    'permintaan_sendiri' => 'Permintaan Sendiri',
                    'pelanggaran'        => 'Pelanggaran Kode Etik / AD-ART',
                    'cuti'               => 'Cuti / Nonaktif Sementara',
                    'nonaktif_iuran'     => 'Nonaktif Karena Tunggakan Iuran',
                    'meninggal_dunia'    => 'Meninggal Dunia',
                ];
                $alasanText = !$isActive ? ($alasanMap[$user->alasan_nonaktif] ?? ($user->alasan_nonaktif ?? '-')) : '-';
            @endphp
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: left;">{{ $user->no_anggota ?? '-' }}</td>
                <td>{{ $user->name ?? '-' }}</td>
                <td style="mso-number-format:'\@';">{{ $user->nik ?? '-' }}</td>
                <td>{{ $user->email ?? '-' }}</td>
                <td style="mso-number-format:'\@';">{{ $user->phone ?? '-' }}</td>
                <td>{{ $user->province->name ?? '-' }}</td>
                <td>{{ $user->city->name ?? '-' }}</td>
                <td style="text-align: center; color: {{ $isActive ? '#047857' : '#b91c1c' }}; font-weight: bold;">
                    {{ $statusKeaktifan }}
                </td>
                <td>{{ $alasanText }}</td>
                <td>{{ $user->pendidikan ?? '-' }}</td>
                <td>{{ $user->istitusi ?? '-' }}</td>
                <td style="mso-number-format:'\@';">{{ $user->no_str ?? '-' }}</td>
                <td>{{ $user->date_exprd ?? '-' }}</td>
                <td>{{ $user->kepegawaian ?? '-' }}</td>
                <td>{{ $user->bekerja ?? '-' }}</td>
                <td>{{ $user->lokasi_pekerjaan ?? '-' }}</td>
                <td>{{ $user->alamat_tempat_bekerja ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
