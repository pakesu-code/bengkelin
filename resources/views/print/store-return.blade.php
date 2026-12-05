<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Retur/Penukaran - {{ $transaction->invoice_code }}</title>
    <style>
        /* RESET STYLES */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 11px; 
            line-height: 1.2;
            background-color: #f5f5f5;
            padding: 20px;
        }

        /* THERMAL CONTAINER (80mm standard) */
        .receipt-container {
            background-color: white;
            width: 80mm;
            margin: 0 auto;
            padding: 8mm 5mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        .dashed-line { border-bottom: 1px dashed black; margin: 6px 0; }
        .double-line { border-bottom: 3px double black; margin: 6px 0; }
        
        .header h1 { font-size: 15px; margin-bottom: 2px; }
        .header p { font-size: 10px; margin-bottom: 1px; }

        .type-badge {
            display: inline-block;
            padding: 3px 8px;
            border: 1px solid black;
            font-weight: bold;
            font-size: 11px;
            margin: 6px 0;
            text-transform: uppercase;
        }

        .info-table, .item-table { width: 100%; border-collapse: collapse; margin: 6px 0; }
        .info-table td { font-size: 10px; vertical-align: top; }
        
        .item-table th { text-align: left; font-size: 10px; border-bottom: 1px dashed black; padding-bottom: 4px; }
        .item-table td { padding: 4px 0; vertical-align: top; }
        
        .total-section { margin-top: 6px; }
        .total-row { display: flex; justify-content: space-between; padding: 2px 0; }
        .grand-total { font-size: 13px; margin: 4px 0; padding: 4px 0; border-top: 1px dashed black; border-bottom: 1px dashed black; }

        .signature-block {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
        }

        .footer { font-size: 9px; margin-top: 15px; color: #555; }

        /* PRINT LOGIC */
        @media print {
            body { background: white; padding: 0; }
            .receipt-container { width: 100%; box-shadow: none; padding: 4mm; }
            @page { margin: 0; size: auto; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <!-- Tombol cetak & tutup -->
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: bold;">KLIK CETAK STRUK RETUR</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #6b7280; color: #fff; border: none; border-radius: 6px; margin-left: 10px;">TUTUP JENDELA</button>
    </div>

    <div class="receipt-container">
        <!-- HEADER -->
        <div class="header text-center">
            <h1 class="uppercase">{{ config('bengkel.name', 'Bengkel Onderdil') }}</h1>
            <p>{{ config('bengkel.tagline', 'Sparepart & Service Motor/Mobil') }}</p>
            <p>{{ config('bengkel.address', 'Jl. Basin Klaten') }} • Telp: {{ config('bengkel.phone', '081-8888-9999') }}</p>
            <div class="type-badge">
                @switch($transaction->type)
                    @case('SALES_RETURN') BUKTI RETUR PENJUALAN @break
                    @case('ITEM_EXCHANGE') BUKTI PENUKARAN BARANG @break
                    @case('PURCHASE_RETURN') BUKTI RETUR SUPPLIER @break
                    @case('WARRANTY_CLAIM') BUKTI KLAIM GARANSI @break
                    @default BUKTI RETUR TRANSAKSI
                @endswitch
            </div>
        </div>

        <div class="dashed-line"></div>

        <!-- INFO -->
        <table class="info-table">
            <tr>
                <td>Tgl: {{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-right">No: {{ $transaction->invoice_code }}</td>
            </tr>
            <tr>
                <td>Kasir: {{ $transaction->cashier->name ?? 'Admin' }}</td>
                <td class="text-right">Metode: {{ $transaction->payment_method }}</td>
            </tr>
            @if($transaction->customer)
            <tr>
                <td colspan="2" class="font-bold uppercase" style="padding-top: 3px;">Pelanggan: {{ $transaction->customer->name }}</td>
            </tr>
            @endif
        </table>

        <div class="dashed-line"></div>

        <!-- ITEMS -->
        <div class="font-bold uppercase text-center" style="font-size: 10px; margin-bottom: 4px;">Detail Item Transaksi</div>
        <table class="item-table">
            @foreach($transaction->items as $item)
            <tr>
                <td colspan="3" class="uppercase font-bold">{{ $item->item_name }}</td>
            </tr>
            <tr>
                <td width="40%">{{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}</td>
                <td width="10%"></td>
                <td width="50%" class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>

        <div class="dashed-line"></div>

        <!-- TOTALS & NOTES -->
        <div class="total-section">
            <div class="total-row grand-total font-bold">
                <span>TOTAL TRANSAKSI</span>
                <span>Rp {{ number_format($transaction->final_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- KETERANGAN / CATATAN -->
        @if($transaction->notes)
        <div style="margin-top: 6px; font-size: 9px; background: #f9f9f9; padding: 4px; border: 1px solid #ddd;">
            <div class="font-bold uppercase">Catatan / Alasan:</div>
            <div>{{ $transaction->notes }}</div>
        </div>
        @endif

        <div class="dashed-line"></div>

        <!-- JURNAL AUDIT SINGKAT -->
        @if($transaction->journalEntries && $transaction->journalEntries->count() > 0)
        <div style="font-size: 8px; margin-top: 6px;">
            <div class="font-bold uppercase text-center mb-1">Pencatatan Jurnal Otomatis</div>
            @foreach($transaction->journalEntries as $entry)
                <div style="display: flex; justify-content: space-between;">
                    <span>{{ $entry->type === 'DEBIT' ? '[DR]' : '[CR]' }} {{ $entry->account->code ?? '' }} {{ substr($entry->account->name ?? '', 0, 18) }}</span>
                    <span>Rp {{ number_format($entry->amount, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
        @endif

        <!-- TANDA TANGAN -->
        <div class="signature-block">
            <div>
                <p>Petugas/Kasir</p>
                <br><br>
                <p>({{ $transaction->cashier->name ?? 'Kasir' }})</p>
            </div>
            <div>
                <p>Pelanggan</p>
                <br><br>
                <p>({{ $transaction->customer->name ?? 'Customer' }})</p>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer text-center">
            <p>*** DOKUMEN BUKTI SAH RETUR ***</p>
            <p style="margin-top: 6px; opacity: 0.4;">ID: {{ strtoupper(md5($transaction->invoice_code)) }}</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
