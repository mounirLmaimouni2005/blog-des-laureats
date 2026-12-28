
# Diagramme de cas d'utilisation – Visiteur

## 1. Contexte

Le visiteur peut consulter les articles publiés
sur la plateforme Blog des Lauréats.

## 2. Acteur

- Visiteur : personne qui utilise la plateforme
  pour consulter et rechercher des articles.

## 3. Cas d'utilisation

- Consulter la liste des articles publiés.
- Lire un article publié complet.
- Rechercher un article par son titre.
- Ajouter un article aux favoris.

## 4. Diagramme par acteur

```mermaid
flowchart LR
    Visiteur["Visiteur"]

    subgraph Blog["Blog des Lauréats"]
        UC1(["Consulter la liste des articles publiés"])
        UC2(["Lire un article publié complet"])
        UC3(["Rechercher un article par son titre"])
        UC4(["Ajouter un article aux favoris"])
    end

    Visiteur --- UC1
    Visiteur --- UC2
    Visiteur --- UC3
    Visiteur --- UC4
```

## 5. Relation Extend

Aucune relation Extend n'est identifiée
dans les exigences fournies.

L'ajout aux favoris est considéré comme
un cas d'utilisation indépendant.
