<section class="hero-modern">
    <div class="hero-inner">
        <h1 class="hero-title">Find your student home — and the right roommates.</h1>
        <p class="hero-subtext">Search by university, filter by budget and room type. We match you with compatible roommates based on lifestyle, origin, and preferences.</p>
        <form action="/search" method="get" class="search-bar-premium" role="search">
            <div class="search-field">
                <label for="home-q">Université</label>
                <input type="text" id="home-q" name="q" placeholder="Université ou ville..." value="" aria-label="Université ou ville">
            </div>
            <div class="search-divider"></div>
            <div class="search-field">
                <label for="home-budget">Budget</label>
                <select id="home-budget" name="budget_max" aria-label="Budget max">
                    <option value="">Tout budget</option>
                    <option value="1500">≤ 1 500 EGP</option>
                    <option value="2500">≤ 2 500 EGP</option>
                    <option value="4000">≤ 4 000 EGP</option>
                    <option value="6000">≤ 6 000 EGP</option>
                </select>
            </div>
            <div class="search-divider"></div>
            <div class="search-field">
                <label for="home-room">Type de chambre</label>
                <select id="home-room" name="room_type" aria-label="Type de chambre">
                    <option value="">Tous</option>
                    <option value="single">Individuelle</option>
                    <option value="shared">Partagée</option>
                    <option value="apartment">Appartement</option>
                </select>
            </div>
            <div class="search-actions">
                <button type="submit" class="btn btn-search">Rechercher</button>
            </div>
        </form>
    </div>
</section>

<?php if (!empty($popularUniversities)): ?>
<section class="section section-universities">
    <div class="section-inner">
        <h2 class="section-title">Universités populaires</h2>
        <div class="university-scroll">
            <div class="university-track">
                <?php foreach ($popularUniversities as $u): ?>
                <a href="/search?university_id=<?= (int)$u['id'] ?>" class="university-card">
                    <span class="university-card-bg"></span>
                    <span class="university-card-overlay">
                        <span class="university-card-name"><?= \App\Helpers\e($u['name']) ?></span>
                        <span class="university-card-count"><?= (int)($u['listing_count'] ?? 0) ?> annonce(s)</span>
                    </span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-how" id="how-it-works">
    <div class="section-inner">
        <h2 class="section-title">Comment ça marche</h2>
        <div class="how-grid">
            <div class="how-step">
                <div class="how-icon" aria-hidden="true">1</div>
                <h3>Rechercher</h3>
                <p>Choisissez votre université, budget et type de logement. Parcourez les annonces avec places disponibles.</p>
            </div>
            <div class="how-step">
                <div class="how-icon" aria-hidden="true">2</div>
                <h3>Comparer la compatibilité</h3>
                <p>Consultez votre score de compatibilité avec les colocs et le résumé anonyme (âge, origine, habitudes).</p>
            </div>
            <div class="how-step">
                <div class="how-icon" aria-hidden="true">3</div>
                <h3>Postuler et emménager</h3>
                <p>Postulez en un clic. Le propriétaire valide. Une fois accepté, vous faites partie de la colocation.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-compat">
    <div class="section-inner">
        <h2 class="section-title">Matching intelligent</h2>
        <p class="section-lead">Notre algorithme prend en compte ce qui compte pour une bonne colocation&nbsp;:</p>
        <ul class="compat-list">
            <li><span class="compat-badge">Même ville d’origine</span></li>
            <li><span class="compat-badge">Âge proche</span></li>
            <li><span class="compat-badge">Rythme de vie (propreté, sommeil)</span></li>
            <li><span class="compat-badge">Logement adapté au genre</span></li>
        </ul>
    </div>
</section>

<section class="section section-listings">
    <div class="section-inner">
        <h2 class="section-title">Annonces à la une</h2>
        <?php if (empty($featuredListings)): ?>
        <div class="empty-state">
            <p>Aucune annonce pour le moment. Inscrivez-vous comme propriétaire pour publier un logement.</p>
            <a href="/register" class="btn btn-primary">S'inscrire</a>
        </div>
        <?php else: ?>
        <div class="listings-grid">
            <?php foreach ($featuredListings as $l):
                $occupied = (int)($l['occupied_spots'] ?? 0);
                $total = (int)($l['total_spots'] ?? 0);
                $available = max(0, $total - $occupied);
                $isFav = isset($favoriteListingIds) && in_array((int)$l['id'], $favoriteListingIds);
            ?>
            <a href="/listings/<?= (int)$l['id'] ?>" class="listing-card-premium">
                <div class="listing-card-image-wrap">
                    <div class="listing-card-image"></div>
                    <span class="listing-card-price-tag"><?= number_format((float)$l['price']) ?> EGP<span>/mois</span></span>
                </div>
                <?php if ($user && $user['role'] === 'student'): ?>
                <form action="/listings/<?= (int)$l['id'] ?>/favorite" method="post" class="listing-card-fav" onclick="event.preventDefault(); event.stopPropagation(); this.submit();">
                    <?= \App\Helpers\csrf_field() ?>
                    <button type="submit" class="fav-btn <?= $isFav ? 'is-fav' : '' ?>" aria-label="<?= $isFav ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="<?= $isFav ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </button>
                </form>
                <?php endif; ?>
                <div class="listing-card-body">
                    <span class="listing-card-university"><?= \App\Helpers\e($l['university_name'] ?? '') ?></span>
                    <h3 class="listing-card-title"><?= \App\Helpers\e($l['title']) ?></h3>
                    <span class="listing-card-meta"><?= \App\Helpers\e($l['room_type'] ?? '') ?></span>
                    <span class="listing-card-spots"><?= $occupied ?> / <?= $total ?> places</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="section-cta">
            <a href="/search" class="btn btn-primary">Voir toutes les annonces</a>
        </div>
        <?php endif; ?>
    </div>
</section>
