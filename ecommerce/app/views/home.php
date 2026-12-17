<section class="banniere">
 <div class="banniere-texte">
 <h1>Le vestiaire <em>de la saison</em></h1>
 <p>Des pièces simples, bien coupées.</p>
 <a href="/produits" class="bouton">Voir les produits</a>
 <a href="#nouveautes" class="lien-souligne">Les nouveautés</a>
 </div>
 <img src="/assets/images/left-banner-image.jpg" alt="Bannière">
</section>

<section class="bande">
 <?php foreach ($categories as $c) { ?>
 <a href="/categorie/<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a>
 <?php } ?>
</section>

<section class="conteneur">
 <h2 class="titre-section">Quatre façons de <em>s'habiller</em></h2>
 <div class="vignettes">
 <?php foreach ($categories as $i => $c) { ?>
 <a href="/categorie/<?= $c['id'] ?>" class="vignette">
 <span class="numero">0<?= $i + 1 ?></span>
 <img src="/assets/images/<?= htmlspecialchars($c['image']) ?>" alt="<?= htmlspecialchars($c['nom']) ?>">
 <h3><?= htmlspecialchars($c['nom']) ?></h3>
 <p><?= htmlspecialchars($c['description']) ?></p>
 </a>
 <?php } ?>
 </div>
</section>

<section class="conteneur" id="nouveautes">
 <h2 class="titre-section">Les <em>nouveautés</em></h2>
 <?php foreach ($categories as $c) { ?>
 <div class="bloc-nouveautes">
 <div class="entete-bloc">
 <h3><?= htmlspecialchars($c['nom']) ?></h3>
 <a href="/categorie/<?= $c['id'] ?>">Tout voir</a>
 </div>
 <div class="grille">
 <?php foreach (derniers_produits($c['id'], 3) as $p) { ?>
 <a href="/produit/<?= $p['id'] ?>" class="carte carte-petite">
 <img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
 <h3><?= htmlspecialchars($p['nom']) ?></h3>
 <p>$<?= number_format($p['prix'], 2, '.', '') ?></p>
 </a>
 <?php } ?>
 </div>
 </div>
 <?php } ?>
</section>

<section class="maroquinerie">
 <div class="conteneur">
 <div>
 <h2 class="titre-section">Maroquinerie <em>d'atelier</em></h2>
 <p>Des sacs et des accessoires en cuir, faits pour durer.</p>
 <a href="/produits" class="bouton">Découvrir</a>
 </div>
 <img src="/assets/images/explore-image-01.jpg" alt="Maroquinerie">
 </div>
</section>

<section class="conteneur lettre">
 <h2 class="titre-section">Lettre d'<em>information</em></h2>
 <p>Recevez les nouveautés chaque mois.</p>
 <input type="email" placeholder="Votre e-mail">
 <a href="#" class="bouton">S'inscrire</a>
</section>