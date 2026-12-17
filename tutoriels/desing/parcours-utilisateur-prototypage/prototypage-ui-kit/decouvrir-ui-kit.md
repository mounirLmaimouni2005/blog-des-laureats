# UI Kit – Blog des Lauréats

## 1. Présentation

Le UI Kit est un ensemble de règles et de composants visuels qui permettent de garantir une identité visuelle cohérente sur toutes les pages du site.

Pour le projet **Blog des Lauréats**, ce document définit les couleurs, la typographie, les espacements et les composants principaux avant de commencer le développement.

## 2. Palette de couleurs

La palette choisie utilise principalement le bleu pour représenter la confiance, le professionnalisme et la connaissance.

| Élément | Couleur | Code HEX | Utilisation |
|---|---|---|---|
| Primary | Bleu | `#2563EB` | Boutons et liens principaux |
| Primary Hover | Bleu foncé | `#1D4ED8` | État survolé des boutons |
| Secondary | Vert pétrole | `#0F766E` | Éléments secondaires |
| Background | Gris très clair | `#F8FAFC` | Fond général |
| Surface | Blanc | `#FFFFFF` | Cartes et sections |
| Text Primary | Bleu nuit | `#0F172A` | Titres et textes principaux |
| Text Secondary | Gris | `#64748B` | Descriptions et informations |
| Border | Gris clair | `#E2E8F0` | Bordures et séparateurs |
| Accent | Orange | `#F59E0B` | Éléments à mettre en évidence |

## 3. Typography

La typographie doit garantir une bonne lisibilité et une hiérarchie claire entre les titres et les textes.

**Police principale :** Inter, avec une police système de remplacement.

| Élément | Taille | Graisse |
|---|---|---|
| H1 | 36px | Bold (700) |
| H2 | 30px | Bold (700) |
| H3 | 24px | Semi-Bold (600) |
| Texte normal | 16px | Regular (400) |
| Petit texte | 14px | Regular (400) |
| Boutons | 14px | Medium (500) |

### Classes Tailwind CSS

- `text-4xl font-bold` : grand titre.
- `text-3xl font-bold` : titre de section.
- `text-xl font-semibold` : sous-titre.
- `text-base` : texte normal.
- `text-sm` : petit texte.
- `font-medium` : texte avec une graisse moyenne.

## 4. Règles de style

### Espacements (Spacing)

Les espacements permettent de garder une bonne organisation entre les éléments.

- `p-4` : padding de 16px.
- `p-6` : padding de 24px.
- `m-4` : margin de 16px.
- `gap-4` : espace de 16px entre les éléments.
- `gap-6` : espace de 24px entre les éléments.

### Bordures et ombres

- `rounded-lg` : coins arrondis.
- `rounded-xl` : coins plus arrondis.
- `shadow-sm` : ombre légère.
- `border border-gray-200` : bordure gris clair.

## 5. Composants UI

### 5.1 Header / Navbar

**Description :**

Le Header est la partie supérieure du site. Il permet à l'utilisateur d'accéder facilement aux différentes pages.

**Éléments :**
- Logo du Blog des Lauréats.
- Accueil.
- Articles.
- À propos.
- Contact.
- Bouton de connexion.

**Version Desktop :**
- Logo à gauche.
- Liens de navigation au centre.
- Bouton de connexion à droite.
- Navigation horizontale.

**Version Mobile :**
- Logo à gauche.
- Bouton menu hamburger à droite.
- Navigation accessible dans un menu déroulant.

**Classes Tailwind CSS :**

`flex items-center justify-between px-6 py-4 bg-white shadow-sm`

**Preline UI :** Navbar et Collapse pour le menu mobile.

### 5.2 Hero Section

**Description :**

La Hero Section est la première section visible sur la page d'accueil. Elle présente le site et encourage les visiteurs à découvrir les expériences des lauréats.

**Éléments :**
- Titre principal : « Découvrez les parcours de nos lauréats ».
- Texte descriptif.
- Bouton « Découvrir les articles ».
- Illustration ou image représentative.

**Version Desktop :**
- Titre et description à gauche.
- Illustration à droite.
- Bouton d'action bien visible.

**Version Mobile :**
- Contenu organisé verticalement.
- Titre et description en premier.
- Bouton adapté à la largeur de l'écran.
- Image affichée en dessous.

**Classes Tailwind CSS :**

`flex flex-col lg:flex-row items-center gap-8 px-6 py-16`

**Preline UI :** Buttons pour les boutons d'action.

### 5.3 Article Card

**Description :**

La Card présente un aperçu d'un article publié par un ancien lauréat.

**Éléments :**
- Image de couverture.
- Catégorie de l'article.
- Titre.
- Description courte.
- Nom de l'auteur.
- Date de publication.
- Bouton ou lien « Lire la suite ».

**Version Desktop :**
- Affichage sous forme de grille de trois cartes par ligne.
- Images de dimensions uniformes.
- Espacement régulier entre les cartes.

**Version Mobile :**
- Une seule carte par ligne.
- Image adaptée à la largeur de l'écran.
- Informations organisées verticalement.

**Classes Tailwind CSS :**

`grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6`

Pour chaque carte :

`bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden`

**Preline UI :** Cards pour présenter les articles.

### 5.4 Footer

**Description :**

Le Footer est la partie inférieure du site. Il contient les informations complémentaires et les liens utiles.

**Éléments :**
- Logo et description du projet.
- Liens de navigation.
- Informations de contact.
- Liens vers les réseaux sociaux.
- Copyright.

**Version Desktop :**
- Organisation en plusieurs colonnes.
- Liens regroupés par catégorie.
- Copyright affiché en bas.

**Version Mobile :**
- Colonnes organisées verticalement.
- Liens faciles à consulter.
- Copyright affiché à la fin.

**Classes Tailwind CSS :**

`bg-slate-900 text-white px-6 py-10`

## 6. Composant complémentaire : Sidebar

**Description :**

La Sidebar est une zone secondaire qui permet de faciliter la navigation et le filtrage des articles.

**Éléments possibles :**
- Liste des catégories.
- Articles récents.
- Filtres de recherche.

**Version Desktop :**
- Affichage vertical à côté de la liste des articles.
- Largeur fixe ou limitée.

**Version Mobile :**
- Sidebar masquée par défaut.
- Filtres accessibles à travers un bouton ou un panneau déroulant.

**Classes Tailwind CSS :**

`w-full lg:w-64 space-y-4`

**Preline UI :** Collapse ou composants de navigation adaptés.

## 7. Responsive Design

Le site doit s'adapter aux différentes tailles d'écran.

| Appareil | Organisation |
|---|---|
| Mobile | Une colonne, menu hamburger et composants empilés |
| Tablet | Deux colonnes pour les articles selon l'espace disponible |
| Desktop | Navigation horizontale et grille de trois colonnes |

### Classes Responsive Tailwind CSS

- `sm:` : petits écrans.
- `md:` : écrans moyens.
- `lg:` : grands écrans.
- `xl:` : très grands écrans.

Exemple :

`grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3`

## 8. Utilisation de Tailwind CSS et Preline UI

**Tailwind CSS :**

Il sera utilisé pour personnaliser les couleurs, les dimensions, les espacements, les bordures et la mise en page des composants.

**Preline UI :**

Il sera utilisé pour accélérer la création de certains composants prêts à l'emploi, comme :

- Navbar.
- Buttons.
- Cards.
- Forms.
- Menus déroulants et Collapse.

Les composants seront personnalisés pour respecter l'identité visuelle du Blog des Lauréats.

## 9. Conclusion

Ce UI Kit définit les principales règles visuelles du projet Blog des Lauréats.

Il permettra de maintenir une cohérence graphique entre les différentes pages, de faciliter le travail de développement et d'offrir une expérience utilisateur simple, moderne et responsive.