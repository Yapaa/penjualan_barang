<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Pelanggan> $pelanggan
 */
?>
<div class="pelanggan index content">
    <?= $this->Html->link(__('New Pelanggan'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Pelanggan') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('PelangganID') ?></th>
                    <th><?= $this->Paginator->sort('NamaPelanggan') ?></th>
                    <th><?= $this->Paginator->sort('NomorTelepon') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pelanggan as $pelanggan): ?>
                <tr>
                    <td><?= $this->Number->format($pelanggan->PelangganID) ?></td>
                    <td><?= h($pelanggan->NamaPelanggan) ?></td>
                    <td><?= h($pelanggan->NomorTelepon) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $pelanggan->PelangganID]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $pelanggan->PelangganID]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $pelanggan->PelangganID],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $pelanggan->PelangganID),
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