<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tanda Bukti Pendaftaran Peserta Ujian berbasis cbt -LPMQ</title>
    <style>
        @page{
            margin: 18px 22px;
        }
        body{
            font-family: Arial, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #111827;
            margin: 0;
            padding: 0;            
        }
        table{
            width: 100%;
            border-collapse: collapse;
        }
        .box-table{
            border: 1px solid #4B5563;
        }
        .box-table th, .box-table td{
            border: 1px solid #4B5563;
            padding: 6px 8px;
            vertical-align: middle;
        }
        .section-header{
            background-color: #F3F4F6;
            font-weight: bold;
            font-size: 11.5px;
            text-align: left;
            padding: 6px 8px;
            border: 1px solid #4B5563;
        }
        .label-cell{
            width: 34%;
            text-align: right;
            font-weight: normal;
            color: #1F2937;
            background-color: #FFFFFF;
       }
       .value-cell{
            width: 66%;
            text-align: left;
            color: #111827;
       }
    </style>
</head>
<body>
    <table style="margin-buttom: 8px; font-size: 9.5px; color: #374151">
        <tr>
            <td style="text-align: left;">{{ now()->format('d/m/y,H:i') }}Wib</td>
            <td style="text-align: right;">Tanda Bukti Peserta Ujian: {{ $peserta->NIK ?? '- '}} | {{ strtoupper( $peserta->nama ?? '') }}</td>
        </tr>
    </table>

    <table style="margin-buttom: 10px;">
        <tr>
            <td style="width: 56px; vertical-align: top;">
                <img src="{{ public_path('asset/images/kemenag.png') }}" alt="Kemenag Logo Lpmq" style="width: 48px; height: auto">
            </td>
            <td style="vertical-align: top; padding-left: 6px">
                <div style="font-size: 12px; font-weight: bold; color: #111827">
                    Pelaksanaan Ujian Kemenag Lpmq
                </div>
                <div style="font-size: 12.5px; font-weight: bold; color: #111827; margin-top: 2px">
                    Lajnah Pentahsihan Mushaf Al- Q'uran
                </div>
                <div style="font-size: 11px; font-weight: bold; color: #111827; margin-top:2px">
                    Kementrian Agama Republik Indonesia
                </div>
            </td>
            <td style="width: 34%; vertical-align: top; text-align: right; font-size: 9.5px; line-height: 1.35; color:#1F2937">
                Dokumen Ini Resmi dikeluarkan oleh <br><strong>Lajnah Pentahsihan Mushaf Al-Qur'an</strong> <br> melalui https://lajnah.kemenag.go.id/
            </td>
        </tr>
    </table>

    <table class="box-table" style="margin-bottom: 12px">
        <tr>
            <td style="width: 78%; padding: 8px 10px">
                <div style="font-size: 13px; font-weight: bold; text-transform: uppercase;">
                    TANDA BUKTIPESERTA UJIAN BERBASIS CBT
                </div>
                <div style="font-size: 12px; font-weight: normal; margin-top: 2px;">
                    Tahun 2027
                </div>
            </td>
                <td style="width: 22%; text-align: center; padding: 8px 10px">
                    <div style="font-size: 12px">Lembar</div>
                    <div style="font-size: 12px; font-weight: bold; margin-top:2px;">1 dari 1</div>
                </td>
        </tr>
    </table>

    <table class="box-table" style="margin-buttom: 14px;">
        <tr>
            <th class="section-header">Info Pendaftaran</th>
        </tr>
        <tr>
            <td style="padding: 7px 10px">
                <div style="font-size: 10px; color: #4B5563; margin-buttom: 4px;">Waktu Saat di daftarkan</div>
                <div style="font-size: 11.5px; font-weight: bold; color: #111827">
                    {{ $peserta->created_at ? \Carbon\Carbon::parse($peserta->created_at)->translatedFormat('d F Y \p\k. H:i:s'). 'WIB' : '-' }}
                </div>
            </td>
        </tr>
    </table>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 51%; vertical-align: top; padding-right: 8px">
                <table class="box-table">
                    <tr>
                        <th colspan="2" class="section-header">Biodata Peserta</th>
                    </tr>
                    <tr>
                        <td class="label-cell">NIK peserta</td>
                        <td class="value-cell" style="font-weight: bold; text-transform: uppercase;">
                            {{ $peserta->NIK ?? '-' }}
                        </td>
                    <tr>
                        <td class="label-cell">NAMA PESERTA</td>
                        <td class="value-cell" style="font-weight: bold; text-transform: uppercase;">
                            {{ $peserta->nama ?? '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">PASSWORD</td>
                        <td class="value-cell" style="font-weight: bold; text-transform: uppercase;">
                            {{ $peserta->password_plain ?? '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">Jenis Kelamin</td>
                        <td class="value-cell">
                            {{ $peserta->jenis_kelamin?? '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">Tanggal Lahir</td>
                        <td class="value-cell">
                            {{ $peserta->tanggal_lahir ? \Carbon\Carbon::parse($peserta->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">Posisi Pekerjaan</td>
                        <td class="value-cell">
                            {{ $peserta->posisi ?? '-'}}
                        </td>
                    </tr>                   
                </table>
            </td>
            <td style="width: 49%; vertical-align: top; padding-left: 8px;">
                <table class="box-table">
                    <tr>
                        <th class="section-header">
                            <table style="width: 100%; border: none;">
                                <tr>
                                    <td style="border: none; padding: 0; font-weight: bold; font-size: 11.5px;">Identitas Peserta</td>
                                    <td style="border: none; paddinh: 0; text-align: right; font-style: italic; font-weight: normal; font-size: 10px; color: #4B5563">Saat pendataan</td>
                                </tr>
                            </table>
                        </th>
                    </tr>
                    <tr>
                        <td style="padding: 10px 10px; line-height: 1.45; font-size: 10.5px; text-align: justify;">
                            <strong>Keterangan:</strong> Silahkan Cek Kembali data-data anda yang sudah terdaftar di sistem ujian berbasis komputer ini sebelum dilaksanakannya ujian. Jika terlanjur dan salah pada saat ujian berlangsung, maka data tidak bisa diubah dan nilai sudah tersubmit secara mutlak
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>