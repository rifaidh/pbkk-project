<section class="panel p-3 h-100">
    <h2 class="h5"><?= esc($heading) ?></h2>
    <?php if (!$daily): ?><p class="text-muted mb-0">Belum ada transaksi pada periode ini.</p><?php else: ?>
        <?php $max = max(1, ...array_map('floatval', array_column($daily, 'total'))); ?>
        <div class="table-responsive"><table class="table align-middle mb-0">
            <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Nilai transaksi</th></tr></thead>
            <tbody><?php foreach ($daily as $row): ?><tr>
                <td><?= esc($row['day']) ?></td><td><?= (int) $row['count'] ?></td>
                <td><span><?= rupiah($row['total']) ?></span><div class="chart-bar mt-1" style="width: <?= (float) $row['total'] / $max * 100 ?>%" aria-hidden="true"></div></td>
            </tr><?php endforeach ?></tbody>
            <tfoot><tr><th>Total</th><td><?= array_sum(array_column($daily, 'count')) ?></td><td><?= rupiah(array_sum(array_column($daily, 'total'))) ?></td></tr></tfoot>
        </table></div>
    <?php endif ?>
</section>
