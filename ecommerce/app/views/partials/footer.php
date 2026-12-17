<footer class="pied" id="contact">
 <div class="conteneur pied-grille">
 <div>
 <a href="/" class="logo">Hexa<em>shop</em></a>
 <p>Une boutique en ligne simple et soignée.</p>
 </div>
 <div>
 <h4>Boutique</h4>
 <?php foreach ($categories as $c) { ?>
 <a href="/categorie/<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a>
 <?php } ?>
 </div>
 <div>
 <h4>Contact</h4>
 <p>contact@hexashop.mg</p>
 </div>
 </div>
</footer>