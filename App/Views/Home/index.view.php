<section class="hero">
    <div class="container hero-content">
        <h1>Posuň svoje hranice</h1>
        <p>Nauč sa tie najlepšie trickingové pohyby od profesionálov. Pridaj sa k nám na workshopy po celom Slovensku.</p>
        <a href="#eshp" class="btn btn-large">Začať trénovať</a>
    </div>
</section>

<!-- Sekcia: Workshopy -->
<section id="eshp" class="section">
    <div class="container">
        <div class="section-header">
            <h2>Workshopy</h2>
            <p>Vyber si z našich aktuálnych ponúk a rezervuj si miesto.</p>
        </div>

        <h1>Aktuálne workshopy</h1>

        <div class="grid">
            <?php if (!empty($workshopy)): ?>
                <?php foreach ($workshopy as $workshop): ?>
                    <article class="card">
                        <div class="card-image" style="display: flex; align-items: center; justify-content: center; background: #eee; height: 150px;">Fotografia</div>
                        <div class="card-content">
                            <h3 class="card-title"><?= htmlspecialchars($workshop->getNazov()) ?></h3>

                            <!-- Zobrazenie adresy -->
                            <p style="font-size: 0.9rem; color: #666; margin: 8px 0;">
                                📍 <?= htmlspecialchars($workshop->getAdresa()) ?>
                            </p>

                            <div class="card-footer" style="margin-top: 15px;">
                                <span class="price"><?= number_format($workshop->getCena(), 2, ',', ' ') ?> €</span>
                            </div>
                            <a href="#" class="btn btn-outline" style="margin-top: 15px; display: inline-block;">Prihlásiť sa</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Zatiaľ nie sú dostupné žiadne workshopy.</p>
            <?php endif; ?>
        </div>
    </div>
</section>