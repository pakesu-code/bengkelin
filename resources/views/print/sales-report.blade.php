<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penjualan</title>
    <style>
        /* RESET STYLES */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            font-size: 12px; 
            line-height: 1.4;
            background-color: #f5f5f5;
            padding: 20px;
        }

        /* A4 CONTAINER */
        .report-container {
            background-color: white;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 20mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        
        .header { margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { font-size: 20px; margin-bottom: 5px; }
        .header p { font-size: 12px; margin-bottom: 2px; }

        .report-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .filter-info { margin-bottom: 15px; font-size: 12px; }
        .filter-info table { width: 50%; }
        .filter-info td { padding: 2px 5px; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { 
            border: 1px solid #000; 
            padding: 8px; 
            font-size: 11px;
        }
        .data-table th { 
            background-color: #f0f0f0; 
            text-align: center;
            font-weight: bold;
        }

        .footer { font-size: 10px; margin-top: 50px; text-align: right; }
        .signature { margin-top: 50px; width: 200px; float: right; text-align: center; }
        .signature-line { margin-top: 60px; border-top: 1px solid #000; padding-top: 5px; }
        
        .clearfix::after { content: ""; clear: both; display: table; }

        /* PRINT LOGIC */
        @media print {
            body { background: white; padding: 0; }
            .report-container { width: 100%; height: auto; box-shadow: none; padding: 0; margin: 0; }
            @page { margin: 15mm; size: A4 portrait; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #000; color: #fff; border: none; border-radius: 5px;">KLIK CETAK LAPORAN</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #ccc; color: #000; border: none; border-radius: 5px; margin-left: 10px;">TUTUP JENDELA</button>
    </div>

    <div class="report-container">
        <!-- HEADER -->
        <div class="header text-center">
            <h1 class="uppercase">Bengkel Onderdil</h1>
            <p>Sparepart & Service Motor/Mobil</p>
            <p>Jl. Bengkel No. 88, Jakarta</p>
            <p>Telp: 021-8888-9999</p>
        </div>

        <div class="report-title">
            LAPORAN PENJUALAN
        </div>

        <div class="filter-info">
            <table>
                <tr>
                    <td width="100"><strong>Tipe Transaksi</strong></td>
                    <td width="10">:</td>
                    <td>{{ $filterType ? str_replace('_', ' ', $filterType) : 'Semua Tipe' }}</td>
                </tr>
                <tr>
                    <td><strong>Periode</strong></td>
                    <td>:</td>
                    <td>
                        @if($dateStart && $dateEnd)
                            {{ \Carbon\Carbon::parse($dateStart)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($dateEnd)->format('d/m/Y') }}
                        @elseif($dateStart)
                            Sejak {{ \Carbon\Carbon::parse($dateStart)->format('d/m/Y') }}
                        @elseif($dateEnd)
                            Sampai {{ \Carbon\Carbon::parse($dateEnd)->format('d/m/Y') }}
                        @else
                            Keseluruhan
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Tanggal Cetak</strong></td>
                    <td>:</td>
                    <td>{{ now()->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="20%">No. Invoice</th>
                    <th width="20%">Pelanggan</th>
                    <th width="15%">Tipe</th>
                    <th width="10%">Status</th>
                    <th width="15%">Total (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php $totalAmount = 0; @endphp
                @forelse($transactions as $index => $trx)
                    @php 
                        if ($trx->status === 'PAID') {
                            $totalAmount += $trx->final_amount; 
                        }
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">{{ $trx->invoice_code }}</td>
                        <td>{{ $trx->customer->name ?? 'Umum' }}</td>
                        <td class="text-center">{{ str_replace('_', ' ', $trx->type) }}</td>
                        <td class="text-center">{{ $trx->status }}</td>
                        <td class="text-right">{{ number_format($trx->final_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data transaksi yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-right">TOTAL PENDAPATAN (PAID)</th>
                    <th class="text-right">{{ number_format($totalAmount, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        <div class="clearfix">
            <div class="signature">
                <p>Jakarta, {{ now()->format('d F Y') }}</p>
                <p>Mengetahui,</p>
                <br><br><br>
                <div class="signature-line">Admin / Manajer</div>
            </div>
        </div>

    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
