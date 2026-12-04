# Préparer la recherche produit avec Livewire

Ce document décrit comment rendre fonctionnel le formulaire de recherche de `resources/views/components/layouts/partials/mega_navbar.blade.php` lorsque Livewire sera installé. Aucun code Livewire n'est activé pour le moment.

## 1. Vérifier le projet avant de commencer

Livewire n'est pas présent dans les dépendances Composer du projet au moment de la rédaction (`composer show livewire/livewire` ne trouve pas le paquet). Quand vous serez prêt :

1. Choisir et installer la version de Livewire compatible avec Laravel et PHP du projet.
2. Relancer `composer show livewire/livewire` et consulter la documentation correspondant exactement à cette version.
3. Vérifier le modèle produit et ses colonnes (`Product`, nom, slug, statut de publication, etc.) avant d'écrire la requête.
4. Vérifier comment les pages produits et les routes sont organisées pour réutiliser les conventions du projet.

## 2. Choisir le comportement

Deux options courantes :

- **Recherche après validation** : l'utilisateur saisit son texte puis appuie sur Entrée ou sur « Rechercher ». C'est un bon point de départ et cela évite une requête à chaque frappe.
- **Suggestions instantanées** : les résultats apparaissent pendant la saisie. Avec Livewire, lier le champ avec `wire:model.live.debounce.300ms="search"` et limiter les suggestions à quelques résultats. Cela déclenche des requêtes réseau pendant la saisie.

On peut commencer par la recherche après validation, puis ajouter les suggestions si le besoin se confirme.

## 3. Créer un composant Livewire

Créer un composant, par exemple `ProductSearch`, avec une propriété `search` et une méthode `search()` (ou une méthode `submitSearch()` pour éviter d'avoir le même nom que la propriété). Le composant devra :

- initialiser la recherche à une chaîne vide ;
- valider la saisie (chaîne, longueur minimale/maximale raisonnable) ;
- normaliser les espaces et ignorer une recherche vide ;
- chercher uniquement parmi les produits visibles/publiés ;
- limiter et paginer les résultats, plutôt que charger tout le catalogue ;
- afficher un état « aucun résultat » et un état de chargement.

Exemple de structure à adapter aux colonnes réelles du projet :

```php
public string $search = '';

public function submitSearch(): void
{
    $this->validate([
        'search' => ['required', 'string', 'min:2', 'max:100'],
    ]);

    $search = trim($this->search);

    // Rediriger vers une page de résultats nommée avec la recherche en query string.
}
```

La page de résultats doit construire sa requête avec le modèle Eloquent du projet, par exemple filtrer le nom du produit et éventuellement sa référence ou sa marque. Utiliser des conditions liées par Eloquent (`where`), jamais concaténer la saisie dans du SQL brut. Ajouter le filtre de disponibilité/publication qui correspond aux règles métier.

## 4. Relier le formulaire de la navbar

Quand le composant Livewire sera créé, remplacer le formulaire HTML actuel par le composant Livewire à l'endroit approprié, ou ajouter ses directives au formulaire si le composant englobant permet de le faire. Le formulaire doit appeler la méthode à la soumission et l'input doit être lié à `search` :

```blade
<form wire:submit="submitSearch" role="search">
    <label for="mm-store-search" class="sr-only">Rechercher des produits</label>
    <input
        id="mm-store-search"
        type="search"
        wire:model="search"
        name="q"
        placeholder="Rechercher un produit, une marque…"
    >
    <button type="submit">Rechercher</button>
</form>
```

Garder les classes Tailwind et l'icône déjà présents dans le composant. Si vous choisissez les suggestions instantanées, utiliser plutôt `wire:model.live.debounce.300ms="search"`, afficher la liste sous le champ et rendre chaque suggestion accessible au clavier.

## 5. Afficher les résultats

Pour une recherche dédiée, créer une route et une page de résultats qui reçoivent `q` dans l'URL, par exemple `?q=chemise`. La soumission de la navbar redirige vers cette page. Cela permet de partager le lien et de revenir en arrière dans le navigateur. Prévoir :

- le terme recherché affiché de façon échappée dans Blade (`{{ }}`) ;
- un état vide si aucun produit ne correspond ;
- une pagination si le catalogue peut retourner de nombreux résultats ;
- un lien vers la fiche produit avec la route nommée existante.

Pour les suggestions dans la navbar, limiter le nombre affiché (par exemple 5), permettre de sélectionner une suggestion, et proposer un lien « Voir tous les résultats ».

## 6. Points à vérifier lors de l'implémentation

- La requête respecte les produits masqués, supprimés ou indisponibles.
- Les termes contenant des caractères spéciaux ne cassent pas la recherche.
- Le nombre de résultats est borné et la pagination est remise à la première page lors d'une nouvelle recherche.
- Les états vide, chargement et erreur restent utilisables sur mobile et au clavier.
- Les tests couvrent une correspondance, l'absence de correspondance, une saisie invalide et l'exclusion des produits non visibles.

## Documentation Livewire

- [Liaison des champs (`wire:model`)](https://livewire.laravel.com/docs/3.x/wire-model)
- [Formulaires](https://livewire.laravel.com/docs/3.x/forms)
- [Paramètres d'URL](https://livewire.laravel.com/docs/3.x/url)

Les liens ci-dessus illustrent Livewire 3. Comme Livewire n'est pas encore installé ici, confirmer la version retenue avant de reprendre les directives et exemples.
