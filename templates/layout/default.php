<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'CakePHP: the rapid development php framework';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <div style="display: flex; min-height: 100vh;">
        <div style="width: 220px; background-color: #2c3e50; color: white; padding: 20px;">
            <h3 style="color: #ecf0f1;">Penjualan Barang</h3>
            <ul style="list-style: none; padding: 0;">
                <li><?= $this->Html->link('Product', ['controller' => 'Produk', 'action' => 'index'], ['style' => 'color:white; text-decoration:none; display:block; padding:8px']) ?></li>
                <li><?= $this->Html->link('Pelanggan', ['controller' => 'Pelanggan', 'action' => 'index'], ['style' => 'color:white; text-decoration:none; display:block; padding:8px']) ?></li>
                <li><?= $this->Html->link('Penjualan', ['controller' => 'Penjualan', 'action' => 'index'], ['style' => 'color:white; text-decoration:none; display:block; padding:8px']) ?></li>
                <li><?= $this->Html->link('Detail Penjualan', ['controller' => 'Detailpenjualan', 'action' => 'index'], ['style' => 'color:white; text-decoration:none; display:block; padding:8px']) ?></li>
            </ul>
        </div>

        <div style="flex: 1; padding: 20px;">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </div>

    <!-- <nav class="top-nav">
        <div class="top-nav-title">
            <a href="<= $this->Url->build('/') ?>"><span>Cake</span>PHP</a>
        </div>
        <div class="top-nav-links">
            <a target="_blank" rel="noopener" href="https://book.cakephp.org/5/">Documentation</a>
            <a target="_blank" rel="noopener" href="https://api.cakephp.org/">API</a>
        </div>
    </nav>
    <main class="main">
        <div class="container">
            <= $this->Flash->render() ?>
            <= $this->fetch('content') ?>
        </div>
    </main> -->
    <footer>
    </footer>
</body>
</html>
