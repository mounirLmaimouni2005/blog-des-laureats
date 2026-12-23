# Responsabilités de l'architecture MVC

## 1. Model
- Gère les données.
- Communique avec la base de données.
- Exemple : Article.

## 2. View
- Affiche les données en HTML.
- Présente les informations à l'utilisateur.
- Exemple : articles/show.blade.php.

## 3. Controller
- Reçoit les requêtes HTTP.
- Coordonne le traitement.
- Appelle le Model et retourne la View.

## 4. Règles métier à isoler
- Afficher uniquement les articles publiés.
- Calculer le temps de lecture.
- Bloquer l'accès aux articles brouillons.

## Conclusion
L'architecture MVC permet de séparer les responsabilités et de rendre le code plus lisible, maintenable et testable.
