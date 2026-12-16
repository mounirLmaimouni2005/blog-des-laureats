# Product Backlog Initial – Blog des Lauréats

## 1. Présentation

Le Product Backlog est une liste organisée de toutes les fonctionnalités et besoins du projet Blog des Lauréats.

Il permet de définir les fonctionnalités à développer, leurs priorités et leur estimation en Story Points.

## 2. Règles de rédaction

### Format User Story

Chaque User Story respecte le format suivant :

**En tant que [utilisateur], je veux [fonctionnalité] afin de [objectif].**

### Critères INVEST

- **I – Independent :** indépendante des autres User Stories.
- **N – Negotiable :** négociable et modifiable.
- **V – Valuable :** apporte une valeur à l'utilisateur.
- **E – Estimable :** son effort peut être estimé.
- **S – Small :** suffisamment petite pour être réalisée.
- **T – Testable :** peut être testée et vérifiée.

### Méthode MoSCoW

- **Must Have :** fonctionnalité indispensable.
- **Should Have :** fonctionnalité importante.
- **Could Have :** fonctionnalité optionnelle.
- **Won't Have :** fonctionnalité non prévue dans cette version.

### Estimation en Story Points

Nous utilisons la suite de Fibonacci :

**1 – 2 – 3 – 5 – 8**

Plus le nombre de points est élevé, plus le travail est complexe ou important.

---

## 3. Les Epics du projet

### Epic 1 : Lecture & Recherche

Permettre aux visiteurs de consulter et rechercher facilement les articles.

### Epic 2 : Auteurs & Profils

Permettre aux lauréats de créer et gérer leurs profils.

### Epic 3 : Rédaction & Modération

Permettre aux auteurs de rédiger des articles et à l'équipe pédagogique de les contrôler.

### Epic 4 : Administration & API

Permettre aux administrateurs de gérer la plateforme et proposer une API pour accéder aux données.

---

## 4. User Stories – Must Have

### Epic 1 : Lecture & Recherche

**US-01 : Lire un article complet**

En tant que visiteur, je veux lire un article complet afin de découvrir son contenu.

- Story Points : 1
- Priorité : Must Have

**US-02 : Voir les derniers articles sur l'accueil**

En tant que visiteur, je veux voir les derniers articles sur la page d'accueil afin de découvrir les nouvelles publications.

- Story Points : 2
- Priorité : Must Have

**US-03 : Filtrer par catégorie et gérer les catégories**

En tant que visiteur, je veux filtrer les articles par catégorie afin de trouver facilement les sujets qui m'intéressent.

- Story Points : 3
- Priorité : Must Have

### Epic 2 : Auteurs & Profils

**US-04 : Se connecter et modifier son profil lauréat**

En tant que lauréat, je veux me connecter et modifier mon profil afin de gérer mes informations personnelles.

- Story Points : 3
- Priorité : Must Have

### Epic 3 : Rédaction & Modération

**US-05 : Rédiger et modifier un article avec des tags**

En tant que lauréat, je veux rédiger et modifier mes articles avec des tags afin de partager mes expériences et organiser mes publications.

- Story Points : 5
- Priorité : Must Have

**US-06 : Gérer le cycle de validation d'un article**

En tant qu'auteur, je veux suivre le statut de mon article (brouillon, en attente, publié, archivé) afin de connaître son état de publication.

- Story Points : 5
- Priorité : Must Have

### Epic 1 : Lecture & Recherche

**US-07 : Rechercher et filtrer sans recharger la page**

En tant que visiteur, je veux rechercher et filtrer les articles sans recharger la page afin d'obtenir les résultats rapidement.

- Story Points : 5
- Priorité : Must Have

### Epic 4 : Administration & API

**US-08 : Modérer les articles et gérer les rôles et permissions**

En tant qu'administrateur, je veux modérer les articles et gérer les rôles et permissions afin de garantir la qualité et la sécurité de la plateforme.

- Story Points : 8
- Priorité : Must Have

---

## 5. User Stories – Should Have / Could Have

### Epic 2 : Auteurs & Profils

**US-09 : Consulter l'annuaire des lauréats**

En tant que visiteur, je veux consulter l'annuaire des lauréats afin de découvrir leurs profils et leurs parcours.

- Story Points : 3
- Priorité : Should Have

### Epic 1 : Lecture & Recherche

**US-10 : Afficher le temps de lecture**

En tant que visiteur, je veux connaître le temps de lecture estimé d'un article afin de savoir combien de temps sa consultation nécessite.

- Story Points : 1
- Priorité : Could Have

### Epic 4 : Administration & API

**US-11 : Accéder aux données via une API JSON Sanctum**

En tant que développeur, je veux accéder aux données du blog via une API JSON sécurisée avec Laravel Sanctum afin de faciliter les échanges entre les applications.

- Story Points : 8
- Priorité : Should Have

### Epic 1 : Lecture & Recherche

**US-12 : Partager un article**

En tant que visiteur, je veux partager un article sur les réseaux sociaux afin de faire découvrir son contenu à d'autres personnes.

- Story Points : 2
- Priorité : Could Have

---

## 6. Tableau récapitulatif du Product Backlog

| ID | User Story | Story Points | Priorité |
|---|---|---:|---|
| US-01 | Lire un article complet | 1 | Must Have |
| US-02 | Voir les derniers articles | 2 | Must Have |
| US-03 | Filtrer par catégorie | 3 | Must Have |
| US-04 | Connexion et profil | 3 | Must Have |
| US-05 | Rédiger et modifier un article | 5 | Must Have |
| US-06 | Cycle de validation | 5 | Must Have |
| US-07 | Recherche sans rechargement | 5 | Must Have |
| US-08 | Modération et permissions | 8 | Must Have |
| US-09 | Annuaire des lauréats | 3 | Should Have |
| US-10 | Temps de lecture | 1 | Could Have |
| US-11 | API JSON Sanctum | 8 | Should Have |
| US-12 | Partage d'article | 2 | Could Have |

## 7. Conclusion

Ce Product Backlog initial regroupe les besoins principaux du projet Blog des Lauréats en quatre Epics.

Les User Stories sont organisées selon la méthode MoSCoW et estimées avec les Story Points de Fibonacci.

Le Product Backlog sera présenté au Product Owner (formateur) afin de valider les fonctionnalités, les estimations et les priorités avant la planification des prochains sprints.