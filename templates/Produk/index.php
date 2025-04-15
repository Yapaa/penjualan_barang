<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Produk> $produk
 */
?>
<div class="produk index content">
    <?= $this->Html->link(__('New Produk'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Produk') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('ProdukID') ?></th>
                    <th><?= $this->Paginator->sort('NamaProduk') ?></th>
                    <th><?= $this->Paginator->sort('Harga') ?></th>
                    <th><?= $this->Paginator->sort('stok') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produk as $produk): ?>
                <tr>
                    <td><?= $this->Number->format($produk->ProdukID) ?></td>
                    <td><?= h($produk->NamaProduk) ?></td>
                    <td><?= $produk->Harga === null ? '' : $this->Number->format($produk->Harga) ?></td>
                    <td><?= $produk->stok === null ? '' : $this->Number->format($produk->stok) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $produk->ProdukID]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $produk->ProdukID]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $produk->ProdukID],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $produk->ProdukID),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>