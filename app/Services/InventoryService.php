<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockLedger;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryService
{
    /**
     * Prinsip PRD#26-#24: Semua perubahan stok via service agar warehouse_stocks & stock_ledgers konsisten
     */

    public function getWarehouseId(?int $warehouseId = null): int
    {
        if ($warehouseId) return $warehouseId;
        $def = Warehouse::defaultWarehouse();
        if ($def) return $def->id;
        // fallback create default
        $w = Warehouse::create(['code'=>'GDG-001','name'=>'Gudang Utama','is_default'=>true,'is_active'=>true]);
        return $w->id;
    }

    public function getBalance(int $productId, ?int $warehouseId = null): int
    {
        $wid = $this->getWarehouseId($warehouseId);
        return WarehouseStock::where('product_id', $productId)->where('warehouse_id', $wid)->value('qty') ?? 0;
    }

    /**
     * Stok masuk PRD#8 : stockIn()
     * @param int $productId
     * @param int $qty
     * @param string $type PURCHASE|OPENING|ADJUSTMENT_IN|TRANSFER_IN
     */
    public function stockIn(int $productId, int $qty, string $type = 'PURCHASE', ?int $warehouseId = null, ?string $referenceType = null, ?int $referenceId = null, ?string $notes = null, ?int $userId = null): StockLedger
    {
        return DB::transaction(function () use ($productId, $qty, $type, $warehouseId, $referenceType, $referenceId, $notes, $userId) {
            $wid = $this->getWarehouseId($warehouseId);
            $ws = WarehouseStock::firstOrCreate(
                ['warehouse_id'=>$wid,'product_id'=>$productId],
                ['qty'=>0]
            );
            // lock row for stock
            $ws = WarehouseStock::where('id',$ws->id)->lockForUpdate()->first();
            $ws->increment('qty', $qty);
            $ws->refresh();

            // keep products.stock_current in sync (legacy) – sum all warehouse_stocks
            $total = WarehouseStock::where('product_id',$productId)->sum('qty');
            Product::where('id',$productId)->update(['stock_current'=>$total]);

            $ledger = StockLedger::create([
                'product_id'=>$productId,
                'warehouse_id'=>$wid,
                'user_id'=>$userId ?? Auth::id(),
                'type'=>$type,
                'reference_type'=>$referenceType,
                'reference_id'=>$referenceId,
                'qty_in'=>$qty,
                'qty_out'=>0,
                'balance'=>$ws->qty,
                'notes'=>$notes,
            ]);

            // mirror to inventory_logs for backward compat
            try {
                \App\Models\InventoryLog::create([
                    'product_id'=>$productId,
                    'user_id'=>$userId ?? Auth::id(),
                    'type'=> strtolower($type)==='purchase'?'purchase': (strtolower($type)==='opening'?'initial':'adjustment'),
                    'qty_change'=>$qty,
                    'stock_before'=>$ws->qty - $qty,
                    'stock_after'=>$ws->qty,
                    'note'=>$notes ?? $type . ($referenceType? " #$referenceId":''),
                ]);
            } catch (\Throwable $e) {}

            return $ledger;
        });
    }

    public function stockOut(int $productId, int $qty, string $type = 'SALE', ?int $warehouseId = null, ?string $referenceType = null, ?int $referenceId = null, ?string $notes = null, ?int $userId = null): StockLedger
    {
        return DB::transaction(function () use ($productId, $qty, $type, $warehouseId, $referenceType, $referenceId, $notes, $userId) {
            $wid = $this->getWarehouseId($warehouseId);
            $ws = WarehouseStock::firstOrCreate(['warehouse_id'=>$wid,'product_id'=>$productId], ['qty'=>0]);
            $ws = WarehouseStock::where('id',$ws->id)->lockForUpdate()->first();

            if ($ws->qty < $qty) {
                throw new \RuntimeException("Stok tidak mencukupi. Tersedia: {$ws->qty}, diminta: $qty (PRD#13)");
            }
            $ws->decrement('qty', $qty);
            $ws->refresh();

            $total = WarehouseStock::where('product_id',$productId)->sum('qty');
            Product::where('id',$productId)->update(['stock_current'=>$total]);

            $ledger = StockLedger::create([
                'product_id'=>$productId,
                'warehouse_id'=>$wid,
                'user_id'=>$userId ?? Auth::id(),
                'type'=>$type,
                'reference_type'=>$referenceType,
                'reference_id'=>$referenceId,
                'qty_in'=>0,
                'qty_out'=>$qty,
                'balance'=>$ws->qty,
                'notes'=>$notes,
            ]);

            try {
                \App\Models\InventoryLog::create([
                    'product_id'=>$productId,
                    'user_id'=>$userId ?? Auth::id(),
                    'type'=> strtolower($type)==='sale'?'sale':'adjustment',
                    'qty_change'=> -$qty,
                    'stock_before'=>$ws->qty + $qty,
                    'stock_after'=>$ws->qty,
                    'note'=>$notes ?? $type,
                ]);
            } catch (\Throwable $e) {}

            return $ledger;
        });
    }

    public function adjustment(int $productId, int $qtyDiff, ?int $warehouseId = null, ?string $notes = null): StockLedger
    {
        if ($qtyDiff > 0) {
            return $this->stockIn($productId, $qtyDiff, 'ADJUSTMENT_IN', $warehouseId, null, null, $notes);
        } elseif ($qtyDiff < 0) {
            return $this->stockOut($productId, abs($qtyDiff), 'ADJUSTMENT_OUT', $warehouseId, null, null, $notes);
        }
        throw new \InvalidArgumentException('qtyDiff tidak boleh 0');
    }

    public function transfer(int $productId, int $qty, int $fromWarehouseId, int $toWarehouseId, ?string $notes = null): void
    {
        DB::transaction(function () use ($productId,$qty,$fromWarehouseId,$toWarehouseId,$notes) {
            $this->stockOut($productId,$qty,'TRANSFER_OUT',$fromWarehouseId,null,null,$notes);
            $this->stockIn($productId,$qty,'TRANSFER_IN',$toWarehouseId,null,null,$notes);
        });
    }

    public function returnStock(int $productId, int $qty, ?int $warehouseId = null, ?string $notes = null): StockLedger
    {
        return $this->stockIn($productId,$qty,'SALE_RETURN',$warehouseId,null,null,$notes);
    }
}
