<section class="container" style="padding: 80px 0;">

    <div style="text-align: center; margin-bottom: 40px;">
        <h2><?= htmlspecialchars($titre) ?></h2>
        <p>Découvrez notre collection.</p>
    </div>

    <div style="display: flex; gap: 30px; justify-content: center; flex-wrap: wrap; margin-bottom: 40px;">

        <a href="/produits">Tous</a>

        <?php foreach ($categories as $categorie): ?>
            <a href="/categorie/<?= (int) $categorie['id'] ?>">
                <?= htmlspecialchars($categorie['nom']) ?>
            </a>
        <?php endforeach; ?>

    </div>

    <?php if (empty($produits)): ?>

        <p style="text-align: center;">
            Aucun produit dans cette catégorie pour le moment.
        </p>

    <?php else: ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px;">

            <?php foreach ($produits as $produit): ?>

                <div>

                    <a href="/produit/<?= (int) $produit['id'] ?>">
                        <img
                            src="/<?= htmlspecialchars($produit['photo']) ?>"
                            alt="<?= htmlspecialchars($produit['nom']) ?>"
                            style="width: 100%;"
                        >
                    </a>

                    <h3>
                        <a href="/produit/<?= (int) $produit['id'] ?>">
                            <?= htmlspecialchars($produit['nom']) ?>
                        </a>
                    </h3>

                    <p>
                        <?= number_format($produit['prix'], 2, '.', '') ?> $
                    </p>

                    <p>
                        <?= htmlspecialchars($produit['categorie_nom']) ?>
                    </p>

                    <a href="/produit/<?= (int) $produit['id'] ?>">
                        Voir le produit
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>