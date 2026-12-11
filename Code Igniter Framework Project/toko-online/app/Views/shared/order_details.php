<dl class="order-meta row">
    <dt class="col-sm-3">Invoice</dt><dd class="col-sm-9"><?= esc($order['invoice']) ?></dd>
    <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9"><?= esc(date('d/m/Y H:i', strtotime($order['created_at']))) ?></dd>
    <dt class="col-sm-3">Penerima</dt><dd class="col-sm-9"><?= esc($order['recipient']) ?></dd>
    <dt class="col-sm-3">WhatsApp</dt><dd class="col-sm-9"><?= esc($order['whatsapp']) ?></dd>
    <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9"><?= nl2br(esc($order['address'])) ?></dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><span class="badge <?= status_class($order['status']) ?>"><?= esc($order['status']) ?></span></dd>
</dl>
<div class="table-responsive">
    <table class="table order-items-table">
        <thead><tr><th>Produk</th><th class="text-end">Harga</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr><td><?= esc($item['product_name']) ?></td><td class="text-end"><?= rupiah($item['unit_price']) ?></td><td class="text-end"><?= (int) $item['quantity'] ?></td><td class="text-end"><?= rupiah((int) $item['unit_price'] * (int) $item['quantity']) ?></td></tr>
        <?php endforeach ?>
        </tbody>
        <tfoot><tr><th colspan="3">Total</th><th class="text-end"><?= rupiah($order['total']) ?></th></tr></tfoot>
    </table>
</div>

