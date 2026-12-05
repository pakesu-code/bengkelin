<?php

namespace App\Livewire\Store;

use App\Models\Account;
use App\Models\Customer;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Retur & Penukaran Barang')]
class PurchaseReturn extends Component
{
    use WithPagination;

    // UI Tab State: 'sales_return', 'item_exchange', 'purchase_return', 'warranty_claim', 'history'
    public $activeTab = 'sales_return';

    // Customer Selection & Retention State (Locked to selected transaction invoice)
    public ?int $customer_id = null;

    // Customer Sale Search State
    public $searchSaleInvoice = '';
    public ?int $selectedSaleTransactionId = null;
    public $manualProductMode = false;
    public ?string $lastCreatedInvoice = null;

    // Search Product Fields for Tabs
    public $searchProduct = '';
    public $selectedProduct = null;

    // -------------------------------------------------------------
    // 1. TAB: RETUR PENJUALAN (SALES RETURN - MULTI ITEM)
    // -------------------------------------------------------------
    public array $returnItems = []; // Array of items to return
    public $sales_refund_destination = '101.01'; // 101.01 (Kas), 101.02 (Bank), 102.01 (Piutang)
    public $sales_notes = '';

    // -------------------------------------------------------------
    // 2. TAB: PENUKARAN BARANG (ITEM EXCHANGE - MULTI ITEM)
    // -------------------------------------------------------------
    public array $oldItems = []; // Array of old returned items
    public array $newItems = []; // Array of new replacement items
    public $searchOldProduct = '';
    public $searchNewProduct = '';
    public $exchange_payment_method = 'CASH';
    public $exchange_notes = '';

    // -------------------------------------------------------------
    // 3. TAB: RETUR PEMBELIAN SUPPLIER (PURCHASE RETURN)
    // -------------------------------------------------------------
    public $purchase_quantity = 1;
    public $purchase_return_price = null;
    public $purchase_supplier_id = null;
    public $purchase_refund_destination = '101.01';
    public $purchase_is_debt_reduction = false;
    public $purchase_notes = '';

    // -------------------------------------------------------------
    // 4. TAB: KLAIM GARANSI SUPPLIER (WARRANTY CLAIM)
    // -------------------------------------------------------------
    public $warranty_stage = 'CLAIM_FILED'; // CLAIM_FILED, REPLACED, REJECTED
    public $warranty_quantity = 1;
    public $warranty_supplier_id = null;
    public $warranty_notes = '';

    // -------------------------------------------------------------
    // 5. TAB: RIWAYAT & DETAIL JURNAL
    // -------------------------------------------------------------
    public $searchHistory = '';
    public $filterHistoryType = 'ALL'; // ALL, SALES_RETURN, ITEM_EXCHANGE, PURCHASE_RETURN, WARRANTY_CLAIM
    public bool $showDetailModal = false;
    public ?int $selectedTransactionId = null;

    public function updatedActiveTab(): void
    {
        $this->resetPage();
        $this->resetSearchStates();
    }

    public function resetSearchStates(): void
    {
        $this->searchProduct = '';
        $this->searchOldProduct = '';
        $this->searchNewProduct = '';
        $this->searchSaleInvoice = '';
    }

    // -------------------------------------------------------------
    // DOUBLE RETURN PREVENTION HELPERS
    // -------------------------------------------------------------
    public function getReturnedQtyMap(int $saleTransactionId): array
    {
        $saleTrx = Transaction::find($saleTransactionId);
        if (!$saleTrx) return [];

        $returnTrxs = Transaction::with('items')
            ->whereIn('type', ['SALES_RETURN', 'ITEM_EXCHANGE'])
            ->where(function ($q) use ($saleTransactionId, $saleTrx) {
                $q->where('notes', 'like', "%[RefTrxId: {$saleTransactionId}]%")
                  ->orWhere('notes', 'like', "%[RefInvoice: {$saleTrx->invoice_code}]%");
            })
            ->get();

        $returnedMap = [];
        foreach ($returnTrxs as $rTrx) {
            foreach ($rTrx->items as $rItem) {
                if ($rTrx->type === 'ITEM_EXCHANGE' && !str_contains($rItem->item_name, '[Retur]')) {
                    continue;
                }
                $pid = $rItem->product_id;
                if ($pid) {
                    $returnedMap[$pid] = ($returnedMap[$pid] ?? 0) + $rItem->quantity;
                }
            }
        }

        return $returnedMap;
    }

    public function isTransactionFullyReturned(Transaction $trx): bool
    {
        if (!$trx->relationLoaded('items')) {
            $trx->load('items');
        }
        if ($trx->items->isEmpty()) return false;

        $returnedMap = $this->getReturnedQtyMap($trx->id);
        foreach ($trx->items as $item) {
            $returnedQty = $returnedMap[$item->product_id] ?? 0;
            if ($item->quantity - $returnedQty > 0) {
                return false;
            }
        }
        return true;
    }

    // -------------------------------------------------------------
    // PRICING HELPER (RETAIL VS RESELLER BASED ON CUSTOMER TYPE)
    // -------------------------------------------------------------
    public function getCustomerForCurrentTransaction(): ?Customer
    {
        if ($this->selectedSaleTransactionId) {
            $trx = Transaction::with('customer')->find($this->selectedSaleTransactionId);
            if ($trx && $trx->customer) {
                return $trx->customer;
            }
        }
        if ($this->customer_id) {
            return Customer::find($this->customer_id);
        }
        return null;
    }

    public function getProductPriceForCustomer(?Product $product): float
    {
        if (!$product) return 0;
        $customer = $this->getCustomerForCurrentTransaction();
        if ($customer && strtolower($customer->customer_type) === 'reseller' && (float)$product->price_reseller > 0) {
            return (float) $product->price_reseller;
        }
        return (float) $product->price_selling;
    }

    // -------------------------------------------------------------
    // TRANSACTION INVOICE SELECTION & RESET HELPERS
    // -------------------------------------------------------------
    public function selectSaleTransaction(int $transactionId): void
    {
        $trx = Transaction::with(['items.product', 'customer'])->find($transactionId);

        if ($trx && $this->isTransactionFullyReturned($trx)) {
            $this->notifyError("Transaksi Nota #" . $trx->invoice_code . " sudah diretur sepenuhnya dan tidak dapat diretur/ditukar lagi.");
            return;
        }

        $this->selectedSaleTransactionId = $transactionId;
        $this->customer_id = $trx->customer_id ?? null;
        $this->returnItems = [];
        $this->oldItems = [];
        $this->newItems = [];
        $this->searchSaleInvoice = '';
        $this->manualProductMode = false;
    }

    public function resetSaleTransaction(): void
    {
        $this->selectedSaleTransactionId = null;
        $this->customer_id = null;
        $this->returnItems = [];
        $this->oldItems = [];
        $this->newItems = [];
        $this->searchSaleInvoice = '';
        $this->manualProductMode = false;
    }

    public function toggleManualMode(): void
    {
        $this->manualProductMode = !$this->manualProductMode;
        if ($this->manualProductMode) {
            $this->selectedSaleTransactionId = null;
            $this->returnItems = [];
            $this->oldItems = [];
            $this->newItems = [];
        }
    }

    // -------------------------------------------------------------
    // MULTI-ITEM SELECTION HELPERS FOR SALES RETURN
    // -------------------------------------------------------------
    public function toggleReturnItemFromSale(int $itemId): void
    {
        $item = TransactionItem::with(['product', 'transaction'])->find($itemId);
        if (!$item) return;

        $returnedMap = $this->getReturnedQtyMap($item->transaction_id);
        $alreadyReturned = $returnedMap[$item->product_id] ?? 0;
        $remainingQty = max(0, (int)$item->quantity - (int)$alreadyReturned);

        if ($remainingQty <= 0) {
            $this->notifyError("Barang " . $item->item_name . " pada nota ini sudah diretur sepenuhnya.");
            return;
        }

        $existingIndex = null;
        foreach ($this->returnItems as $index => $ri) {
            if (($ri['sale_item_id'] ?? null) === $itemId) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            array_splice($this->returnItems, $existingIndex, 1);
        } else {
            $product = $item->product ?? Product::where('name', $item->item_name)->first();
            $this->returnItems[] = [
                'sale_item_id' => $itemId,
                'product_id'   => $product->id ?? null,
                'item_name'    => $item->item_name,
                'quantity'     => 1,
                'price'        => (float) $item->price,
                'condition'    => 'GOOD',
                'max_qty'      => $remainingQty,
            ];
        }
    }

    public function removeReturnItem(int $index): void
    {
        if (isset($this->returnItems[$index])) {
            array_splice($this->returnItems, $index, 1);
        }
    }

    public function updateReturnItemQty(int $index, int $qty): void
    {
        if (isset($this->returnItems[$index])) {
            $max = $this->returnItems[$index]['max_qty'] ?? 9999;
            $this->returnItems[$index]['quantity'] = min(max(1, $qty), $max);
        }
    }

    public function updateReturnItemCondition(int $index, string $condition): void
    {
        if (isset($this->returnItems[$index])) {
            $this->returnItems[$index]['condition'] = in_array($condition, ['GOOD', 'DAMAGED']) ? $condition : 'GOOD';
        }
    }

    public function addManualReturnItem(int $productId): void
    {
        $product = Product::findOrFail($productId);
        $price = $this->getProductPriceForCustomer($product);

        $this->returnItems[] = [
            'sale_item_id' => null,
            'product_id'   => $product->id,
            'item_name'    => $product->name,
            'quantity'     => 1,
            'price'        => $price,
            'condition'    => 'GOOD',
            'max_qty'      => 9999,
        ];
        $this->searchProduct = '';
    }

    // -------------------------------------------------------------
    // MULTI-ITEM SELECTION HELPERS FOR ITEM EXCHANGE
    // -------------------------------------------------------------
    public function toggleOldItemFromSale(int $itemId): void
    {
        $item = TransactionItem::with(['product', 'transaction'])->find($itemId);
        if (!$item) return;

        $returnedMap = $this->getReturnedQtyMap($item->transaction_id);
        $alreadyReturned = $returnedMap[$item->product_id] ?? 0;
        $remainingQty = max(0, (int)$item->quantity - (int)$alreadyReturned);

        if ($remainingQty <= 0) {
            $this->notifyError("Barang " . $item->item_name . " pada nota ini sudah diretur sepenuhnya.");
            return;
        }

        $existingIndex = null;
        foreach ($this->oldItems as $index => $oi) {
            if (($oi['sale_item_id'] ?? null) === $itemId) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            array_splice($this->oldItems, $existingIndex, 1);
        } else {
            $product = $item->product ?? Product::where('name', $item->item_name)->first();
            $this->oldItems[] = [
                'sale_item_id' => $itemId,
                'product_id'   => $product->id ?? null,
                'item_name'    => $item->item_name,
                'quantity'     => 1,
                'price'        => (float) $item->price,
                'max_qty'      => $remainingQty,
            ];
        }
    }

    public function removeOldItem(int $index): void
    {
        if (isset($this->oldItems[$index])) {
            array_splice($this->oldItems, $index, 1);
        }
    }

    public function updateOldItemQty(int $index, int $qty): void
    {
        if (isset($this->oldItems[$index])) {
            $max = $this->oldItems[$index]['max_qty'] ?? 9999;
            $this->oldItems[$index]['quantity'] = min(max(1, $qty), $max);
        }
    }

    public function addManualOldItem(int $productId): void
    {
        $product = Product::findOrFail($productId);
        $price = $this->getProductPriceForCustomer($product);

        $this->oldItems[] = [
            'sale_item_id' => null,
            'product_id'   => $product->id,
            'item_name'    => $product->name,
            'quantity'     => 1,
            'price'        => $price,
            'max_qty'      => 9999,
        ];
        $this->searchOldProduct = '';
    }

    public function addNewProduct(int $productId): void
    {
        $product = Product::findOrFail($productId);
        if ($product->stock_current <= 0) {
            $this->notifyError("Stok barang " . $product->name . " habis.");
            return;
        }

        foreach ($this->newItems as $ni) {
            if ($ni['product_id'] === $product->id) {
                $this->notifyError("Barang " . $product->name . " sudah ada di daftar barang pengganti.");
                return;
            }
        }

        $price = $this->getProductPriceForCustomer($product);

        $this->newItems[] = [
            'product_id'    => $product->id,
            'item_name'     => $product->name,
            'quantity'      => 1,
            'price'         => $price,
            'stock_current' => $product->stock_current,
        ];
        $this->searchNewProduct = '';
    }

    public function removeNewItem(int $index): void
    {
        if (isset($this->newItems[$index])) {
            array_splice($this->newItems, $index, 1);
        }
    }

    public function updateNewItemQty(int $index, int $qty): void
    {
        if (isset($this->newItems[$index])) {
            $max = $this->newItems[$index]['stock_current'] ?? 9999;
            $this->newItems[$index]['quantity'] = min(max(1, $qty), $max);
        }
    }

    // Selection helpers for Supplier Return & Warranty tabs
    public function selectProduct($id): void
    {
        $product = Product::findOrFail($id);
        $this->selectedProduct = $product;
        $this->searchProduct = '';

        if ($this->activeTab === 'purchase_return') {
            $this->purchase_return_price = $product->price_capital;
            $this->purchase_supplier_id = $product->supplier_id;
        } elseif ($this->activeTab === 'warranty_claim') {
            $this->warranty_supplier_id = $product->supplier_id;
        }
    }

    // -------------------------------------------------------------
    // 1. SAVE: RETUR PENJUALAN CUSTOMER (MULTI ITEM)
    // -------------------------------------------------------------
    public function saveSalesReturn(): void
    {
        if (empty($this->returnItems)) {
            $this->notifyError("Pilih minimal 1 barang yang akan diretur.");
            return;
        }

        $this->validate([
            'sales_refund_destination' => 'required|exists:accounts,code',
            'sales_notes'              => 'required|string|min:3',
        ], [
            'sales_notes.required'     => 'Keterangan / alasan retur wajib diisi.',
        ]);

        DB::transaction(function () {
            $totalRefund = 0;
            $totalHpp = 0;

            foreach ($this->returnItems as $ri) {
                $totalRefund += $ri['quantity'] * $ri['price'];
                $product = Product::find($ri['product_id']);
                $hppUnit = $product ? $product->price_capital : 0;
                $totalHpp += $ri['quantity'] * $hppUnit;
            }

            $refTag = $this->selectedSaleTransactionId ? "[RefTrxId: {$this->selectedSaleTransactionId}]" : "";
            $conditionTag = "[Condition: MULTI]";
            $hppTag = "[HPP: {$totalHpp}]";
            $targetTag = "[Target: {$this->sales_refund_destination}]";
            $itemCount = count($this->returnItems);
            $formattedNotes = "Retur Penjualan ({$itemCount} jenis barang). Alasan: {$this->sales_notes} {$conditionTag} {$hppTag} {$targetTag} {$refTag}";

            $paymentMethod = match ($this->sales_refund_destination) {
                '101.01' => 'CASH',
                '101.02' => 'TRANSFER',
                '102.01' => 'DEBT',
                default  => 'CASH',
            };

            $trx = Transaction::create([
                'user_id'        => Auth::id() ?? 1,
                'customer_id'    => $this->customer_id,
                'type'           => 'SALES_RETURN',
                'payment_method' => $paymentMethod,
                'status'         => 'PAID',
                'period'         => date('Y-m-d'),
                'total_amount'   => $totalRefund,
                'discount'       => 0,
                'final_amount'   => $totalRefund,
                'notes'          => $formattedNotes,
            ]);

            foreach ($this->returnItems as $ri) {
                $product = Product::find($ri['product_id']);
                if ($product) {
                    $stockBefore = $product->stock_current;
                    if ($ri['condition'] === 'GOOD') {
                        $stockAfter = $stockBefore + $ri['quantity'];
                        $product->update(['stock_current' => $stockAfter]);

                        InventoryLog::create([
                            'product_id'   => $product->id,
                            'user_id'      => Auth::id() ?? 1,
                            'type'         => 'return',
                            'qty_change'   => $ri['quantity'],
                            'stock_before' => $stockBefore,
                            'stock_after'  => $stockAfter,
                            'note'         => 'Retur Penjualan Layak Jual: ' . $this->sales_notes,
                        ]);
                    } else {
                        InventoryLog::create([
                            'product_id'   => $product->id,
                            'user_id'      => Auth::id() ?? 1,
                            'type'         => 'damage',
                            'qty_change'   => 0,
                            'stock_before' => $stockBefore,
                            'stock_after'  => $stockBefore,
                            'note'         => 'Retur Penjualan Barang Rusak (Afval): ' . $this->sales_notes,
                        ]);
                    }
                }

                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id'     => $ri['product_id'],
                    'item_name'      => $ri['item_name'],
                    'quantity'       => $ri['quantity'],
                    'price'          => $ri['price'],
                    'subtotal'       => $ri['quantity'] * $ri['price'],
                ]);
            }

            $this->lastCreatedInvoice = $trx->invoice_code;
            session()->flash('lastCreatedInvoice', $trx->invoice_code);
        });

        $this->reset(['returnItems', 'sales_notes', 'selectedSaleTransactionId', 'manualProductMode']);
        $this->activeTab = 'history';
        $this->notifySuccess('Retur penjualan berhasil diproses dan jurnal telah dicatat!');
    }

    // -------------------------------------------------------------
    // 2. SAVE: PENUKARAN BARANG (ITEM EXCHANGE - MULTI ITEM)
    // -------------------------------------------------------------
    public function saveItemExchange(): void
    {
        if (empty($this->oldItems)) {
            $this->notifyError("Pilih minimal 1 barang lama yang dikembalikan.");
            return;
        }
        if (empty($this->newItems)) {
            $this->notifyError("Pilih minimal 1 barang pengganti baru.");
            return;
        }

        $this->validate([
            'exchange_payment_method' => 'required|in:CASH,TRANSFER',
            'exchange_notes'          => 'required|string|min:3',
        ], [
            'exchange_notes.required' => 'Keterangan penukaran barang wajib diisi.',
        ]);

        DB::transaction(function () {
            $totalOldPrice = 0;
            $totalOldHpp   = 0;
            foreach ($this->oldItems as $oi) {
                $totalOldPrice += $oi['quantity'] * $oi['price'];
                $p = Product::find($oi['product_id']);
                $totalOldHpp += $oi['quantity'] * ($p->price_capital ?? 0);
            }

            $totalNewPrice = 0;
            $totalNewHpp   = 0;
            foreach ($this->newItems as $ni) {
                $totalNewPrice += $ni['quantity'] * $ni['price'];
                $p = Product::find($ni['product_id']);
                $totalNewHpp += $ni['quantity'] * ($p->price_capital ?? 0);
            }

            $netCashDifference = $totalNewPrice - $totalOldPrice;

            // 1. Update Stok Barang Lama (+qty)
            foreach ($this->oldItems as $oi) {
                $oldProduct = Product::find($oi['product_id']);
                if ($oldProduct) {
                    $oldStockBefore = $oldProduct->stock_current;
                    $oldStockAfter  = $oldStockBefore + $oi['quantity'];
                    $oldProduct->update(['stock_current' => $oldStockAfter]);

                    InventoryLog::create([
                        'product_id'   => $oldProduct->id,
                        'user_id'      => Auth::id() ?? 1,
                        'type'         => 'return',
                        'qty_change'   => $oi['quantity'],
                        'stock_before' => $oldStockBefore,
                        'stock_after'  => $oldStockAfter,
                        'note'         => 'Penukaran Barang (Barang Lama Kembali): ' . $this->exchange_notes,
                    ]);
                }
            }

            // 2. Update Stok Barang Baru (-qty)
            foreach ($this->newItems as $ni) {
                $newProduct = Product::find($ni['product_id']);
                if ($newProduct) {
                    $newStockBefore = $newProduct->stock_current;
                    $newStockAfter  = $newStockBefore - $ni['quantity'];
                    $newProduct->update(['stock_current' => $newStockAfter]);

                    InventoryLog::create([
                        'product_id'   => $newProduct->id,
                        'user_id'      => Auth::id() ?? 1,
                        'type'         => 'sale',
                        'qty_change'   => -$ni['quantity'],
                        'stock_before' => $newStockBefore,
                        'stock_after'  => $newStockAfter,
                        'note'         => 'Penukaran Barang (Barang Pengganti Keluar): ' . $this->exchange_notes,
                    ]);
                }
            }

            // 3. Header Transaksi & Tags Jurnal
            $refTag = $this->selectedSaleTransactionId ? "[RefTrxId: {$this->selectedSaleTransactionId}]" : "";
            $tagOldPrice = "[OldPrice: {$totalOldPrice}]";
            $tagOldHpp   = "[OldHPP: {$totalOldHpp}]";
            $tagNewPrice = "[NewPrice: {$totalNewPrice}]";
            $tagNewHpp   = "[NewHPP: {$totalNewHpp}]";

            $oldNames = implode(', ', array_column($this->oldItems, 'item_name'));
            $newNames = implode(', ', array_column($this->newItems, 'item_name'));
            $formattedNotes = "Penukaran ({$oldNames} &rarr; {$newNames}). Catatan: {$this->exchange_notes} {$tagOldPrice} {$tagOldHpp} {$tagNewPrice} {$tagNewHpp} {$refTag}";

            $trx = Transaction::create([
                'user_id'        => Auth::id() ?? 1,
                'customer_id'    => $this->customer_id,
                'type'           => 'ITEM_EXCHANGE',
                'payment_method' => $this->exchange_payment_method,
                'status'         => 'PAID',
                'period'         => date('Y-m-d'),
                'total_amount'   => abs($netCashDifference),
                'discount'       => 0,
                'final_amount'   => abs($netCashDifference),
                'notes'          => $formattedNotes,
            ]);

            // Save Item Detail Barang Lama
            foreach ($this->oldItems as $oi) {
                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id'     => $oi['product_id'],
                    'item_name'      => '[Retur] ' . $oi['item_name'],
                    'quantity'       => $oi['quantity'],
                    'price'          => $oi['price'],
                    'subtotal'       => $oi['quantity'] * $oi['price'],
                ]);
            }

            // Save Item Detail Barang Baru
            foreach ($this->newItems as $ni) {
                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id'     => $ni['product_id'],
                    'item_name'      => '[Pengganti] ' . $ni['item_name'],
                    'quantity'       => $ni['quantity'],
                    'price'          => $ni['price'],
                    'subtotal'       => $ni['quantity'] * $ni['price'],
                ]);
            }

            $this->lastCreatedInvoice = $trx->invoice_code;
            session()->flash('lastCreatedInvoice', $trx->invoice_code);
        });

        $this->reset(['oldItems', 'newItems', 'exchange_notes', 'selectedSaleTransactionId', 'manualProductMode']);
        $this->activeTab = 'history';
        $this->notifySuccess('Penukaran barang berhasil diproses dan jurnal 4 langkah telah dicatat!');
    }

    // -------------------------------------------------------------
    // 3. SAVE: RETUR PEMBELIAN SUPPLIER (PURCHASE RETURN)
    // -------------------------------------------------------------
    public function savePurchaseReturn(): void
    {
        $this->validate([
            'selectedProduct'             => 'required',
            'purchase_quantity'           => 'required|integer|min:1|max:' . ($this->selectedProduct->stock_current ?? 0),
            'purchase_return_price'       => 'required|numeric|min:0',
            'purchase_refund_destination' => 'required|exists:accounts,code',
            'purchase_notes'              => 'required|string|min:3',
        ], [
            'purchase_quantity.max' => 'Jumlah retur melebihi stok fisik yang ada di bengkel.',
            'purchase_notes.required' => 'Keterangan retur ke supplier wajib diisi.',
        ]);

        DB::transaction(function () {
            $product = $this->selectedProduct;
            $totalRefund = $this->purchase_quantity * $this->purchase_return_price;
            $stockBefore = $product->stock_current;
            $stockAfter = $stockBefore - $this->purchase_quantity;

            $modeTag = $this->purchase_is_debt_reduction ? '[Mode: DEBT_REDUCTION]' : "[Target: {$this->purchase_refund_destination}]";
            $formattedNotes = "Retur Supplier: {$product->name} ({$this->purchase_quantity} unit). Alasan: {$this->purchase_notes} {$modeTag}";

            $trx = Transaction::create([
                'user_id'        => Auth::id() ?? 1,
                'type'           => 'PURCHASE_RETURN',
                'payment_method' => $this->purchase_is_debt_reduction ? 'OTHER' : ($this->purchase_refund_destination === '101.01' ? 'CASH' : 'TRANSFER'),
                'status'         => 'PAID',
                'period'         => date('Y-m-d'),
                'total_amount'   => $totalRefund,
                'final_amount'   => $totalRefund,
                'notes'          => $formattedNotes,
            ]);

            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id'     => $product->id,
                'item_name'      => $product->name,
                'quantity'       => $this->purchase_quantity,
                'price'          => $this->purchase_return_price,
                'subtotal'       => $totalRefund,
            ]);

            InventoryLog::create([
                'product_id'   => $product->id,
                'user_id'      => Auth::id() ?? 1,
                'type'         => 'return',
                'qty_change'   => -$this->purchase_quantity,
                'stock_before' => $stockBefore,
                'stock_after'  => $stockAfter,
                'note'         => 'Retur Pembelian ke Supplier: ' . $this->purchase_notes,
            ]);

            $product->update(['stock_current' => $stockAfter]);

            $this->lastCreatedInvoice = $trx->invoice_code;
            session()->flash('lastCreatedInvoice', $trx->invoice_code);
        });

        $this->reset(['selectedProduct', 'purchase_quantity', 'purchase_notes']);
        $this->activeTab = 'history';
        $this->notifySuccess('Retur pembelian ke supplier berhasil diproses!');
    }

    // -------------------------------------------------------------
    // 4. SAVE: KLAIM GARANSI SUPPLIER (WARRANTY CLAIM)
    // -------------------------------------------------------------
    public function saveWarrantyClaim(): void
    {
        $this->validate([
            'selectedProduct'   => 'required',
            'warranty_stage'    => 'required|in:CLAIM_FILED,REPLACED,REJECTED',
            'warranty_quantity' => 'required|integer|min:1',
            'warranty_notes'    => 'required|string|min:3',
        ], [
            'selectedProduct.required' => 'Pilih barang garansi yang diklaim.',
            'warranty_notes.required'  => 'Keterangan klaim garansi wajib diisi.',
        ]);

        DB::transaction(function () {
            $product = $this->selectedProduct;
            $hppValue = $this->warranty_quantity * $product->price_capital;
            $stockBefore = $product->stock_current;

            $stageText = match ($this->warranty_stage) {
                'CLAIM_FILED' => 'Diajukan ke Supplier (Pending)',
                'REPLACED'    => 'Diganti Barang Baru oleh Supplier',
                'REJECTED'    => 'Klaim Ditolak oleh Supplier',
            };

            if ($this->warranty_stage === 'CLAIM_FILED') {
                $stockAfter = max(0, $stockBefore - $this->warranty_quantity);
                $product->update(['stock_current' => $stockAfter]);

                InventoryLog::create([
                    'product_id'   => $product->id,
                    'user_id'      => Auth::id() ?? 1,
                    'type'         => 'damage',
                    'qty_change'   => -$this->warranty_quantity,
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockAfter,
                    'note'         => 'Klaim Garansi Diajukan ke Supplier: ' . $this->warranty_notes,
                ]);
            } elseif ($this->warranty_stage === 'REPLACED') {
                $stockAfter = $stockBefore + $this->warranty_quantity;
                $product->update(['stock_current' => $stockAfter]);

                InventoryLog::create([
                    'product_id'   => $product->id,
                    'user_id'      => Auth::id() ?? 1,
                    'type'         => 'initial',
                    'qty_change'   => $this->warranty_quantity,
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockAfter,
                    'note'         => 'Penerimaan Barang Pengganti Garansi dari Supplier: ' . $this->warranty_notes,
                ]);
            } else {
                $stockAfter = $stockBefore;
            }

            $stageTag = "[Stage: {$this->warranty_stage}]";
            $formattedNotes = "Klaim Garansi ({$stageText}): {$product->name} ({$this->warranty_quantity} unit). Catatan: {$this->warranty_notes} {$stageTag}";

            $trx = Transaction::create([
                'user_id'        => Auth::id() ?? 1,
                'type'           => 'WARRANTY_CLAIM',
                'payment_method' => 'OTHER',
                'status'         => 'PAID',
                'period'         => date('Y-m-d'),
                'total_amount'   => $hppValue,
                'final_amount'   => $hppValue,
                'notes'          => $formattedNotes,
            ]);

            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id'     => $product->id,
                'item_name'      => '[Garansi] ' . $product->name,
                'quantity'       => $this->warranty_quantity,
                'price'          => $product->price_capital,
                'subtotal'       => $hppValue,
            ]);

            $this->lastCreatedInvoice = $trx->invoice_code;
            session()->flash('lastCreatedInvoice', $trx->invoice_code);
        });

        $this->reset(['selectedProduct', 'warranty_quantity', 'warranty_notes']);
        $this->activeTab = 'history';
        $this->notifySuccess('Transaksi klaim garansi supplier berhasil dicatat!');
    }

    // -------------------------------------------------------------
    // MODAL DETAIL JURNAL & NOTIFIKASI
    // -------------------------------------------------------------
    public function viewDetail(int $transactionId): void
    {
        $this->selectedTransactionId = $transactionId;
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->selectedTransactionId = null;
    }

    public function updatedShowDetailModal($value): void
    {
        if (!$value) {
            $this->selectedTransactionId = null;
        }
    }

    private function notifySuccess(string $message): void
    {
        try {
            Flux::toast($message, variant: 'success');
        } catch (\Throwable $e) {}
        $this->dispatch('notify', message: $message);
        session()->flash('success', $message);
    }

    private function notifyError(string $message): void
    {
        try {
            Flux::toast($message, variant: 'danger');
        } catch (\Throwable $e) {}
        $this->dispatch('notify', message: $message, type: 'error');
        session()->flash('error', $message);
    }

    public function render()
    {
        $selectedCustomer = $this->getCustomerForCurrentTransaction();

        // 1. Search Customer Sale Transactions (Langkah 1 Workflow)
        $searchSaleResults = [];
        if (strlen($this->searchSaleInvoice) >= 2) {
            $searchSaleResults = Transaction::with(['items.product', 'customer', 'cashier'])
                ->whereNotIn('type', ['SALES_RETURN', 'PURCHASE_RETURN', 'ITEM_EXCHANGE', 'WARRANTY_CLAIM', 'INTERNAL_TRANSFER'])
                ->where(function ($q) {
                    $q->where('invoice_code', 'like', '%' . $this->searchSaleInvoice . '%')
                        ->orWhereHas('customer', fn($c) => $c->where('name', 'like', '%' . $this->searchSaleInvoice . '%'))
                        ->orWhereHas('items', fn($i) => $i->where('item_name', 'like', '%' . $this->searchSaleInvoice . '%'));
                })
                ->latest('id')
                ->take(6)
                ->get();
        }

        // Recent Sale Transactions for quick 1-click pick
        $recentSaleTransactions = Transaction::with(['items.product', 'customer', 'cashier'])
            ->whereNotIn('type', ['SALES_RETURN', 'PURCHASE_RETURN', 'ITEM_EXCHANGE', 'WARRANTY_CLAIM', 'INTERNAL_TRANSFER'])
            ->has('items')
            ->latest('id')
            ->take(5)
            ->get();

        // Selected sale transaction object
        $selectedSaleTransaction = $this->selectedSaleTransactionId
            ? Transaction::with(['items.product', 'customer', 'cashier'])->find($this->selectedSaleTransactionId)
            : null;

        $returnedQtyMap = $this->selectedSaleTransactionId
            ? $this->getReturnedQtyMap($this->selectedSaleTransactionId)
            : [];

        // 2. Search product options for manual tabs
        $searchResults = [];
        if (strlen($this->searchProduct) >= 2) {
            $searchResults = Product::goods()->active()
                ->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->searchProduct . '%')
                        ->orWhere('sku', 'like', '%' . $this->searchProduct . '%')
                        ->orWhere('barcode', 'like', '%' . $this->searchProduct . '%');
                })
                ->take(6)->get();
        }

        $searchOldResults = [];
        if (strlen($this->searchOldProduct) >= 2) {
            $searchOldResults = Product::goods()->active()
                ->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->searchOldProduct . '%')
                        ->orWhere('sku', 'like', '%' . $this->searchOldProduct . '%');
                })
                ->take(6)->get();
        }

        $searchNewResults = [];
        if (strlen($this->searchNewProduct) >= 2) {
            $searchNewResults = Product::goods()->active()
                ->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->searchNewProduct . '%')
                        ->orWhere('sku', 'like', '%' . $this->searchNewProduct . '%');
                })
                ->take(6)->get();
        }

        // 3. Query History Transactions for Retur & Exchange
        $returnTypes = ['SALES_RETURN', 'ITEM_EXCHANGE', 'PURCHASE_RETURN', 'WARRANTY_CLAIM'];

        $historyQuery = Transaction::with(['items.product', 'journalEntries.account', 'cashier', 'customer'])
            ->whereIn('type', $returnTypes)
            ->when($this->filterHistoryType !== 'ALL', function ($q) {
                $q->where('type', $this->filterHistoryType);
            })
            ->when($this->searchHistory, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('invoice_code', 'like', '%' . $this->searchHistory . '%')
                        ->orWhere('notes', 'like', '%' . $this->searchHistory . '%')
                        ->orWhereHas('cashier', fn($c) => $c->where('name', 'like', '%' . $this->searchHistory . '%'))
                        ->orWhereHas('customer', fn($c) => $c->where('name', 'like', '%' . $this->searchHistory . '%'));
                });
            })
            ->latest('id');

        $history = $historyQuery->paginate(10);

        // 4. Eager loaded selected transaction for detail modal
        $selectedTransaction = $this->selectedTransactionId
            ? Transaction::with(['items.product', 'journalEntries.account', 'cashier', 'customer'])->find($this->selectedTransactionId)
            : null;

        return view('livewire.store.purchase-return', [
            'selectedCustomer'        => $selectedCustomer,
            'searchSaleResults'       => $searchSaleResults,
            'recentSaleTransactions'  => $recentSaleTransactions,
            'selectedSaleTransaction' => $selectedSaleTransaction,
            'returnedQtyMap'          => $returnedQtyMap,
            'searchResults'           => $searchResults,
            'searchOldResults'        => $searchOldResults,
            'searchNewResults'        => $searchNewResults,
            'suppliers'               => Supplier::active()->orderBy('name')->get(),
            'accounts'                => Account::where('code', 'like', '101.%')->orWhere('code', '102.01')->get(),
            'history'                 => $history,
            'selectedTransaction'     => $selectedTransaction,
        ]);
    }
}