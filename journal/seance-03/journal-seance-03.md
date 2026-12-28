# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |ETU003659  |
| **Nom et prénom** | RANDRIAMANANTSOA Christian |
| **Date** | 28/12/26 |
| **Durée réelle** |2h30min |
| **Dépôt public** | https://github.com/RaChriss/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |fin seance-03 |
| **Système et version de PHP** |Windows , php 8.5.14  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | X | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | X | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | X | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | X | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | X | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
les redondance de code qui peuvent etre refactoriser en fonction.
pas de separation lisible entre logique metier , base de donnee et affichages
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:25 | 1 | `config.php` (3 constantes), connexion dans `src/db.php` ouverte une seule fois, `init.php` relance : 4 articles | `init.php` cherchait encore `inc/db.php` | `require` de `src/config.php` puis `src/db.php` ; `static $pdo` |
| 13:50 | 2 | Table de 6 routes, `repartir()` complete, actions provisoires ; 6 adresses testees : 200, 404 et 405 corrects | `erreur()` appelee par le routeur mais absente du projet | Fonction ajoutee dans `helpers.php`, avec `exit` |
| 14:30 | 3 | Socle : `vue()`, `url()`, `classe_etat()`, `rediriger()`, `layout.php` commun ; accueil et page d'erreur affiches | CSS et JS introuvables avec `public/` en racine | `css/` et `js/` places dans `public/` |
| 14:42 | 3 | Liste, recherche et fiche migrees : SQL dans `actions.php`, HTML seul dans les gabarits ; id 999 = 404 | Couleurs d'etat ecrites dans 2 pages | `classe_etat()` appelee par les 2 gabarits |
| 14:51 | 3 | Formulaire en GET, envoi en POST sur `/prets/nouveau`, validations conservees, redirection vers `/equipements/{id}` | GET et POST en erreur affichent le même formulaire | Fonction commune `afficher_formulaire()` |
| 15:03 | 3 | Retour en `POST /prets/{id}/retour` : date saisie, transaction, prêt inconnu = 404 ; `inc/`, ancien `index.php` et `retour.php` supprimes | L'id du prêt etait dans un champ `hidden` | Id pris dans l'adresse par le routeur |
| 15:15 | 4 | 9 requêtes testees : 200, 302, 404 et 405 conformes | La reponse 405 n'indiquait pas la methode acceptee | En-tête `Allow` ajoute dans `router.php` |
| 15:39 | 5 | Base placee dans `public/` sur une copie (test fait avec l'IA) : telechargee en entier ; remise dans `data/` : 404 | Le code 200 seul ne dit pas ce qui est envoye | Taille et debut du fichier regardes : `SQLite format 3` |
| 15:47 | 6 | Defi C, brouillon de l'IA : chaque requête notee dans `data/acces.log` (date, methode, chemin, code) | Une ligne en fin d'`index.php` est ignoree après `exit` ; heure decalee de 3 h | `register_shutdown_function()` ; `date_default_timezone_set()` |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant `rtrim`, `/equipements` et `/equipements/` sont deux chemins differents, donc une route `/equipements` ne reconnaît pas le second. Après `rtrim`, les deux donnent `/equipements`. La racine `/` est traitee à part, sinon elle deviendrait vide.
public/ est passe en racine du serveur car il contient le fichier index.php qui est le seul poind d'entree de l'application.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` deplie le tableau : chaque valeur devient un argument, `$action(...[3])` revient à `$action(3)`.
404 : l'adresse n'existe pas. 405 : l'adresse existe, mais pas avec cette methode. Le client sait ainsi s'il doit corriger l'adresse ou la methode.
Les valeurs capturees sont du texte. Les convertir dans le routeur le fait une seule fois pour toutes les actions, qui reçoivent toujours un entier.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul, `public/index.php`. Tous les autres sont hors de `public/`.
Chaque ancienne page contenait : le chargement de `db.php`, la connexion, l'appel de l'en-tête et du pied de page, le titre et le lien actif. Les couleurs d'etat etaient aussi ecrites deux fois. Maintenant `index.php` charge tout, `layout.php` contient la mise en page et `classe_etat()` les couleurs.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : `public/` contient seulement ce que le navigateur doit recevoir : `index.php`, CSS, JS, images. Configuration, mots de passe et bases de donnees restent en dehors, lus par PHP avec un chemin de fichier. Ils ne vont pas non plus dans git.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/` | 200, liste : `rtrim` enlève le `/` final | Oui |
| `GET /equipements/3?q=x` | 200, fiche RP-003 : `?q=x` ne fait pas partie du chemin | Oui |
| `GET /equipements/999` | 404 : la route existe, mais pas l'article (404 envoye par l'action) | Oui |
| `GET /equipements/abc` | 404 : `\d+` refuse les lettres, aucune route (404 envoye par le routeur) | Oui |
| `POST /equipements` | 405, `Allow: GET` | Oui |
| `GET /prets/3/retour` | 405, `Allow: POST` : un lien ne doit pas modifier la base | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 vers `/equipements/2` : la date dejà enregistree ne change pas | Oui |
| `GET /index.php` | 404 : aucune route, une seule adresse pour l'accueil | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite`, code 200, fichier complet (20 480 octets)
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois, envoye par le routeur
- **Explication du risque** : le serveur envoie tout fichier de `public/` sans passer par `index.php`. Le fichier obtenu s'ouvre et donne les noms et e-mails des emprunteurs.
- **Règle d'architecture retenue** : dans `public/`, seulement ce que tout le monde peut lire. Le reste en dehors.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, `chemin_courant()`
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « la difference entre trim et rtrim »
- **Réponse retenue (résumé)** : `trim()` supprime les caractères indiqués au début et à la fin d'une chaîne, tandis que `rtrim()` les supprime uniquement à la fin.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : test PHP fait par l'IA : `trim('/equipements/', '/')` donne `equipements`, `rtrim('/equipements/', '/')` donne `/equipements`
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 2

- **Partie / niveau** : partie 2, routeur
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « le role de preg_match »
- **Réponse retenue (résumé)** : `preg_match()` permet de rechercher une correspondance dans une chaîne de caractères à l'aide d'une expression régulière (regex).
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : test PHP fait par l'IA avec le motif `/equipements/(\d+)` : `/equipements/3` donne 1 et capture `3`, `/equipements/abc` donne 0
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 3

- **Partie / niveau** : partie 3, fonction `vue()`
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Quel est le rôle de `extract()` dans ma fonction `vue()`, et pourquoi lui ajouter `EXTR_SKIP` ? »
- **Réponse retenue (résumé)** : `extract()` transforme les cles du tableau en variables : `['q' => 'rasp']` donne `$q` dans le gabarit. `EXTR_SKIP` evite d'ecraser une variable qui existe, comme `$titre`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : test PHP fait par l'IA : `$q` vaut `rasp`, `$titre` garde sa valeur
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 4

- **Partie / niveau** : partie 3, fonction `vue()`
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Comment `ob_start()` et `ob_get_clean()` permettent-ils de placer le HTML d'un gabarit dans `layout.php` ? »
- **Réponse retenue (résumé)** : `ob_start()` retient l'affichage au lieu de l'envoyer. `ob_get_clean()` le renvoie en texte et vide le tampon. Le HTML arrive dans `$contenu`, que `layout.php` affiche.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : test PHP fait par l'IA : le texte est capture, rien ne s'affiche avant la fin
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 5

- **Partie / niveau** : partie 3, `templates/layout.php`
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Pourquoi afficher `$contenu` sans `e()` dans `layout.php`, alors que toutes les autres valeurs sont echappees ? Est-ce une faille XSS ? »
- **Réponse retenue (résumé)** : Non : `$contenu` est du HTML dont les valeurs saisies sont echappees dans le gabarit. Avec `e()`, les balises s'afficheraient en texte.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : test fait par l'IA : `e('<h1>')` donne `&lt;h1&gt;` ; un nom avec `<script>` reste du texte dans le formulaire
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 6

- **Partie / niveau** : partie 3, `rediriger()` et `erreur()`
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Quel est le rôle du type de retour `never`, et pourquoi l'utiliser ici au lieu de `void` ? »
- **Réponse retenue (résumé)** : `never` annonce que la fonction ne rend jamais la main, ici à cause de `exit`. `void` ne garantit rien : si `exit` est oublie, le code continue sans erreur. Avec `never`, PHP le signale.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : test PHP fait par l'IA : une fonction `never` qui se termine normalement provoque une `TypeError`
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 7

- **Partie / niveau** : partie 3, routes du formulaire
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Comment une seule adresse, `/prets/nouveau`, peut-elle afficher le formulaire et enregistrer le prêt sans `if` sur la methode ? »
- **Réponse retenue (résumé)** : Deux routes ont le même chemin mais une methode differente : GET appelle `action_formulaire()`, POST appelle `action_enregistrer()`. Les deux passent par `afficher_formulaire()`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : routes testees par l'IA sur une copie : GET = 200, POST valide = 302, POST en erreur = formulaire avec les messages
- **Apprentissage (une phrase, avec vos mots)** : 

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucun message : reponse 405 sans en-tête `Allow` (`src/router.php`) | Le routeur retenait seulement que le chemin existe, pas les methodes acceptees | Liste `$methodes`, puis `header('Allow: ...')` | Lire les en-têtes avec `curl.exe -i`, pas seulement la page |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, journal d'accès
- **Démarche suivie** : brouillon demande à l'IA, puis relu
  1. `register_shutdown_function()` dans `index.php` : la ligne s'ecrit même après le `exit` de `rediriger()` ou `erreur()`
  2. Date, methode, chemin et `http_response_code()` ajoutes à `data/acces.log` avec `FILE_APPEND | LOCK_EX`
  3. Fuseau `Indian/Antananarivo` dans `config.php`, `data/*.log` dans `.gitignore`
- **Résultat** (captures dans `journal/seance-03/captures/`) : une ligne par requête, codes 200, 302, 404, 405 et 422 notes. Fichier inaccessible depuis le navigateur (404)
- **Limites constatées** : CSS et JS non notes, car servis sans passer par `index.php` ; le fichier grossit sans fin ; une erreur PHP non geree est notee 200 avec le serveur de test

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Toutes les requêtes passent par `public/index.php`, qui charge les fichiers et lance le routeur. En seance 2, chaque page repetait la connexion, l'en-tête et le chargement de `db.php`.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Le serveur envoie tout fichier du dossier expose. Avec seulement `public/`, la base, la configuration et le code de `src/` restent inaccessibles.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Le chemin et les paramètres, par exemple `/equipements/3?q=x`. `parse_url(..., PHP_URL_PATH)` garde `/equipements/3`, puis `rtrim` enlève le `/` final.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : l'adresse ou l'article n'existe pas. 405 : l'adresse existe, mais pas avec cette methode. L'en-tête `Allow` donne la bonne.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` retient l'affichage du gabarit, `ob_get_clean()` le recupère en texte dans `$contenu`. `layout.php` l'affiche ensuite au milieu de la page.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 1. Le SQL est dans les actions : une même table est lue à plusieurs endroits, et l'action est difficile à tester sans base. 2. Toutes les fonctions sont globales : deux fonctions du même nom provoquent une erreur, et les dependances sont cachees.

---

## 9. Bilan

- **Une notion maintenant claire** : 
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : environ 50 % 
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. SQL ecrit dans `actions.php` et `prets.php` : les requêtes sur `equipements` et `prets` sont dispersee
  2. 21 fonctions globales, chargees à la main avec `require` dans `index.php`
  3. Aucune connexion  : n'importe qui peut enregistrer un prêt ou un retour
- **Question à poser en début de séance 4** : comment regrouper le SQL dans des classes et les charger sans `require` à la main ? 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | X |
| Écrire une expression régulière simple | ☐ | ☐ | X | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | X |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | X | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | X | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [X] Captures dans `journal/seance-03/captures/`
- [X] Sources placées dans `seance-03/`, commits poussés
- [X] Tag `seance-03` créé et poussé
