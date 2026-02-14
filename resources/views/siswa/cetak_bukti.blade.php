<!DOCTYPE html>
<html>
<head>
    <title>Bukti Kelulusan - {{ $ppdb->nama_lengkap }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; }
        .header { text-align: center; border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { width: 80px; height: auto; position: absolute; left: 0; top: 0; }
        .judul { font-size: 14pt; font-weight: bold; text-decoration: underline; text-align: center; margin-bottom: 20px; }
        .nomor { text-align: center; margin-top: -20px; margin-bottom: 30px; }
        .content { margin-left: 30px; margin-right: 30px; }
        
        /* Layout Foto & Biodata */
        .container-bio { position: relative; }
        .foto-profil { 
            position: absolute; 
            top: 0; 
            right: 0; 
            width: 3cm; 
            height: 4cm; 
            border: 1px solid #000; 
            object-fit: cover;
        }
        
        table.biodata td { vertical-align: top; padding: 5px; }
        .ttd { float: right; text-align: center; margin-top: 50px; width: 200px; }
    </style>
</head>
<body>

    <div class="header">
        <h2 style="margin:0">PANITIA PENERIMAAN PESERTA DIDIK BARU (PPDB)</h2>
        <h1 style="margin:0">MTs IBNU SINA</h1>
        <p style="margin:0; font-size: 10pt;">Alamat: Jl. Pendidikan No. 123, Kecamatan Cikalong, Kabupaten Tasikmalaya</p>
        <p style="margin:0; font-size: 10pt;">Website: www.mtsibnusina.sch.id | Email: info@mtsibnusina.sch.id</p>
    </div>

    <div class="judul">SURAT KETERANGAN LULUS</div>
    <div class="nomor">Nomor: {{ $ppdb->id }}/PPDB/MTs/{{ date('Y') }}</div>

    <div class="content">
        <p>Berdasarkan hasil seleksi administrasi dan verifikasi data Calon Peserta Didik Baru Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}, dengan ini Kepala MTs Ibnu Sina menerangkan bahwa:</p>

        <div class="container-bio">
            
            @if($ppdb->file && $ppdb->file->pas_foto)
                <img src="{{ public_path('storage/' . $ppdb->file->pas_foto) }}" class="foto-profil">
            @else
                <div class="foto-profil" style="display:flex; align-items:center; justify-content:center; font-size:10px;">
                    Tidak Ada Foto
                </div>
            @endif

            <table class="biodata" width="70%">
                <tr>
                    <td width="130">Nama Lengkap</td>
                    <td width="10">:</td>
                    <td><strong>{{ strtoupper($ppdb->nama_lengkap) }}</strong></td>
                </tr>
                <tr>
                    <td>NISN</td>
                    <td>:</td>
                    <td>{{ $ppdb->nisn }}</td>
                </tr>
                <tr>
                    <td>Tempat, Tgl Lahir</td>
                    <td>:</td>
                    <td>{{ $ppdb->tempat_lahir }}, {{ \Carbon\Carbon::parse($ppdb->tanggal_lahir)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td>{{ $ppdb->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <td>Asal Sekolah</td>
                    <td>:</td>
                    <td>{{ $ppdb->asal_sekolah }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td>{{ $ppdb->alamat }}</td>
                </tr>
            </table>
        </div>

        <p>Dinyatakan:</p>
        
        <div style="border: 2px solid black; padding: 5px; text-align: center; font-weight: bold; font-size: 18pt; margin: 10px 0;">
            LULUS / DITERIMA
        </div>

        <p>Peserta didik yang dinyatakan lulus <strong>WAJIB</strong> melakukan daftar ulang dengan membawa bukti surat ini dan berkas asli lainnya pada jadwal yang telah ditentukan.</p>
        <p>Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

        <div class="ttd">
            <p>Tasikmalaya, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Kepala Madrasah,</p>
            <br>
            <p style="font-weight: bold; text-decoration: underline;">Dede Muhamad S, S.Pd.I</p>
            <p>NIP. 1928371928371</p>
        </div>
    </div>

</body>
</html>