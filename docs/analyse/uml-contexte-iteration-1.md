# Diagramme de contexte - Blog des Lauréats

## 1. Objectif
Ce diagramme permet de délimiter le système Blog des Lauréats et d'identifier les acteurs externes ainsi que leurs interactions avec le système.

## 2. Acteurs et échanges

### 2.1 Visiteur / Apprenant
Le visiteur consulte les articles publiés sur le blog afin de découvrir les expériences et les parcours des lauréats.

### 2.2 Lauréat Auteur
Le lauréat auteur rédige et soumet des articles pour partager son expérience professionnelle et son parcours avec les visiteurs.

### 2.3 Modérateur / Administrateur
Le modérateur supervise les articles soumis, contrôle leur contenu et gère les catégories afin de maintenir la qualité et l'organisation du blog.

## 3. Diagramme de contexte

```mermaid
---
title: Diagramme de contexte - Blog des Lauréats
---
usecase-beta

actor Visiteur("Visiteur / Apprenant")
actor Laureat("Lauréat Auteur")
actor Moderateur("Modérateur / Administrateur")

Blog[Blog des Lauréats]

Visiteur -- Consulte les articles -- Blog
Laureat -- Rédige et soumet des articles -- Blog
Moderateur -- Modère les articles et gère les catégories -- Blog
```

## 4. Conclusion
Le diagramme de contexte présente les interactions entre les acteurs externes et le système Blog des Lauréats. Il permet de définir clairement les limites du système sans détailler son fonctionnement interne.