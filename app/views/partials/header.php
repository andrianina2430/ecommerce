<ul class="nav">
        <li><a href="/" class="Accueil">Accueil</a></li>

        <?php foreach ($categories as $c): ?>
            <li><a href="/categorie/<?= (int)$c['id'] ?>"><?= e($c['nom'])?></a></li>
        <?php endforeach; ?>

        <li>
            <a href="javascript:;">Admin</a>
            <ul class="nav">
                <li><a href="/admin/produits">Produits</a></li>
                <li><a href="/admin/categories">Catégories</a></li>
            </ul>
        </li>
</ul>