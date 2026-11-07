
<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Product $produkt */
?>

<main class="section">
    <div class="container" style="max-width: 600px;">
        <div style="margin-bottom: 20px;">
            <a href="<?= $link->url('product.index') ?>" class="btn">&larr; Späť na zoznam</a>
        </div>

        <div style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h1><?= $produkt->getId() ? 'Upraviť produkt' : 'Pridať nový produkt' ?></h1>

            <!-- Formulár odosiela dáta na akciu 'save' -->
            <form action="<?= $link->url('product.save') ?>" method="POST" style="margin-top: 20px;">

                <!-- Skryté pole pre ID (ak ID existuje, save() vie, že ide o úpravu) -->
                <?php if ($produkt->getId()): ?>
                    <input type="hidden" name="id" value="<?= $produkt->getId() ?>">
                <?php endif; ?>

                <!-- Názov -->
                <div style="margin-bottom: 15px;">
                    <label for="nazov" style="display: block; margin-bottom: 5px; font-weight: bold;">Názov produktu:</label>
                    <input type="text" id="nazov" name="nazov" value="<?= htmlspecialchars($produkt->getNazov()) ?>" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>

                <!-- Cena -->
                <div style="margin-bottom: 15px;">
                    <label for="cena" style="display: block; margin-bottom: 5px; font-weight: bold;">Cena (€):</label>
                    <input type="number" step="0.01" id="cena" name="cena" value="<?= htmlspecialchars($produkt->getCena()) ?>" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>

                <!-- Množstvo (pozor, presný názov stĺpca z databázy je 'mnozstvo') -->
                <div style="margin-bottom: 15px;">
                    <label for="mnozstvo" style="display: block; margin-bottom: 5px; font-weight: bold;">Množstvo na sklade:</label>
                    <input type="number" id="mnozstvo" name="mnozstvo" value="<?= htmlspecialchars($produkt->getMnozstvo()) ?>" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>

                <!-- Cesta k obrázku -->
                <div style="margin-bottom: 15px;">
                    <label for="cesta_k_obrazku" style="display: block; margin-bottom: 5px; font-weight: bold;">Cesta k obrázku (napr. images/tshirt.png):</label>
                    <input type="text" id="cesta_k_obrazku" name="cesta_k_obrazku" value="<?= htmlspecialchars($produkt->getCestaKObrazku()) ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>

                <!-- Popis -->
                <div style="margin-bottom: 20px;">
                    <label for="popis" style="display: block; margin-bottom: 5px; font-weight: bold;">Popis:</label>
                    <textarea id="popis" name="popis" rows="4" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"><?= htmlspecialchars($produkt->getPopis() ?? '') ?></textarea>
                </div>

                <!-- Tlačidlo na uloženie -->
                <div>
                    <button type="submit" class="btn btn-primary" style="background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem;">Uložiť zmeny</button>
                </div>
            </form>
        </div>
    </div>
</main>