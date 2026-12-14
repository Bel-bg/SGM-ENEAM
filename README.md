# SGM-ENEAM

**Système de Gestion des Mémoires de l'ENEAM**

Une bibliothèque numérique où les étudiants de l'ENEAM déposent leur mémoire, font valider le dossier par le département puis la bibliothèque, et le rendent consultable en ligne par les autres étudiants.

---

## 1. Ce que fait le système

- L'étudiant active son compte avec son **matricule** et un **code à 6 chiffres reçu par mail**.
- L'étudiant dépose son mémoire : titre, filière, année académique, encadreur, mots-clés, fichier PDF, certification d'originalité.
- Le **résumé est extrait automatiquement** du PDF par l'IA Gemini (10 premières pages), mot pour mot.
- Le **taux de similarité** est calculé automatiquement contre les mémoires déjà présents.
- Le **chef de département** examine le dossier et valide ou rejette avec un motif.
- Le **bibliothécaire** rend le mémoire public. Il apparaît alors dans le catalogue.
- Tout utilisateur connecté peut **chercher, filtrer et lire** les mémoires publiés dans le navigateur.
- Les étudiants peuvent enregistrer des **favoris**.
- Le bibliothécaire et l'administrateur peuvent **importer d'anciens mémoires** (version papier numérisée) directement dans le catalogue.
- L'administrateur **invite le personnel** par mail et gère les comptes.

---

## 2. Les acteurs et leurs droits

| Acteur | Rôle technique | Ce qu'il peut faire |
|---|---|---|
| Étudiant | `etudiant` | Déposer un mémoire, suivre son statut, consulter le catalogue, gérer ses favoris, lancer une analyse de plagiat |
| Chef de département | `chef_departement` | Voir les dépôts de sa filière, valider ou rejeter, lancer l'analyse de plagiat |
| Bibliothécaire | `bibliothecaire` | Publier ou masquer un mémoire validé, importer d'anciens mémoires, alimenter la base anti-plagiat |
| Administrateur | `admin` | Tout gérer : validation, publication, archives, invitations du personnel, base anti-plagiat |

Un même utilisateur peut cumuler plusieurs rôles.

L'accès est contrôlé par le middleware `role`, par des vérifications dans les contrôleurs et par les routes protégées `auth`.

---

## 3. Inscription et connexion

Deux chemins mènent à un compte, mais une seule connexion finale.

### Étudiant : activation par matricule (code OTP)

1. L'étudiant saisit son **matricule** sur `/etudiant/login`.
2. Le système retrouve son compte étudiant et lui envoie un **code à 6 chiffres** par mail (valable 10 minutes).
3. Il saisit le code sur `/etudiant/verify-otp`.
4. Il est connecté et arrive sur son tableau de bord.

Le personnel utilise la page de connexion classique `/login` (email + mot de passe).

### Personnel : invitation par l'administrateur

1. L'administrateur saisit l'email et le rôle sur `/administration/membres`.
2. Un lien d'invitation est envoyé par mail.
3. La personne ouvre le lien, choisit son prénom et son mot de passe, puis est connectée.
4. L'administrateur peut renvoyer ou annuler une invitation en attente.

---

## 4. Le parcours d'un mémoire

```
soumis  →  valide_chef_dep  →  archive
   ↓
rejete (avec motif obligatoire)
```

1. **Dépôt** — l'étudiant envoie son PDF (20 Mo max). Statut : `soumis`.
   Le résumé est extrait par Gemini et le taux de similarité est calculé pendant le dépôt.
2. **Validation département** — le chef de département de la filière valide ou rejette.
   - Validé → `valide_chef_dep`.
   - Rejeté → `rejete` + commentaire visible par l'étudiant, qui peut redéposer.
3. **Publication** — le bibliothécaire rend le mémoire public. Statut : `archive`.
   Le texte du PDF est alors indexé dans la base anti-plagiat.
4. **Retrait** — le bibliothécaire peut masquer un mémoire public. Il repasse en `valide_chef_dep`.

L'étudiant suit chaque étape sur `/espace-etudiant/suivi` : badge de statut, barre de progression à 3 étapes, motif de rejet, lien vers son PDF.

---

## 5. Le catalogue

Page `/catalogue`, ouverte à tous mais enrichie pour les étudiants connectés.

- Seuls les mémoires au statut `archive` sont visibles.
- Filtres : **filière**, **année**, **recherche texte** (titre, auteur, mots-clés, résumé, encadreur, filière, année, matricule, nom de l'étudiant).
- Tris : plus récent, plus ancien, titre, année décroissante.
- Fiche détaillée `/catalogue/details/{memoire}` : métadonnées, résumé, encadreur, PDF, suggestions.
- **Lecture en ligne** du PDF dans le navigateur (PDF.js).
- **Favoris** : ajout/retrait en un clic, liste sur `/espace-etudiant/favoris`.

Les PDF ne sont pas exposés par une URL directe. Ils sont servis par des routes qui vérifient les droits : le document public est lisible par tous, le document non publié seulement par son auteur et le personnel.

---

## 6. Détection de plagiat

Module maison, sans service externe.

**Extraction du texte** : `smalot/pdfparser`, avec repli sur `pdftotext` (paquet `poppler-utils`) si le PDF résiste.

**Comparaison** (`App\Services\Plagiarism`) :
1. Le document est découpé en phrases et normalisé.
2. Un préfiltre **TF-IDF + similarité cosinus** classe les mémoires du corpus et garde les 10 plus proches.
3. Une comparaison fine par **shingles** (Jaccard, Dice, containment) donne un score phrase par phrase.
4. Le score global est la moyenne pondérée par la longueur des phrases.

- **Seuil d'alerte : 20 %**.
- Le résultat affiche les sources, leurs scores respectifs et les passages similaires.
- Le taux est enregistré sur le mémoire et affiché au chef de département.

Le corpus est l'ensemble des mémoires dont le texte a été extrait (mémoires publiés et archives importées).

L'analyse peut être lancée :
- automatiquement au dépôt étudiant ;
- à la demande depuis la page plagiat (`/plagiat`) ;
- sur un mémoire précis depuis la liste de validation.

**Upload par morceaux** : les PDF volumineux sont envoyés en fragments puis assemblés côté serveur (`UploadAssembler`). Cela contourne les limites `upload_max_filesize` / `post_max_size` de PHP.

---

## 7. Extraction du résumé par Gemini

`App\Services\Memoire\GeminiResumeExtractor`

- Envoie le texte des **10 premières pages** à l'API Gemini.
- Demande un retour JSON strict : résumé trouvé ou non.
- **Recopie le résumé du document**, sans le réécrire ni l'inventer.
- Si la clé est absente, si l'API échoue ou si aucun résumé n'est trouvé, le dépôt est refusé avec un message clair.

Paramètres dans `config/services.php` :

| Variable | Rôle | Défaut |
|---|---|---|
| `GEMINI_API_KEY` | Clé API | obligatoire |
| `GEMINI_MODEL` | Modèle | `gemini-3.5-flash-lite` |
| `GEMINI_BASE_URL` | URL de base | `https://generativelanguage.googleapis.com/v1beta` |
| `GEMINI_TIMEOUT` | Délai max (s) | `30` |

---

## 8. Importation d'anciens mémoires

Pour les mémoires papier déjà soutenus, sans dépôt étudiant.

- Page `/administration/archives/importer` (bibliothécaire ou admin).
- L'utilisateur dépose le PDF et remplit : titre, auteur, filière, année, encadreur, mots-clés.
- Le résumé est détecté par Gemini ; l'utilisateur peut le corriger avant publication.
- Le mémoire est publié directement au statut `archive`.
- Il peut ensuite être **modifié** (métadonnées, remplacement du PDF) ou **supprimé**.
- Envoi par morceaux accepté, avec vérification de la signature `%PDF-`.

Une base anti-plagiat distincte peut aussi être alimentée depuis `/administration/archives-base` : import de PDF sans publication au catalogue, pour enrichir le corpus de comparaison.

---

## 9. Espace administration

| Page | Route | Accès |
|---|---|---|
| Tableau de bord | `/administration` | admin, chef de département, bibliothécaire |
| Mémoires à valider | `/administration/memoires` | admin, chef de département, bibliothécaire (vue filtrée) |
| Archives publiées | `/administration/memoires/archives` | personnel |
| Import d'anciens mémoires | `/administration/archives/importer` | admin, bibliothécaire |
| Base anti-plagiat | `/administration/archives-base` | admin, bibliothécaire |
| Membres et invitations | `/administration/membres` | admin |
| Analyse de plagiat | `/plagiat` | tout utilisateur connecté |

Chaque acteur ne voit que ce qui le concerne : le chef de département est limité à sa filière, le bibliothécaire ne voit que les mémoires validés et publiés, l'administrateur voit tout.

---

## 10. Stack technique

- **Laravel 13** / PHP 8.3+
- **MySQL** (base `sgm-eneam` en développement)
- **Blade** + **Tailwind CSS 4** + **Alpine.js**, bundle via **Vite**
- **PDF.js** pour la lecture en ligne
- **smalot/pdfparser** + `pdftotext` pour l'extraction de texte
- **Gemini API** pour la détection du résumé
- **Pest** pour les tests

---

## 11. Installation

```bash
# 1. Dépendances
composer install
npm install --ignore-scripts

# 2. Environnement
cp .env.example .env
php artisan key:generate

# 3. Base de données (renseigner DB_* dans .env avant)
php artisan migrate --seed

# 4. Frontend
npm run build      # ou npm run dev
```

Le lien `public/storage` n'est pas nécessaire : les PDF sont servis par des routes Laravel protégées. Ne le créez pas, sinon les PDF deviendraient téléchargeables par URL directe, y compris ceux qui ne sont pas publiés.

Raccourci : `composer run setup` fait les étapes 1 à 4, puis `composer run dev` lance le serveur.

### Variables d'environnement importantes

```env
DB_CONNECTION=mysql
DB_DATABASE=sgm-eneam

MAIL_MAILER=smtp        # requis : codes OTP et invitations
MAIL_HOST=...
MAIL_PORT=...
MAIL_USERNAME=...
MAIL_PASSWORD=...

GEMINI_API_KEY=...      # requis pour l'extraction du résumé
```

Les envois de mail (OTP étudiant, invitation du personnel) sont bloquants : sans SMTP valide, la connexion étudiant et l'invitation échouent avec un message d'erreur explicite.

### Comptes de démonstration

Créés par les seeders, **en local uniquement** :

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@eneam.bj` | `password` |
| Chef de département | `chef_dep@eneam.bj` | `password` |
| Bibliothécaire | `biblio@eneam.bj` | `password` |
| Étudiant | `etudiant@eneam.bj` | `password` |

Le seeder crée aussi un compte administrateur principal (`sgm@eneam.uac.bj`).

---

## 12. Structure du code

```
app/
├── Http/Controllers/
│   ├── Auth/            → connexion, OTP étudiant, invitations
│   ├── Etudiant/        → dépôt de mémoire, favoris
│   ├── Admin/           → validation, archives, membres
│   ├── Bibliothecaire/  → module de numérisation (non actif, voir §13)
│   └── PlagiarismController.php
├── Models/              → Memoire, User, Etudiant, Filiere, Role, Favori...
├── Services/
│   ├── Plagiarism/      → extraction, découpage, analyse, upload par morceaux
│   └── Memoire/         → extraction du résumé par Gemini
├── Mail/                → code de vérification, invitation
└── Http/Middleware/     → contrôle des rôles

routes/
├── web.php              → routes publiques, étudiant, administration
├── auth.php             → connexion, réinitialisation du mot de passe
└── bibliothecaire.php   → module bibliothécaire (non branché)

resources/views/         → landing, accueil, catalogue, étudiant, admin, auth, emails
```

---

## 13. État actuel et limites connues

**Livré et fonctionnel** : activation étudiant par OTP, invitation du personnel, dépôt avec extraction de résumé et analyse de plagiat, validation à deux niveaux, catalogue avec recherche et lecteur PDF, favoris, import d'anciens mémoires, base anti-plagiat, gestion des invitations.

**Pas encore livré** :
- Circuit **encadreur** : assignation, commentaires par version, validation de l'encadreur.
- **Soutenance** et rôle **service examen** : les tables `soutenances` et `historique_statuts` existent mais ne sont pas exploitées.
- **Notifications** à l'étudiant lors d'un changement de statut (l'étudiant voit le statut à sa prochaine visite).
- **Statistiques de consultation** : la table `consultations` n'est pas alimentée.
- **Embargo** et restriction d'accès par mémoire.

**Points d'attention** :
- Le module `/bibliothecaire` est une ancienne implémentation parallèle : middleware et service manquants, colonnes absentes de la base. Il n'est pas branché sur le circuit actuel et ne doit pas être utilisé.
- L'analyse de plagiat s'exécute pendant la requête HTTP, sans file d'attente. Sur un gros corpus et un dépôt simultané, elle peut être lente.
- Les PDF déposés sont stockés sur le disque `public` et servis par une route protégée. Ne créez pas `public/storage` : cela exposerait tous les PDF, publiés ou non.
- L'OTP est stocké en clair en base, sans limitation du nombre d'essais.
- Sans clé Gemini valide, le dépôt étudiant et l'import d'anciens mémoires sont bloqués.

---

## 14. Équipe

- [FIODEKANHOUN Belmonde](https://github.com/Bel-bg)
- [AKONDE Daniel](https://github.com/Danielak-gif)
- [DJIVOH Onacisse](https://github.com/Onacisse)
- EGBO Bienderan
