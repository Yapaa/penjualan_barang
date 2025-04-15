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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $penjualan->PenjualanID],
                ['confirm' => __('Are you sure you want to delete # {0}?', $penjualan->PenjualanID), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Penjualan'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="penjualan form content">
            <?= $this->Form->create($penjualan) ?>
            <fieldset>
                <legend><?= __('Edit Penjualan') ?></legend>
                <?php
                    echo $this->Form->control('TanggalPenjualan', ['empty' => true]);
                    echo $this->Form->control('TotalHarga');
                    echo $this->Form->control('PelangganID');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
