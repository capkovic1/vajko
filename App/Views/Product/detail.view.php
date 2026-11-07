<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Product $produkt */
?>

<main class="section">
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="<?= $link->url('home.eshop') ?>" class="btn">&larr; Späť na e-shop</a>
        </div>

        <div style="display: flex; gap: 40px; flex-wrap: wrap; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <!-- Ľavá strana: Veľký obrázok -->
            <div style="flex: 1; min-width: 300px;">
                <?php if ($produkt->getCestaKObrazku()): ?>
                    <img src="<?= $link->asset($produkt->getCestaKObrazku()) ?>" alt="<?= htmlspecialchars($produkt->getNazov()) ?>" style="width: 100%; border-radius: 8px; object-fit: cover;">
                <?php else: ?>
                    <div style="width: 100%; height: 300px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 8px;">Bez fotky</div>
                <?php endif; ?>
            </div>

            <!-- Pravá strana: Informácie o produkte -->
            <div style="flex: 1; min-width: 300px;">
                <h1><?= htmlspecialchars($produkt->getNazov()) ?></h1>
                <p style="font-size: 1.5rem; color: #2c3e50; font-weight: bold; margin: 15px 0;">
                    <?= number_format($produkt->getCena(), 2, ',', ' ') ?> €
                </p>

                <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">
                    <?= nl2br(htmlspecialchars($produkt->getPopis() ?? 'Bez popisu.')) ?>
                </p>

                <p style="margin-bottom: 20px; font-weight: 500;">
                    Dostupnosť na sklade: <span style="color: #27ae60;"><?= $produkt->getMnozstvo() ?> ks</span>
                </p>

            </div>
        </div>
    </div>
</main>