<section class="conteneur">
 <p class="fil"><a href="/">Accueil</a> / <a href="/produits">Produits</a> / <?= htmlspecialchars($produit['nom']) ?></p>

 <div class="fiche">
 <div class="fiche-photo">
 <img src="/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
 </div>
 <div class="fiche-infos">
 <a href="/categorie/<?= $produit['categorie_id'] ?>" class="fiche-categorie"><?= htmlspecialchars($produit['categorie_nom']) ?></a>
 <h1><?= htmlspecialchars($produit['nom']) ?></h1>
 <p class="fiche-prix">$<?= number_format($produit['prix'], 2, '.', '') ?></p>
 <p><?= htmlspecialchars($produit['description']) ?></p>

 <div class="quantite">
 <button type="button" onclick="changer(-1)">−</button>
 <span id="q">1</span>
 <button type="button" onclick="changer(1)">+</button>
 <span>Total : $<span id="total"><?= number_format($produit['prix'], 2, '.', '') ?></span></span>
 </div>
 <a href="#" class="bouton">Ajouter au panier</a>
 </div>
 </div>

 <h2 class="titre-section">Vous aimerez <em>aussi</em></h2>
 <div class="grille">
 <?php foreach ($autres as $p) { ?>
 <a href="/produit/<?= $p['id'] ?>" class="carte">
 <img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
 <h3><?= htmlspecialchars($p['nom']) ?></h3>
 <p>$<?= number_format($p['prix'], 2, '.', '') ?></p>
 </a>
 <?php } ?>
 </div>
</section>

<script>
var q = 1, price = <?= (float) $produit['prix'] ?>;
function changer(n) {
 q = q + n;
 if (q < 1) {
 q = 1;
 }
 document.getElementById('q').textContent = q;
 document.getElementById('total').textContent = (q * price).toFixed(2);
}
</script>