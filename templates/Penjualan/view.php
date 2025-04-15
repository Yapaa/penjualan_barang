<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Penjualan $penjualan
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Penjualan'), ['action' => 'edit', $penjualan->PenjualanID], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Penjualan'), ['action' => 'delete', $penjualan->PenjualanID], ['confirm' => __('Are you sure you want to delete # {0}?', $penjualan->PenjualanID), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Penjualan'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Penjualan'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="penjualan view content">
            <h3><?= h($penjualan->PenjualanID) ?></h3>
            <table>
                <tr>
                    <th><?= __('PenjualanID') ?></th>
                    <td><?= $this->Number->format($penjualan->PenjualanID) ?></td>
                </tr>
                <tr>
                    <th><?= __('TotalHarga') ?></th>
                    <td><?= $penjualan->TotalHarga === null ? '' : $this->Number->format($penjualan->TotalHarga) ?></td>
                </tr>
                <tr>
                    <th><?= __('PelangganID') ?></th>
                    <td><?= $penjualan->PelangganID === null ? '' : $this->Number->format($penjualan->PelangganID) ?></td>
                </tr>
                <tr>
                    <th><?= __('TanggalPenjualan') ?></th>
                    <td><?= h($penjualan->TanggalPenjualan) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>