<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk - {{ $transaction->invoice_code }}</title>
    <style>
        /* RESET STYLES */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 12px; 
            line-height: 1.2;
            background-color: #f5f5f5;
            padding: 20px;
        }

        /* THERMAL CONTAINER (80mm standard) */
        .receipt-container {
            background-color: white;
            width: 80mm;
            margin: 0 auto;
            padding: 10mm 5mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        .dashed-line { border-bottom: 1px dashed black; margin: 8px 0; }
        
        .header h1 { font-size: 16px; margin-bottom: 2px; }
        .header p { font-size: 10px; margin-bottom: 1px; }

        .info-table, .item-table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        .info-table td { font-size: 10px; vertical-align: top; }
        
        .item-table th { text-align: left; font-size: 10px; border-bottom: 1px dashed black; padding-bottom: 5px; }
        .item-table td { padding: 5px 0; vertical-align: top; }
        
        .total-section { margin-top: 10px; }
        .total-row { display: flex; justify-content: space-between; padding: 2px 0; }
        .grand-total { font-size: 14px; margin: 5px 0; padding: 5px 0; border-top: 1px dashed black; border-bottom: 1px dashed black; }

        .footer { font-size: 9px; margin-top: 20px; color: #555; }

        /* PRINT LOGIC */
        @media print {
            body { background: white; padding: 0; }
            .receipt-container { width: 100%; box-shadow: none; padding: 5mm; }
            @page { margin: 0; size: auto; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <!-- Tombol bantu untuk kasir jika auto-print diblokir -->
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #000; color: #fff; border: none; border-radius: 5px;">KLIK CETAK STRUK</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #ccc; color: #000; border: none; border-radius: 5px; margin-left: 10px;">TUTUP JENDELA</button>
    </div>

    <div class="receipt-container">
        <!-- HEADER -->
        <div class="header text-center">
            <h1 class="uppercase">{{ config('bengkel.name', 'Bengkel Onderdil') }}</h1>
            <p>{{ config('bengkel.tagline', 'Sparepart & Service Motor/Mobil') }}</p>
            <p>{{ config('bengkel.address', 'Jl. Basin Klaten') }}</p>
            <p>Telp: {{ config('bengkel.phone', '081-8888-9999') }}</p>
        </div>

        <div class="dashed-line"></div>

        <!-- INFO -->
        <table class="info-table">
            <tr>
                <td>Tgl: {{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-right">No: {{ $transaction->invoice_code }}</td>
            </tr>
            <tr>
                <td>Kasir: {{ $transaction->cashier->name ?? '-' }}</td>
                <td class="text-right">Mtd: {{ $transaction->payment_method }}</td>
            </tr>
            @if($transaction->customer ?? $transaction->member)
            <tr>
                <td colspan="2" class="font-bold uppercase italic" style="padding-top: 3px;">Pelanggan: {{ ($transaction->customer ?? $transaction->member)->name }}</td>
            </tr>
            @endif
            @if(isset($serviceOrder) && $serviceOrder)
            <tr>
                <td colspan="2" style="padding-top: 3px;">Order: {{ $serviceOrder->invoice_code }}</td>
            </tr>
            @if($serviceOrder->vehicle)
            <tr>
                <td colspan="2" class="font-bold uppercase" style="padding-top: 3px;">Kendaraan: {{ $serviceOrder->vehicle->plate_number }} ({{ $serviceOrder->vehicle->brand }} {{ $serviceOrder->vehicle->type }})</td>
            </tr>
            @endif
            @if($serviceOrder->technician)
            <tr>
                <td colspan="2" style="padding-top: 3px;">Teknisi: {{ $serviceOrder->technician->name }}</td>
            </tr>
            @endif
            @endif
        </table>

        <div class="dashed-line"></div>

        <!-- ITEMS -->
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

        <!-- TOTALS -->
        <div class="total-section">
            <div class="total-row">
                <span>SUBTOTAL</span>
                <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            @if($transaction->discount > 0)
            <div class="total-row">
                <span>DISCOUNT</span>
                <span>(Rp {{ number_format($transaction->discount, 0, ',', '.') }})</span>
            </div>
            @endif
            <div class="total-row grand-total font-bold">
                <span>TOTAL</span>
                <span>Rp {{ number_format($transaction->final_amount, 0, ',', '.') }}</span>
            </div>
            
            @if($transaction->payment_method === 'CASH')
            <div class="total-row">
                <span>TUNAI</span>
                <span>Rp {{ number_format($transaction->final_amount + ($transaction->change ?? 0), 0, ',', '.') }}</span>
            </div>
            <div class="total-row font-bold">
                <span>KEMBALI</span>
                <span>Rp {{ number_format($transaction->change ?? 0, 0, ',', '.') }}</span>
            </div>
            @endif
        </div>

        <!-- FOOTER -->
        <div class="footer text-center">
            <p>*** TERIMA KASIH ***</p>
            <p>Barang yang sudah dibeli</p>
            <p>tidak dapat ditukar/dikembalikan.</p>
            
            <p style="margin-top: 15px; opacity: 0.3; font-size: 7px;">Hash ID: {{ strtoupper(md5($transaction->invoice_code)) }}</p>
        </div>
    </div>

    <script>
        // Otomatis buka dialog print saat halaman dimuat
        window.onload = function() {
            window.print();
            // Optional: Menutup jendela otomatis setelah print/cancel
            // window.onafterprint = function() { window.close(); }
        }
    </script>
</body>
</html>