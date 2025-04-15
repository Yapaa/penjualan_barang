<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Detailpenjualan $detailpenjualan
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Detailpenjualan'), ['action' => 'edit', $detailpenjualan->DetailID], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Detailpenjualan'), ['action' => 'delete', $detailpenjualan->DetailID], ['confirm' => __('Are you sure you want to delete # {0}?', $detailpenjualan->DetailID), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Detailpenjualan'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Detailpenjualan'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detailpenjualan view content">
            <h3><?= h($detailpenjualan->DetailID) ?></h3>
            <table>
                <tr>
                    <th><?= __('DetailID') ?></th>
                    <td><?= $this->Number->format($detailpenjualan->DetailID) ?></td>
                </tr>
                <tr>
                    <th><?= __('PenjualanID') ?></th>
                    <td><?= $detailpenjualan->PenjualanID === null ? '' : $this->Number->format($detailpenjualan->PenjualanID) ?></td>
                </tr>
                <tr>
                    <th><?= __('ProdukID') ?></th>
                    <td><?= $detailpenjualan->ProdukID === null ? '' : $this->Number->format($detailpenjualan->ProdukID) ?></td>
                </tr>
                <tr>
                    <th><?= __('JumlahProduk') ?></th>
                    <td><?= $detailpenjualan->JumlahProduk === null ? '' : $this->Number->format($detailpenjualan->JumlahProduk) ?></td>
                </tr>
                <tr>
                    <th><?= __('Subtotal') ?></th>
                    <td><?= $detailpenjualan->Subtotal === null ? '' : $this->Number->format($detailpenjualan->Subtotal) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>