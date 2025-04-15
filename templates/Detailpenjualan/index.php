<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Detailpenjualan> $detailpenjualan
 */
?>
<div class="detailpenjualan index content">
    <?= $this->Html->link(__('New Detailpenjualan'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Detailpenjualan') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('DetailID') ?></th>
                    <th><?= $this->Paginator->sort('PenjualanID') ?></th>
                    <th><?= $this->Paginator->sort('ProdukID') ?></th>
                    <th><?= $this->Paginator->sort('JumlahProduk') ?></th>
                    <th><?= $this->Paginator->sort('Subtotal') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detailpenjualan as $detailpenjualan): ?>
                <tr>
                    <td><?= $this->Number->format($detailpenjualan->DetailID) ?></td>
                    <td><?= $detailpenjualan->PenjualanID === null ? '' : $this->Number->format($detailpenjualan->PenjualanID) ?></td>
                    <td><?= $detailpenjualan->ProdukID === null ? '' : $this->Number->format($detailpenjualan->ProdukID) ?></td>
                    <td><?= $detailpenjualan->JumlahProduk === null ? '' : $this->Number->format($detailpenjualan->JumlahProduk) ?></td>
                    <td><?= $detailpenjualan->Subtotal === null ? '' : $this->Number->format($detailpenjualan->Subtotal) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $detailpenjualan->DetailID]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $detailpenjualan->DetailID]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $detailpenjualan->DetailID],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $detailpenjualan->DetailID),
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