# Journal de la séance 4 : MVC fait maison

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002587 |
| **Nom et prénom** | RANDRIANJAFY Luc Andriamandimby  |
| **Date** | 28/11/2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | [M1-Pret-de-materiel](https://github.com/LucRandrianjafy/M1-Pret-de-materiel) |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |  |
| **Système et version de PHP** |  Windows / PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☒ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 14h | 1 | Les modèles |  |  |
| 14h30 | 2 | Chargeur automatique et point d'entrée  |  |  |
| 15h | 3 | Controleur et routeur |  |  |
| 15h45 | 4 | Tester les modèles sans navigateur |  |  |
| 16h30 | 5 | Mesurer la séparation |  |  |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

**Réponse :** 
- `static` devant une méthode signifie que la méthode appartient à la classe elle même
- On fait la connexion en statique pour qu'il n'utilise qu'une seule connexion après sa création
- On utilise `self::` quand on parle de la classe elle-même, et `$this->` quand on parle de l'objet courant.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

**Réponse :**  
- La fonction du chargeur est appelé au moment où une classe est utilisée pour la première fois
- Si le nom du fichier ne correspond pas alors l'autoloader ne fait rien et il y a un fatal error

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

**Réponse :**  
On regroupe la validation dans le modèle pour centraliser les règles métiers

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

**Réponse :**  
- Les vues : Elles produisent du HTML en texte mais pas le rendu visuel
- Les controleurs : ils dependent du contexte HTTP 

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

**Réponse :**  
- Un seul fichier, `models/Pret.php`
- Comparé à la séance 2, c'est plus propre et plus facile à trouver : la règle est centralisée dans le modèle, alors qu'en séance 2 la validation était mélangée au HTML dans chaque page.

---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies | 22 vérifications, 22 réussies (toutes affichent OK) | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucun résultat | Oui |
| \`grep \-rnE "echo | Aucun résultat | \<div" app/Models\` |
| \`grep \-rnE "\$\_GET | \$\_POST" app/Models app/Views\` | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302\) | GET / → 200 · GET /equipements → 200 · GET /equipements/1 → 200 · GET /equipements/999 → 404 · GET /equipements/abc → 404 · POST /equipements → 405 · GET /prets/1/retour → 405 · POST /prets/1/retour → 302 · GET /index.php → 404 | Oui |

---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :  1 fichier — app/Model/Pret.php
- **Même modification dans la séance 2 : fichiers concernés** :  1 fichier — form.php
- **Conclusion sur la séparation des responsabilités** : règle centralisée dans le modèle 

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 1 - Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  difference entre this et self
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :  Partie 4 - Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : J'ai créé quelques fonctions de test pour vérifier les modèles
- **Prompt envoyé** : Donne-moi d'autres fonctions comme celles-ci pour mon test  
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** : 
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Améliorer le rendu de mon journal.md
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :


---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B. Prêts en retard
- **Démarche suivie** :  

. Modèle : ajout de enRetard() dans Pret.php (prêts non rendus dont la date prévue est dépassée).

. Contrôleur : ajout de l'action enRetard() dans PretController.php.

. Vue : création de retards.php listant les prêts en retard.

. Route : ajout de /prets/retards dans config/routes.php.

- **Résultat** (captures dans `journal/seance-04/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**
- Modèle : gère l'accès aux données et la logique métier 
- Vue : affiche les données à l'utilisateur
- Controleur : coordonne le modèle et la vue

**2\. Deux règles de dépendance entre modèle, vue et contrôleur**
- Controleur dépend du modèle et de la vue
- Modèle est indépendant

**3\. Rôle du chargeur automatique et association d'une classe à un fichier**

Le nom de la classe et son namespace déterminent le chemin du fichier

**4\. Pourquoi tester un modèle sans passer par le navigateur ?**

Pour pouvoir isoler la logique métier 

**5\. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**
- static : appartient à la classe elle-même
- methode d'instance : appartient à un objet créé à partir de la classe

**6\. Deux limites de ce MVC fait maison**

---

## 9\. Bilan

- **Une notion maintenant claire** :  Notion d'autoload
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  45%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-04/` du dépôt public  
- [ ] Captures dans `journal/seance-04/captures/`  
- [ ] Sources placées dans `seance-04/`, commits poussés  
- [ ] Tag `seance-04` créé et poussé