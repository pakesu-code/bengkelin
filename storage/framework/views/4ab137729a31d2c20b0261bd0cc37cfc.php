<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Retur/Penukaran - <?php echo e($transaction->invoice_code); ?></title>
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
            <h1 class="uppercase"><?php echo e(config('bengkel.name', 'Bengkel Onderdil')); ?></h1>
            <p><?php echo e(config('bengkel.tagline', 'Sparepart & Service Motor/Mobil')); ?></p>
            <p><?php echo e(config('bengkel.address', 'Jl. Basin Klaten')); ?> • Telp: <?php echo e(config('bengkel.phone', '081-8888-9999')); ?></p>
            <div class="type-badge">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($transaction->type):
                    case ('SALES_RETURN'): ?> BUKTI RETUR PENJUALAN <?php break; ?>
                    <?php case ('ITEM_EXCHANGE'): ?> BUKTI PENUKARAN BARANG <?php break; ?>
                    <?php case ('PURCHASE_RETURN'): ?> BUKTI RETUR SUPPLIER <?php break; ?>
                    <?php case ('WARRANTY_CLAIM'): ?> BUKTI KLAIM GARANSI <?php break; ?>
                    <?php default: ?> BUKTI RETUR TRANSAKSI
                <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="dashed-line"></div>

        <!-- INFO -->
        <table class="info-table">
            <tr>
                <td>Tgl: <?php echo e($transaction->created_at->format('d/m/Y H:i')); ?></td>
                <td class="text-right">No: <?php echo e($transaction->invoice_code); ?></td>
            </tr>
            <tr>
                <td>Kasir: <?php echo e($transaction->cashier->name ?? 'Admin'); ?></td>
                <td class="text-right">Metode: <?php echo e($transaction->payment_method); ?></td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($transaction->customer): ?>
            <tr>
                <td colspan="2" class="font-bold uppercase" style="padding-top: 3px;">Pelanggan: <?php echo e($transaction->customer->name); ?></td>
            </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </table>

        <div class="dashed-line"></div>

        <!-- ITEMS -->
        <div class="font-bold uppercase text-center" style="font-size: 10px; margin-bottom: 4px;">Detail Item Transaksi</div>
        <table class="item-table">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $transaction->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <tr>
                <td colspan="3" class="uppercase font-bold"><?php echo e($item->item_name); ?></td>
            </tr>
            <tr>
                <td width="40%"><?php echo e($item->quantity); ?> x <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                <td width="10%"></td>
                <td width="50%" class="text-right">Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </table>

        <div class="dashed-line"></div>

        <!-- TOTALS & NOTES -->
        <div class="total-section">
            <div class="total-row grand-total font-bold">
                <span>TOTAL TRANSAKSI</span>
                <span>Rp <?php echo e(number_format($transaction->final_amount, 0, ',', '.')); ?></span>
            </div>
        </div>

        <!-- KETERANGAN / CATATAN -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($transaction->notes): ?>
        <div style="margin-top: 6px; font-size: 9px; background: #f9f9f9; padding: 4px; border: 1px solid #ddd;">
            <div class="font-bold uppercase">Catatan / Alasan:</div>
            <div><?php echo e($transaction->notes); ?></div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="dashed-line"></div>

        <!-- JURNAL AUDIT SINGKAT -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($transaction->journalEntries && $transaction->journalEntries->count() > 0): ?>
        <div style="font-size: 8px; margin-top: 6px;">
            <div class="font-bold uppercase text-center mb-1">Pencatatan Jurnal Otomatis</div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $transaction->journalEntries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div style="display: flex; justify-content: space-between;">
                    <span><?php echo e($entry->type === 'DEBIT' ? '[DR]' : '[CR]'); ?> <?php echo e($entry->account->code ?? ''); ?> <?php echo e(substr($entry->account->name ?? '', 0, 18)); ?></span>
                    <span>Rp <?php echo e(number_format($entry->amount, 0, ',', '.')); ?></span>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- TANDA TANGAN -->
        <div class="signature-block">
            <div>
                <p>Petugas/Kasir</p>
                <br><br>
                <p>(<?php echo e($transaction->cashier->name ?? 'Kasir'); ?>)</p>
            </div>
            <div>
                <p>Pelanggan</p>
                <br><br>
                <p>(<?php echo e($transaction->customer->name ?? 'Customer'); ?>)</p>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer text-center">
            <p>*** DOKUMEN BUKTI SAH RETUR ***</p>
            <p style="margin-top: 6px; opacity: 0.4;">ID: <?php echo e(strtoupper(md5($transaction->invoice_code))); ?></p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\Admin 3\Herd\bengkel\resources\views/print/store-return.blade.php ENDPATH**/ ?>