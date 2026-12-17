# User Flow – Blog des Lauréats

## 1. Définition

Un User Flow est un diagramme qui représente les étapes suivies par un utilisateur pour atteindre un objectif dans une application ou un site web.

Il permet de comprendre le parcours de l'utilisateur et de faciliter la conception de l'interface.

## 2. Objectif du User Flow

L'objectif est de représenter le parcours d'un apprenant qui souhaite rechercher et consulter un article publié sur le Blog des Lauréats.

## 3. Persona choisi

- **Nom :** Youssef
- **Profil :** Apprenant
- **Besoin :** Découvrir les expériences des anciens lauréats.
- **Objectif :** Trouver un article intéressant et consulter son contenu.

## 4. Scénario d'utilisation

Youssef visite le site Blog des Lauréats. Il consulte les articles disponibles et effectue une recherche pour trouver un article qui l'intéresse.

- Si un article est trouvé, il consulte les résultats, sélectionne un article, découvre les informations de son auteur et lit les détails de l'article.
- Si aucun article n'est trouvé, il reçoit un message indiquant qu'aucun résultat n'est disponible. Il peut alors modifier sa recherche et recommencer.

## 5. Diagramme User Flow

```mermaid
flowchart TD
    A([Début]) --> B[Page d'accueil]
    B --> C[Consulter les articles]
    C --> D[Rechercher un article]
    D --> E{Article trouvé ?}

    E -->|Oui| F[Afficher les résultats]
    F --> G[Sélectionner un article]
    G --> H[Afficher les informations de l'auteur]
    H --> I[Lire les détails de l'article]
    I --> J([Fin])

    E -->|Non| K[Aucun résultat trouvé]
    K --> L[Modifier la recherche]
    L --> D
```

## 6. Les symboles utilisés

| Symbole | Signification |
|---|---|
| `[ ]` | Action ou étape |
| `{ }` | Décision ou condition |
| `-->` | Transition entre les étapes |
| `Oui / Non` | Résultat d'une décision |
| `([ ])` | Début ou fin du parcours |

## 7. Conclusion

Le User Flow permet de visualiser le parcours de l'utilisateur, de comprendre ses actions et d'identifier les différentes possibilités pendant sa navigation.

Dans le projet Blog des Lauréats, il aide à concevoir une navigation simple et intuitive pour permettre aux apprenants de découvrir facilement les articles des anciens lauréats.