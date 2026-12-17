<div class="annonce">Livraison offerte dès 100 $</div>
<header class="entete">
 <a href="/" class="logo">Hexa<em>shop</em></a>
 <nav class="menu">
 <a href="/">Accueil</a>
 <a href="/produits">Produits</a>
 <?php foreach ($categories as $c) { ?>
 <a href="/categorie/<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a>
 <?php } ?>
 <a href="#contact">Contact</a>
 </nav>
 <a href="#" class="bouton">Panier</a>
</header>