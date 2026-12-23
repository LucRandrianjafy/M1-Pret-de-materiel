# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002587 |
| **Nom et prénom** | RANDRIANJAFY Luc Andriamandimby |
| **Date** | 23/12/26 |
| **Durée réelle** | 3h |
| **Dépôt public** | [M1-Pret-de-materiel](https://github.com/LucRandrianjafy/M1-Pret-de-materiel) |
| **Chemin de ce journal** | `seance-01\journal\seance-01.md` |
| **Dernier commit** | 20h |
| **Système et version de PHP** | Windows / PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 15h | 1 | Création de la base |  |  |
| 15h30 | 2 | Page liste |  |  |
| 16h15 | 3 | Formulaire de prêt | Dans le cas où on fait un prêt et que l'URL reste `http://localhost:8000/form.php?equipement=1`, il affiche l'équipement alors qu'il n'est plus disponible | Ne prendre l'équipement que si la requête est `GET` |
| 17h | 4 | Page détail |  |  |
| 17h30 | 5 | Factoriser avec include |  |  |
| 18h | 6 | Test des failles |  |  |
| 19h | 7 | Recherche dans la liste |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

**Réponse :**
- Lors de la première exécution, il vérifie s'il y a déjà les tables ; si non, il crée les tables normalement / Dans le cas où on le fait une seconde fois, il vérifie si les tables existent déjà ; si oui, alors il les efface et les recrée
- `PDO::ERRMODE_EXCEPTION` sert à afficher toutes les erreurs qui se passent lors de l'exécution du SQL
- Le fichier `.sqlite` n'est pas versionné parce que ce n'est pas un code source

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

**Réponse :**
- La différence entre `<?= ... ?>` et `<?php echo ... ?>` est juste la syntaxe ; avec `<?= ... ?>` on n'a plus besoin de `;`
- `(int)` devant `$eq['id']` sert à caster la valeur, pour garantir que la valeur utilisée est bien un nombre entier

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

**Réponse :**
- Le navigateur demande si je veux renvoyer le formulaire
- Avec la redirection, le navigateur recharge `list.php` en `GET`

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

**Réponse :**
- À peu près 60 lignes
- La différence entre `include` et `require`, c'est que `include` n'affiche qu'une alerte en cas d'échec et le script continue, tandis qu'avec `require` il déclenche une *fatal error* et le script s'arrête
- Le risque d'un partage de variables, c'est qu'il y a des noms de variables utilisés dans les 2 fichiers

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

**Réponse :**
- Non, une requête préparée ne suffit pas à elle seule : elle protège contre l'injection SQL, mais pas contre les failles XSS à l'affichage
- Non, l'échappement HTML et la requête préparée ne sont pas interchangeables : la requête préparée protège la base de données, l'échappement HTML protège l'affichage dans le navigateur, il faut les deux

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Trois messages d'erreur s'affichent : nom obligatoire, e-mail obligatoire, dates obligatoires. Aucun prêt enregistré. | Oui |
| E-mail invalide | Message « L'adresse e-mail est invalide. » Les valeurs saisies sont conservées. | Oui |
| Retour antérieur à la sortie | Message « La date de retour doit être postérieure ou égale à la date de sortie. » Aucun prêt enregistré. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers `detail.php?id=<id>`. Le prêt apparaît dans l'historique et l'équipement passe à l'état Prêté. | Oui |
| Actualisation (F5) après enregistrement | Le navigateur recharge `detail.php?id=<id>` en GET, sans avertissement et sans créer de doublon. | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message « Cet équipement n'est pas disponible. » Aucun prêt enregistré (vérification côté serveur avant l'INSERT). | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

**Réponse :**
- **Requête avec concaténation (ligne de code) :** `WHERE designation LIKE '%$q%'`
- **Recherche normale (valeur saisie et résultat) :** valeur saisie `c` → affiche Caméra et Vidéoprojecteur
- **Recherche `' OR '1'='1` :** requête obtenue : `WHERE designation LIKE '%' OR '1'='1%'` ; tous les équipements sont affichés, car la condition `OR '1'='1'` est toujours vraie
- **Correction appliquée** (copiez la ligne de code) :
  ```php
  $stmt = $pdo->prepare(
      "SELECT * FROM equipements
       WHERE designation LIKE :q
       ORDER BY reference"
  );
  $stmt->execute([':q' => '%' . $q . '%']);
- **Résultat après correction :** l'injection `' OR '1'='1` ne fonctionne plus (la requête préparée traite la saisie comme une valeur, pas comme du SQL)

### Expérience B : faille XSS

- **Ligne de code sans échappement :** `<span><?= $pret['emprunteur'] ?></span>`
- **Valeur enregistrée :** `<script>alert('XSS')</script>`
- **Comportement observé dans la page :** une alerte XSS s'affiche à l'ouverture de `detail.php`
- **Explication :** la valeur est insérée brute dans le HTML, donc le navigateur exécute le script. C'est une faille XSS stockée
- **Correction appliquée et résultat :** remise de `e()` → `<span><?= e($pret['emprunteur']) ?></span>`. Le script s'affiche comme du texte, plus d'alerte

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 6 · Niveau 2
- **Essai seul avant le prompt** : 10 min — essayer de résoudre l'injection SQL par moi-même
- **Prompt envoyé** : Corriger cette fonction pour éviter une injection SQL
- **Réponse retenue** : ne pas mettre directement les recherches effectuées dans la requête SQL
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : réessayer l'injection SQL après correction
- **Apprentissage** : ne pas mettre directement les recherches effectuées dans la requête SQL

### Échange n° 2
- **Partie / niveau** : Partie 5 · Niveau 2
- **Essai seul avant le prompt** : j'ai refactorisé dans une page
- **Prompt envoyé** : Refactoriser ces quatre pages en vous basant sur ce code (« mon code refactorisé »)
- **Réponse retenue** :  
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : j'ai vérifié qu'il a bien fait les `require` de mes fichiers dans `inc/`
- **Apprentissage** : au lieu d'écrire du code redondant, on peut le généraliser et faire un `require`

### Échange n° 3
- **Partie / niveau** : Partie 1 · Niveau 1
- **Essai seul avant le prompt** : 
- **Prompt envoyé** : Donner moi un exemple de script sql avec SQLite
- **Réponse retenue** : 
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : 
- **Apprentissage** : Syntaxe SQLite

### Échange n° 4

- **Partie / niveau** : Rédaction du journal.md
- **Essai seul avant le prompt** :  
- **Prompt envoyé** : Améliorer la structure de mon fichier Markdown
- **Réponse retenue** :  
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** :

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : modification de la requête de `list.php` pour ajouter les filtres `q` et `etat` de façon conditionnelle, avec `prepare()` et `execute($params)`, puis ajout d'un `<select name="etat">` dans le formulaire `GET`
- **Résultat** (captures dans `journal/seance-02/captures/`) : à compléter avec les captures
- **Limites constatées** : la recherche sur l'état est exacte, pas partielle ; les filtres restent limités à désignation et état

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
- `GET` permet de lire et rechercher : prendre la liste des équipements
- `POST` permet de créer, modifier ou supprimer : faire un emprunt avec le formulaire

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
- Pour éviter les injections SQL

**3\. Rôle de `htmlspecialchars`, et faille évitée**
- `htmlspecialchars` convertit les caractères spéciaux HTML (comme `<`, `>`, `&`, `"`) en entités, ce qui évite l'exécution de code dans le navigateur
- La faille évitée est la **XSS** 

**4\. Pourquoi rediriger après un POST réussi ?**
- Pour éviter qu'un rafraîchissement (F5) ne renvoie le formulaire et crée un doublon

**5\. Différence entre `include` et `require`**
- `include` n'est pas bloquant : il affiche seulement un avertissement (*warning*) si le fichier est introuvable, et le script continue
- `require` est bloquant : il déclenche une *fatal error* et le script s'arrête

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
- La redondance de code
- L'affichage et la logique sont mélangés dans un seul fichier

---

## 9\. Bilan

- **Une notion maintenant claire** : la notion d'injection SQL
- **Une notion encore floue** : comment vraiment sécuriser un site web
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 50 % — les codes à modifier dans tous les fichiers comme `footer` et `header`
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) : 1. 2. 3.  
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-02/` du dépôt public  
- [ ] Captures dans `journal/seance-02/captures/`  
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ] Tag `seance-02` créé et poussé