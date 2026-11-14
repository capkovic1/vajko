<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Product[] $produkty */
?>

<main class="section">
    <div class="container">
        <!-- Nadpis stránky -->
        <div class="section-header">
            <h1>E-shop</h1>
            <p>Vyber si svoj produkt.</p>
        </div>

        <div class="grid">

            <?php if (!empty($produkty)): ?>
                <?php foreach ($produkty as $produkt): ?>
                    <div class="card">
                        <a href="<?= $link->url('product.detail', ['id' => $produkt->getId()]) ?>" style="text-decoration: none; color: inherit; display: block;">
                            <div class="card-image" style="padding: 0; overflow: hidden; height: 200px;">
                                <?php if ($produkt->getCestaKObrazku()): ?>
                                    <img src="<?= $link->asset($produkt->getCestaKObrazku()) ?>" alt="<?= htmlspecialchars($produkt->getNazov()) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #eee;">Fotografia</div>
                                <?php endif; ?>
                            </div>

                            <div class="card-content">
                                <h3 class="card-title"><?= htmlspecialchars($produkt->getNazov()) ?></h3>
                                <div class="card-footer" style="margin-top: 10px;">
                                    <span class="price"><?= number_format($produkt->getCena(), 2, ',', ' ') ?> €</span>
                                    <span class="stock">Skladom: <?= $produkt->getMnozstvo() ?> ks</span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Zatiaľ nie sú dostupné žiadne produkty.</p>
            <?php endif; ?>

        </div>
    </div>
</main>