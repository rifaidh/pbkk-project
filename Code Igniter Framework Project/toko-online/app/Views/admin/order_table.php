<?php if ($orders === []): ?>
    <p class="mb-0">Belum ada pesanan untuk ditampilkan.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Invoice</th><th>Penerima</th><th>Tanggal</th><th>Status</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><a href="<?= site_url('admin/pesanan/' . $order['id']) ?>"><?= esc($order['invoice']) ?></a></td>
                    <td><?= esc($order['recipient']) ?></td>
                    <td><?= esc(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
                    <td><span class="badge <?= status_class($order['status']) ?>"><?= esc($order['status']) ?></span></td>
                    <td class="text-end"><?= rupiah($order['total']) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>

