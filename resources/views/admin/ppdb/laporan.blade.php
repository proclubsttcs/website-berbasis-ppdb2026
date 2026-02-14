<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Siswa PPDB</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { bg-color: #f2f2f2; text-align: center; font-weight: bold; }
        .header { text-align: center; margin-bottom: 30px; }
        .status-lulus { color: green; font-weight: bold; }
        .status-tolak { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2 style="margin:0">LAPORAN PENERIMAAN PESERTA DIDIK BARU (PPDB)</h2>
        <h3 style="margin:5px 0">MTs IBNU SINA - TAHUN {{ $tahun }}</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NISN</th>
                <th width="25%">Nama Lengkap</th>
                <th width="15%">Asal Sekolah</th>
                <th width="10%">JK</th>
                <th width="15%">Tanggal Daftar</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $d)
            <tr>
                <td style="text-align:center">{{ $index + 1 }}</td>
                <td>{{ $d->nisn }}</td>
                <td>{{ strtoupper($d->nama_lengkap) }}</td>
                <td>{{ $d->asal_sekolah }}</td>
                <td style="text-align:center">{{ $d->jenis_kelamin }}</td>
                <td>{{ $d->created_at->format('d-m-Y') }}</td>
                <td style="text-align:center">
                    @if($d->status == 'approved') 
                        <span class="status-lulus">DITERIMA</span>
                    @elseif($d->status == 'rejected')
                        <span class="status-tolak">DITOLAK</span>
                    @else
                        PENDING
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center">Belum ada pendaftar tahun ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right; margin-right: 50px;">
        <p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>
        <br><br><br>
        <p>( Panitia PPDB )</p>
    </div>

</body>
</html>