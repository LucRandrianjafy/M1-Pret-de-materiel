# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002587 |
| **Nom et prénom** | RANDRIANJAFY Luc Andriamandimby |
| **Date** | 28/12/2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | [M1-Pret-de-materiel](https://github.com/LucRandrianjafy/M1-Pret-de-materiel) |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Windows / PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 9h | 1 | Un seul point d'entrée |  |  |
| 9h30 | 2 | Le routeur |  |  |
| 10h | 3 | Migrer l'application |  |  |
| 10h30 | 4 | test routeur |  |  |
| 11h | 5 | Dossier public |  |  |
| 13h | 6 | Message de confirmation |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

**Réponse :**

- Avant :
  /equipements   ──►  /equipements
  /equipements/  ──►  /equipements/
- Après :
  /equipements   ──►  /equipements
  /equipements/  ──►  /equipements

C'est `public/` au lieu de `seance-03` pour que le code source ne soit pas exposé

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

**Réponse :** 

- L'opérateur `...` dans `$action(...)` sépare les éléments d'un tableau pour les passer un par un à la fonction
- On distingue 404 et 405 parce que : 404 veut dire que la route n'existe pas et 405 veut dire que la route existe bien mais tu n'as pas l'autorisation pour de l'appeler
- On convertit en entier parce que la valeur capturée peut-être en texte 

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

**Réponse :**

- Seulement `public/index.php`
- Les anciennes pages contennaient à la fois logique métier, connexion base et affichage

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

**Réponse :**  

Tout se qui est sensible doit être placé hors de `public/`

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200 — page d'accueil | Oui |
| `GET /equipements/` | 200 — liste des équipements | Oui |
| `GET /equipements/3?q=x` | 200 — fiche de l'équipement 3 | Oui |
| `GET /equipements/999` | 404 — Équipement introuvable | Oui |
| `GET /equipements/abc` | 	404 — Page introuvable | Oui |
| `POST /equipements` | 405 — Méthode non autorisée | Oui |
| `GET /prets/3/retour` | 405 — Méthode non autorisée | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 — redirection vers /equipements | Oui |
| `GET /index.php` | 404 — Page introuvable | Oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  
- **Explication du risque** :  On pourra télécharger la base si on le met dans `public/`
- **Règle d'architecture retenue** : Ne pas mettre des fichiers sensibles dans `public/`

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 1 - Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** : Donner moi la différence entre ltrim et rtrim
- **Réponse retenue (résumé)** : rtrim supprime les caractères de droite, ltrim fait l'inverse  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :  Partie 2 - Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Essaie d'enlever `...` dans le code pour voir le comportement
- **Prompt envoyé** : Quel est l'intérêt de `...` dans `$action(...` ?
- **Réponse retenue (résumé)** : cela aide à séparer les éléments d'un tableau pour les passer un par un à la fonction
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B
- **Démarche suivie** : Création de session dans l'index
- **Résultat** (captures dans `journal/seance-03/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

Le point d'entrée unique est `public/index.php`, maintenant on centralise le routage dans ce seul fichier et plus dans chaque fichier php 

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

Pour que le code source ne soit jamais exposé

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

Elle contient l'url après le nom de domaine

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
- 404 - L'adresse n'existe pas
- 405 - L'adresse existe mais pas pour cette méthode

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
- `ob_start()` Ouvre une boite pour y afficher des contenus
- `ob_get_clean()` Ferme la boîte et donne son contenu sous forme de texte

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**
- Le risque que 2 methodes ou variables ont le meme nom
- Duplication des requetes acces base 

---

## 9\. Bilan

- **Une notion maintenant claire** : Notion de routage
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 40%  
- **Trois limites de mon code actuel (pour la séance 4\)** : 
1\.  Le risque que 2 methodes ou variables ont le meme nom
2\.
3\.  
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-03/` du dépôt public  
- [ ] Captures dans `journal/seance-03/captures/`  
- [ ] Sources placées dans `seance-03/`, commits poussés  
- [ ] Tag `seance-03` créé et poussé