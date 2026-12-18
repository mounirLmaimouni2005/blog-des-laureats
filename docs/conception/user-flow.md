# User Flow – Page d'accueil

## 1. Objectif

Représenter le parcours des utilisateurs sur la page d'accueil du Blog des Lauréats.

## 2. Diagramme User Flow

```mermaid
flowchart TD
    A([Début]) --> B[Accéder à la page d'accueil /]
    B --> C[Afficher la Navbar et la Hero Section]
    C --> D{Que souhaite faire l'utilisateur ?}

    D -->|Espace Lauréat - Sara| E[Redirection vers /login]
    E --> Z1([Fin])

    D -->|Découvrir les articles - Youssef / Visiteur| F[Afficher les filtres et la recherche]

    F --> G{Type de recherche ?}
    G -->|Par catégorie| H[Choisir une catégorie]
    G -->|Par mot-clé| I[Saisir un mot-clé]

    H --> J[Filtrer les articles]
    I --> K[Rechercher les articles]

    J --> L{Articles trouvés ?}
    K --> L

    L -->|Non| M[Afficher l'état vide]
    M --> N[Réinitialiser les filtres]
    N --> F

    L -->|Oui| O[Afficher les cartes d'articles]
    O --> P{Action de l'utilisateur ?}

    P -->|Lire un article| Q[Ouvrir la modale de lecture rapide]
    Q --> R[Consulter le contenu de l'article]
    R --> Z2([Fin])

    P -->|Voir l'auteur| S[Ouvrir la fiche du lauréat]
    S --> T[Consulter le profil et les réseaux sociaux]
    T --> Z3([Fin])

    P -->|Changer de page| U[Utiliser la pagination]
    U --> O
```