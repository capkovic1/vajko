<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Product $produkt */

use App\Models\Review;

$recenzie = $produkt->getAllRelated(Review::class, 'produkt_id');
?>

<main class="section">
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="<?= $link->url('home.eshop') ?>" class="btn">&larr; Späť na e-shop</a>
        </div>

        <!-- Hlavná karta produktu -->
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

        <!-- Sekcia pre recenzie a formulár -->
        <div style="margin-top: 40px; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h2>Recenzie od zákazníkov</h2>

            <!-- Zoznam existujúcich recenzií -->
            <div style="margin-top: 20px; margin-bottom: 30px;">
                <?php if (!empty($recenzie)): ?>
                    <?php foreach ($recenzie as $recenzia): ?>
                        <div style="border-bottom: 1px solid #eee; padding: 15px 0;">

                            <!-- Zobrazenie recenzie -->
                            <div id="review-view-<?= $recenzia->getId() ?>">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                                    <div>
                                        <strong><?= htmlspecialchars($recenzia->getAutor()) ?></strong>
                                        <span style="color: #f39c12; font-weight: bold; margin-left: 10px;">
                                             <?= str_repeat('★', $recenzia->getHodnotenie()) ?><span style="color: #ddd;"><?= str_repeat('★', 5 - $recenzia->getHodnotenie()) ?></span>
                                        </span>
                                    </div>

                                    <!-- Akčné tlačidlá pre recenziu -->
                                    <div style="display: flex; gap: 8px;">
                                        <button type="button" onclick="toggleEditReview(<?= $recenzia->getId() ?>)" style="background: #f0ad4e; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.85rem;">Upraviť</button>
                                        <a href="<?= $link->url('product.deleteReview', ['review_id' => $recenzia->getId()]) ?>" onclick="return confirm('Naozaj chceš vymazať túto recenziu?');" style="background: #d9534f; color: white; text-decoration: none; padding: 4px 10px; border-radius: 4px; font-size: 0.85rem;">Vymazať</a>
                                    </div>
                                </div>

                                <p style="color: #555; margin: 5px 0;"><?= nl2br(htmlspecialchars($recenzia->getKomentar())) ?></p>
                                <small style="color: #999;"><?= $recenzia->getDatum() ?></small>
                            </div>

                            <!-- Skrytý formulár na úpravu recenzie -->
                            <form id="review-edit-<?= $recenzia->getId() ?>" action="<?= $link->url('product.editReview', ['review_id' => $recenzia->getId()]) ?>" method="POST" style="display: none; background: #f9f9f9; padding: 15px; border-radius: 6px; margin-top: 10px;">
                                <div style="margin-bottom: 10px;">
                                    <label style="display: block; font-size: 0.9rem; font-weight: bold;">Meno:</label>
                                    <input type="text" name="autor" value="<?= htmlspecialchars($recenzia->getAutor()) ?>" required style="width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
                                </div>

                                <div style="margin-bottom: 10px;">
                                    <label style="display: block; font-size: 0.9rem; font-weight: bold;">Hodnotenie:</label>
                                    <select name="hodnotenie" required style="width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
                                        <?php for ($i = 5; $i >= 1; $i--): ?>
                                            <option value="<?= $i ?>" <?= $recenzia->getHodnotenie() == $i ? 'selected' : '' ?>>
                                                <?= str_repeat('★', $i) . str_repeat('☆', 5 - $i) ?> (<?= $i ?>/5)
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div style="margin-bottom: 10px;">
                                    <label style="display: block; font-size: 0.9rem; font-weight: bold;">Komentár:</label>
                                    <textarea name="komentar" rows="3" required style="width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px;"><?= htmlspecialchars($recenzia->getKomentar()) ?></textarea>
                                </div>

                                <div style="display: flex; gap: 10px;">
                                    <button type="submit" style="background: #27ae60; color: white; border: none; padding: 6px 14px; border-radius: 4px; cursor: pointer;">Uložiť zmeny</button>
                                    <button type="button" onclick="toggleEditReview(<?= $recenzia->getId() ?>)" style="background: #7f8c8d; color: white; border: none; padding: 6px 14px; border-radius: 4px; cursor: pointer;">Zrušiť</button>
                                </div>
                            </form>

                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #666;">Tento produkt zatiaľ nemá žiadne recenzie. Buď prvý, kto ho ohodnotí!</p>
                <?php endif; ?>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 30px;">

            <!-- Formulár na pridanie recenzie (volá metódu addReview) -->
            <h3>Napísať recenziu</h3>
            <form action="<?= $link->url('product.addReview', ['id' => $produkt->getId()]) ?>" method="POST" style="margin-top: 20px;">

                <!-- Meno autora -->
                <div style="margin-bottom: 15px;">
                    <label for="autor" style="display: block; margin-bottom: 5px; font-weight: bold;">Tvoje meno:</label>
                    <input type="text" id="autor" name="autor" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" placeholder="Zadaj svoje meno">
                </div>

                <!-- Výber hviezdičiek (Hodnotenie) -->
                <div style="margin-bottom: 15px;">
                    <label for="hodnotenie" style="display: block; margin-bottom: 5px; font-weight: bold;">Hodnotenie:</label>
                    <select id="hodnotenie" name="hodnotenie" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="5">★★★★★ (5/5 - Výborne)</option>
                        <option value="4">★★★★☆ (4/5 - Veľmi dobre)</option>
                        <option value="3">★★★☆☆ (3/5 - Dobré)</option>
                        <option value="2">★★☆☆☆ (2/5 - Slabé)</option>
                        <option value="1">★☆☆☆☆ (1/5 - Zlé)</option>
                    </select>
                </div>

                <!-- Komentár -->
                <div style="margin-bottom: 20px;">
                    <label for="komentar" style="display: block; margin-bottom: 5px; font-weight: bold;">Tvoj komentár:</label>
                    <textarea id="komentar" name="komentar" rows="4" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" placeholder="Napíš, čo si o produkte myslíš..."></textarea>
                </div>

                <!-- Tlačidlo pre odoslanie -->
                <div>
                    <button type="submit" class="btn btn-primary" style="background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem;">Odoslať recenziu</button>
                </div>
            </form>
        </div>
    </div>
</main>

<!-- JavaScript na prepínanie inline formulára pre úpravu recenzie -->
<script>
    function toggleEditReview(id) {
        const viewBlock = document.getElementById('review-view-' + id);
        const editForm = document.getElementById('review-edit-' + id);

        if (editForm.style.display === 'none') {
            editForm.style.display = 'block';
            viewBlock.style.display = 'none';
        } else {
            editForm.style.display = 'none';
            viewBlock.style.display = 'block';
        }
    }
</script>