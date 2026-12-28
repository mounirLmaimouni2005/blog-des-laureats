
# Diagramme de cas d'utilisation – Sprint 1

## 1. Contexte

Durant le Sprint 1, l'équipe décide de développer
deux fonctionnalités pour le visiteur.

## 2. Acteur

- Visiteur

## 3. Cas d'utilisation du Sprint 1

- Consulter la liste des articles publiés.
- Lire un article publié complet.

## 4. Diagramme par Sprint

```mermaid

flowchart LR
    V["Visiteur"]

    subgraph Blog["Blog des Lauréats"]
        A(["Consulter un article"])
        B(["Ajouter aux favoris"])
        B -. "«extend»" .-> A
    end

    V --- A
    V --- B

```

## 5. Conclusion

Le Sprint 1 contient uniquement deux cas
d'utilisation sélectionnés depuis le diagramme
global du visiteur.
