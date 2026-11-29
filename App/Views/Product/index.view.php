<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Product[] $produkty */
?>

<main class="section">
    <div class="container">
        <div class="section-header">
            <h1>E-shop</h1>
            <p>Vyber si svoj produkt.</p>
        </div>

        <?php if (!empty($produkty)): ?>
            <div id="product-filter-panel" class="filter-panel" style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; align-items: end;">
                <div>
                    <label for="filter-search">Hľadať podľa názvu</label><br>
                    <input type="text" id="filter-search" placeholder="Napr. tričko, workshop...">
                </div>

                <div>
                    <label for="filter-stock">Dostupnosť</label><br>
                    <select id="filter-stock">
                        <option value="all">Všetky</option>
                        <option value="in_stock">Len skladom</option>
                        <option value="out_of_stock">Vypredané</option>
                    </select>
                </div>

                <div>
                    <label for="filter-max-price">Max. cena (€)</label><br>
                    <input type="number" id="filter-max-price" min="0" step="0.01" placeholder="Napr. 50">
                </div>

                <div>
                    <label for="filter-sort">Triediť podľa</label><br>
                    <select id="filter-sort">
                        <option value="default">Pôvodné poradie</option>
                        <option value="name-asc">Názov (A–Z)</option>
                        <option value="name-desc">Názov (Z–A)</option>
                        <option value="price-asc">Cena (od najnižšej)</option>
                        <option value="price-desc">Cena (od najvyššej)</option>
                        <option value="stock-desc">Skladom (od najviac)</option>
                    </select>
                </div>

                <div>
                    <button type="button" id="filter-reset">Resetovať filtre</button>
                </div>
            </div>

            <div id="product-filter-summary" style="margin-bottom: 16px;"></div>

            <div class="grid" id="products-grid">
                <?php foreach ($produkty as $index => $produkt): ?>
                    <div
                            class="card"
                            data-index="<?= (int) $index ?>"
                            data-name="<?= htmlspecialchars(mb_strtolower(trim($produkt->getNazov())), ENT_QUOTES, 'UTF-8') ?>"
                            data-price="<?= htmlspecialchars((string) (float) $produkt->getCena(), ENT_QUOTES, 'UTF-8') ?>"
                            data-stock="<?= (int) $produkt->getMnozstvo() ?>"
                    >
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
            </div>

            <p id="product-filter-empty" style="display: none; margin-top: 16px;">
                Zadaným kritériám nevyhovuje žiadny produkt.
            </p>
        <?php else: ?>
            <p>Zatiaľ nie sú dostupné žiadne produkty.</p>
        <?php endif; ?>
    </div>
</main>