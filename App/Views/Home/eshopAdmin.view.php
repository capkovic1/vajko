<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Product[] $produkty */
?>

<main class="section">
    <div class="container">
        <!-- Nadpis stránky + Tlačidlo na pridanie nového produktu -->
        <div class="section-header">
            <h1>E-shop - Správa produktov</h1>
            <p>Vyber si produkt alebo spravuj ponuku.</p>

            <div style="margin-top: 15px;">
                <a href="<?= $link->url('product.add') ?>" class="btn btn-primary">+ Pridať nový produkt</a>
            </div>
        </div>

        <div class="grid">

            <?php if (!empty($produkty)): ?>
                <?php foreach ($produkty as $produkt): ?>
                    <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                        <!-- Klikateľná časť na detail -->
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

                        <!-- Akčné tlačidlá pre CRUD (Úprava a Odstránenie) -->
                        <div class="card-actions" style="padding: 10px 15px; display: flex; gap: 10px; border-top: 1px solid #eee; background: #fafafa;">
                            <a href="<?= $link->url('product.edit', ['id' => $produkt->getId()]) ?>" class="btn btn-sm" style="background: #f0ad4e; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.85rem;">Upraviť</a>

                            <!-- ODSTRANENIE PRODUKTU -->
                            <a href="<?= $link->url('product.delete', ['id' => $produkt->getId()]) ?>" class="btn btn-sm" style="background: #d9534f; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.85rem;" onclick="return confirm('Naozaj chceš vymazať tento produkt?');">Vymazať</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Zatiaľ nie sú dostupné žiadne produkty.</p>
            <?php endif; ?>

        </div>
    </div>
</main>