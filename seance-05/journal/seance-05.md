# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU002587 |
| **Nom et prénom** | RANDRIANJAFY Luc Andriamandimby |
| **Date** | 28/11/2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | [M1-Pret-de-materiel](https://github.com/LucRandrianjafy/M1-Pret-de-materiel) |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** | Windows / PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☒ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18h| 1 | Chargeur de Composer | | |
| 18h30 | 2 | Première route Flight  | | |
| 19h | 3 | Migrer les contrôleurs et les vues | Migrations des contrôleurs | |
| 19h45 | 4 | Tableau de comparaison | | |
| 20h | 5 | Lire le code d'une bibliothèque | | |
| 20h30 | 6 | Défi C : Page d'erreur générale
 | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

**Réponse :**  
- `composer.lock` contient les versions exactes de toutes les dépendances installées 
- on le versionne pour que tous les environnements installent les mêmes dépendances 
- `composer install` installe les versions exactes que `composer.lock` contient et `composer update` résout les dernières versions compatibles selon `composer.json`

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

**Réponse :**  
- C'est Flight
- Si une méthode de contrôleur déclare un paramètre `int $id` alors il y a un TypeError 
- `Fatal error: Uncaught TypeError: App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given` : la chaîne ne peut pas être convertie en entier

## Partie 4 · Tableau de comparaison 

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---:|
| Lecture de la méthode et du chemin | Le code lisait la méthode et l'adresse. | Flight lit la requête. |  5 |
| Correspondance des routes | Le routeur comparait les adresses avec des expressions régulières. | Les routes sont déclarées avec `Flight::route`. |  8 |
| Paramètres d'URL | Le routeur récupérait et convertissait les paramètres. | Flight récupère les paramètres de la route. |  4 |
| Lecture de GET et POST | La classe `Request` lisait les données. | Flight donne accès aux données GET et POST. |  8 |
| Rendu des vues | Le code appelait les vues et la mise en page. | Flight affiche les vues avec `Flight::render`. |  5 |
| Réponses 404 et 405 | Le routeur vérifiait l'adresse et la méthode. | Flight gère les erreurs 404 et 405. |  8 |
| Redirection | Une fonction envoyait l'en-tête puis arrêtait le code. | `Flight::redirect` fait la redirection. |  3 |
| Chargement des classes | Un autoloader maison cherchait les fichiers. | Composer charge les classes. |  5 |

**Conclusion :** Flight gère les routes, les requêtes, les erreurs, les vues et les redirections.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

**Réponse :**  Flight répond 405 quand l'adresse existe mais que la méthode ne convient pas. La lecture du code montre où cette réponse est décidée.

---

## 3. Vérifications des routes avec Flight

Résultats attendus d'après le code, à confirmer en lançant les tests.

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | La page d'accueil s'affiche. | Oui |
| `GET /equipements/2` | La fiche de l'équipement s'affiche. | Oui |
| `GET /equipements/abc` | La page 404 s'affiche, car l'identifiant doit être un nombre. | Oui |
| `GET /equipements/999` | La page 404 s'affiche, car l'équipement n'existe pas. | Oui |
| `POST /prets/nouveau` avec des données invalides | Le formulaire s'affiche avec un message d'erreur. | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | Redirection vers la fiche de l'équipement (code 303). | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | Réponse 405 : méthode non autorisée. | Oui |
| `php tests/modele.php` | Le script vérifie les modèles et les prêts. | À confirmer après exécution |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, ligne 151
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : `405 Method Not Allowed`. `Router.php` repère l'adresse avec une mauvaise méthode, puis `Engine.php` envoie la réponse 405
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : Flight utilise le code 303 par défaut (`Engine.php`). En séance 4, la redirection utilisait `header('Location: ...')`, donc le code par défaut de PHP est 302 (`app/helpers.php`).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 01 - Niveau 01
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : C'est quoi la particularité de Flight PHP
- **Réponse retenue (résumé)** : Flight est un micro-framework PHP léger et minimaliste permettant de développer rapidement des applications web et des API REST.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : Partie 01 - Niveau 01
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : A quoi sert composer ?
- **Réponse retenue (résumé)** : Il sert à installer des bibliothèques et frameworks PHP ainsi que de gérer les dépendances d'un projet et leurs versions.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : Composer est un gestionnaire de dépendances pour PHP.

### Échange n° 3

- **Partie / niveau** : Partie 01 - Niveau 01
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Corriger moi la structure de ce markdown
- **Réponse retenue (résumé)** : 
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : Ajout d'un gestionnaire d'erreur dans `index.php` **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Bibliothèque et Gestion des dépendances

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> Pour que ce soit les versions exactes qui sont installées

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight vérifie la méthode HTTP et l'adresse.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight transmet les paramètres d'URL comme des chaînes. Mon routeur les convertissait en nombres.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Accès base et validation des données

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Il est léger et simple à utiliser, mais il faut écrire soi-même plusieurs fonctions.

---

## 9. Bilan

- **Une notion maintenant claire** : composer
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
