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
            <?= $this->Html->link(__('List Pelanggan'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="pelanggan form content">
            <?= $this->Form->create($pelanggan) ?>
            <fieldset>
                <legend><?= __('Add Pelanggan') ?></legend>
                <?php
                    echo $this->Form->control('NamaPelanggan');
                    echo $this->Form->control('NomorTelepon');
                    echo $this->Form->control('Alamat');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
