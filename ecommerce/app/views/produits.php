<section class="conteneur">
 <p class="fil"><a href="/">Accueil</a> / Produits</p>
 <h1 class="titre-section">Nos <em>produits</em></h1>

 <div class="onglets">
 <a href="/produits" class="<?= $active === null ? 'actif' : '' ?>">Tout</a>
 <?php foreach ($categories as $c) { ?>
 <a href="/categorie/<?= $c['id'] ?>" class="<?= $active === (int) $c['id'] ? 'actif' : '' ?>"><?= htmlspecialchars($c['nom']) ?></a>
 <?php } ?>
 </div>

 <?php if (count($produits) == 0) { ?>
 <p>Aucun produit pour le moment</p>
 <?php } else { ?>
 <div class="grille">
 <?php foreach ($produits as $p) { ?>
 <a href="/produit/<?= $p['id'] ?>" class="carte">
 <img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
 <h3><?= htmlspecialchars($p['nom']) ?></h3>
 <p>$<?= number_format($p['prix'], 2, '.', '') ?></p>
 </a>
 <?php } ?>
 </div>
 <?php } ?>
</section>