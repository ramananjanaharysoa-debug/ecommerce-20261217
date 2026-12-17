<section class="container" style="padding: 80px 0;">

    <p>
        <a href="/">Accueil</a> /
        <a href="/produits">Produits</a> /
        <?= htmlspecialchars($produit['categorie_nom']) ?> /
        <?= htmlspecialchars($produit['nom']) ?>
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 50px; margin-top: 40px;">

        <div>
            <img
                src="/<?= htmlspecialchars($produit['photo']) ?>"
                alt="<?= htmlspecialchars($produit['nom']) ?>"
                style="width: 100%;"
            >
        </div>

        <div>

            <p><?= htmlspecialchars($produit['categorie_nom']) ?></p>

            <h1><?= htmlspecialchars($produit['nom']) ?></h1>

            <h2>
                <?= number_format($produit['prix'], 2, '.', '') ?> $
            </h2>

            <p>
                <?= htmlspecialchars($produit['description']) ?>
            </p>

            <div style="margin-top: 30px;">

                <label for="quantite">Quantité :</label>

                <input
                    type="number"
                    id="quantite"
                    value="1"
                    min="1"
                    style="width: 70px; padding: 10px;"
                >

            </div>

            <h3>
                Total :
                <span id="total">
                    <?= number_format($produit['prix'], 2, '.', '') ?>
                </span> $
            </h3>

        </div>

    </div>

    <hr style="margin: 60px 0;">

    <h2>Produits similaires</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-top: 30px;">

        <?php foreach ($autres as $autre): ?>

            <div>

                <a href="/produit/<?= (int) $autre['id'] ?>">
                    <img
                        src="/<?= htmlspecialchars($autre['photo']) ?>"
                        alt="<?= htmlspecialchars($autre['nom']) ?>"
                        style="width: 100%;"
                    >
                </a>

                <h3>
                    <?= htmlspecialchars($autre['nom']) ?>
                </h3>

                <p>
                    <?= number_format($autre['prix'], 2, '.', '') ?> $
                </p>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<script>
    const quantite = document.getElementById('quantite');
    const total = document.getElementById('total');
    const prix = <?= (float) $produit['prix'] ?>;

    quantite.addEventListener('input', function () {
        let q = parseInt(this.value);

        if (isNaN(q) || q < 1) {
            q = 1;
        }

        total.textContent = (prix * q).toFixed(2);
    });
</script>