<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= e($categorie['nom']) ?></h2>
                    <span><?= count($produits) ?> produit(s)</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <?php if (!$produits): ?>
                <div class="col-12"><p>Aucun produit dans cette catégorie.</p></div>
            <?php endif; ?>

            <?php foreach ($produits as $p): ?>
                <div class="col-lg-4">
                    <div class="item">
                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li><a href="/produit/<?= (int)$p['id'] ?>"><i class="fa fa-eye"></i></a></li>
                                    <li><a href="/produit/<?= (int)$p['id'] ?>"><i class="fa fa-star"></i></a></li>
                                    <li><a href="/produit/<?= (int)$p['id'] ?>"><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <a href="/produit/<?= (int)$p['id'] ?>">
                                <img src="<?= e(url_photo($p['photo'])) ?>" alt="<?= e($p['nom']) ?>">
                            </a>
                        </div>
                        <div class="down-content">
                            <h4><?= e($p['nom']) ?></h4>
                            <span><?= e(prix($p['prix'])) ?></span>
                            <?= etoiles((int)$p['note']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>