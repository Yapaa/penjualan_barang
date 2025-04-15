<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Pelanggan $pelanggan
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Pelanggan'), ['action' => 'edit', $pelanggan->PelangganID], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Pelanggan'), ['action' => 'delete', $pelanggan->PelangganID], ['confirm' => __('Are you sure you want to delete # {0}?', $pelanggan->PelangganID), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Pelanggan'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Pelanggan'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="pelanggan view content">
            <h3><?= h($pelanggan->PelangganID) ?></h3>
            <table>
                <tr>
                    <th><?= __('NamaPelanggan') ?></th>
                    <td><?= h($pelanggan->NamaPelanggan) ?></td>
                </tr>
                <tr>
                    <th><?= __('NomorTelepon') ?></th>
                    <td><?= h($pelanggan->NomorTelepon) ?></td>
                </tr>
                <tr>
                    <th><?= __('PelangganID') ?></th>
                    <td><?= $this->Number->format($pelanggan->PelangganID) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Alamat') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($pelanggan->Alamat)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>