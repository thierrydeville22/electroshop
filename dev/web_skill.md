# Intégrer le panier de démonstration dans la mega navbar

Ce guide décrit, étape par étape et sans en omettre, l'intégration réalisée à partir de `dev/components/cart.blade.php` et `dev/components/cart.js` dans la navbar. Il documente le panier de démonstration actuel ; il ne le connecte pas encore à une base de données ni à Livewire.

## Fichiers concernés

- Source du HTML : `dev/components/cart.blade.php`
- Source du JavaScript : `dev/components/cart.js`
- Vue finale : `resources/views/components/layouts/partials/mega_navbar.blade.php`
- Module JavaScript final : `resources/js/mega_navbar.js`
- Point d'entrée Vite : `resources/js/app.js`

## Étape 1 — Comprendre les deux fichiers source

1. Ouvrir `dev/components/cart.blade.php` et repérer `id="cart-mini-open"` : c'est le bouton qui ouvre le panier.
2. Repérer `id="cart-mini-panel"` : cet élément `<section>` est le panneau déroulant avec la liste des produits, les quantités, le sous-total et les boutons.
3. Repérer `id="cart-mini-status"` : cette région `role="status"` annonce les changements aux technologies d'assistance.
4. Ne pas copier toute la page source. Le fichier contient aussi un en-tête indépendant et une grille de produits de démonstration, qui n'ont pas leur place dans la navbar.
5. Ouvrir `dev/components/cart.js` et repérer le code compris dans sa balise `<script>`. Il initialise les écouteurs du bouton et du panneau, les contrôles de quantité, la suppression/restauration et le calcul des totaux.

## Étape 2 — Repérer le panier à remplacer dans la navbar

Dans `mega_navbar.blade.php`, repérer l'ancien lien « Cart » dans le groupe des actions (à côté des liens de recherche et de compte). Ce lien n'était qu'une icône décorative : il ne contrôlait ni panneau ni quantité.

Remplacer ce lien par le bouton de panier de la source, en gardant son identifiant `cart-mini-open`, son compteur `cart-mini-badge` et ses attributs d'accessibilité (`aria-controls`, `aria-expanded`, `aria-label`). Le bouton doit être un `<button type="button">`, car il ouvre un panneau au lieu de naviguer vers une autre page.

## Étape 3 — Créer la racine attendue par le JavaScript

Entourer le bouton et le panneau dans un élément avec `id="cart-mini"` et la classe `relative` :

```blade
<div id="cart-mini" class="relative">
    <!-- bouton et panneau -->
</div>
```

Le JavaScript commence par rechercher cet identifiant. S'il ne trouve pas la racine, il s'arrête sans erreur. La classe `relative` sert de repère au panneau qui utilise un positionnement absolu, afin qu'il s'affiche sous le bouton du panier.

## Étape 4 — Copier le panneau et les annonces accessibles

1. Copier le `<section id="cart-mini-panel">` complet depuis `cart.blade.php` dans `#cart-mini`, après le bouton.
2. Conserver tous les identifiants utilisés par le JavaScript : `cart-mini-panel`, `cart-mini-title`, `cart-mini-count`, `cart-mini-empty`, `cart-mini-subtotal` et `cart-mini-checkout`.
3. Conserver les attributs `data-*` des lignes et commandes : `data-line`, `data-price`, `data-name`, `data-body`, `data-gone`, `data-qty`, `data-each`, `data-line-total`, `data-step`, `data-remove` et `data-undo`. Le JavaScript s'appuie dessus pour agir sur la bonne ligne.
4. Copier aussi le paragraphe `cart-mini-status` avec `role="status"` dans la racine. Le script y annonce les changements de quantité et de sous-total.
5. Ne pas copier le conteneur de page `#cart-mini` original, son en-tête ni la grille de produits de démonstration. Seuls le bouton, le panneau et la région de statut sont nécessaires.

## Étape 5 — Vérifier le positionnement et l'état initial

- Le panneau doit garder `hidden` au chargement et s'ouvrir seulement après activation du bouton.
- Le bouton et le panneau doivent être frères dans `#cart-mini` pour que le positionnement absolu parte de cette zone.
- Le badge, le titre, le sous-total et les exemples doivent afficher les mêmes valeurs initiales que les lignes présentes.
- Les classes Tailwind du panneau gardent son apparence, son adaptation mobile et son thème sombre.

Dans l'exemple copié, les deux lignes ont une quantité initiale de `1` et leurs prix sont `£695.00` et `£249.00`. Le compteur et sous-total initiaux affichés sont donc respectivement `2` et `£944.00`.

## Étape 6 — Déplacer le code JavaScript dans le module

1. Copier le contenu JavaScript de `dev/components/cart.js` dans `resources/js/mega_navbar.js`.
2. Ne pas conserver les balises `<script>` dans un fichier `.js` : elles sont réservées au HTML.
3. Garder le code dans une fonction d'initialisation qui attend `DOMContentLoaded` si le document est encore en chargement. Ainsi, les éléments HTML existent au moment où le script cherche `cart-mini`.
4. Garder la vérification initiale de la racine (`if (!root) return;`) afin que le script puisse être chargé sur des pages qui n'incluent pas le panier.
5. Vérifier que `resources/js/app.js` importe déjà `./mega_navbar.js`. Cet import fait entrer le code dans le bundle Vite ; il ne faut pas ajouter une seconde balise `<script>` dans Blade.

## Étape 7 — Comprendre ce que fait le JavaScript copié

1. À l'ouverture, le script synchronise `aria-expanded` et la visibilité du panneau.
2. La touche Échap ferme le panneau et rend le focus au bouton. Un clic à l'extérieur ou une sortie de focus le ferme également.
3. Les boutons `data-step` augmentent ou diminuent la quantité sans passer sous `1` ni dépasser le stock indiqué par `max`.
4. La saisie directe d'une quantité est prise en compte si elle est entière et dans les limites. À la sortie du champ, une valeur invalide est ramenée dans les limites.
5. Le bouton `data-remove` masque une ligne et affiche une action d'annulation `data-undo`.
6. Après chaque changement, `render()` recalcule le nombre d'articles, le sous-total, le badge et l'état du bouton de paiement.
7. Le texte modifié est annoncé par la région `cart-mini-status`.

## Étape 8 — Construire pour vérifier l'intégration

Depuis la racine du projet, exécuter :

```sh
npm run build
```

La compilation réussie confirme que Vite peut analyser et empaqueter le module JavaScript ainsi que les classes CSS utilisées. Elle ne vérifie pas le comportement interactif dans un navigateur ; pour cela, ouvrir une page qui affiche la navbar puis vérifier l'ouverture, la fermeture, les quantités, la suppression/restauration et le sous-total.

## Limites à connaître avant de brancher le vrai panier

- Les lignes, produits, prix, images et stocks copiés sont des données statiques de démonstration.
- Les modifications de quantité ne sont pas enregistrées côté serveur et seront perdues au rechargement.
- Les liens « View bag » et les boutons « Checkout » utilisent encore des destinations ou comportements provisoires.
- Pour une vraie boutique, remplacer ces exemples par les données du panier Laravel/Livewire et recalculer prix, disponibilité et total côté serveur. Ne jamais considérer le total calculé uniquement dans le navigateur comme fiable.
