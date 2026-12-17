# UI Kit & Design System – Blog des Lauréats

## 1. Présentation

Ce document définit l'identité visuelle et les composants réutilisables du projet Blog des Lauréats.

Le design choisi est **Dark Professional & Minimalist**, inspiré de l'identité visuelle de Solicode.

L'objectif est de créer une interface moderne, élégante, lisible et cohérente sur toutes les pages du site.

**Technologies utilisées :**
- Tailwind CSS : mise en forme et personnalisation des composants.
- Alpine.js : gestion des interactions de l'interface.
- Inter : police principale.

---

## 2. Palette de couleurs (Color Tokens)

La palette utilise principalement des tons sombres, avec le bleu Solicode comme couleur principale et le jaune comme couleur d'accentuation.

### A. Couleurs principales

| Nom | Code HEX | Utilisation |
|---|---|---|
| Background | `#0D1020` | Arrière-plan principal |
| Background Secondary | `#151A2E` | Sections secondaires |
| Surface | `#1D2440` | Cartes et conteneurs |
| Primary | `#3A47BB` | Boutons et liens principaux |
| Primary Hover | `#4B5BD6` | Survol des boutons |
| Primary Light | `#8792FF` | Liens et accents bleus |
| Accent | `#FBD412` | Éléments importants et détails |
| Text Primary | `#FFFFFF` | Titres et textes principaux |
| Text Secondary | `#A6AEC5` | Descriptions et paragraphes |
| Text Muted | `#7D89A8` | Métadonnées |
| Border | `#2B3452` | Bordures et séparateurs |

### B. Couleurs des catégories

Les couleurs des catégories restent discrètes afin de conserver une interface harmonieuse.

| Catégorie | Background | Texte |
|---|---|---|
| Développement Web | `#202B52` | `#AAB7FF` |
| Conseils Carrière | `#24334A` | `#B7D7F7` |
| Tutoriels Laravel | `#39321C` | `#FDE68A` |
| Insertion Professionnelle | `#20352F` | `#A7DCC5` |
| Architecture & Bonnes Pratiques | `#302A49` | `#C9BDF0` |

### C. Règles d'utilisation

- Le fond principal reste sombre sur l'ensemble du site.
- Le bleu Solicode est réservé aux actions principales et aux éléments interactifs.
- Le jaune est utilisé avec modération pour attirer l'attention.
- Le blanc est utilisé pour les titres et les contenus importants.
- Les couleurs des catégories restent douces et peu saturées.

---

## 3. Typographie (Typography)

**Police principale : Inter**

La typographie doit garantir une lecture confortable et une hiérarchie visuelle claire.

| Élément | Taille | Graisse | Classe Tailwind |
|---|---|---|---|
| H1 | 48px | Extra Bold (800) | `text-5xl font-extrabold` |
| H2 | 30px | Bold (700) | `text-3xl font-bold` |
| H3 | 20px | Semi Bold (600) | `text-xl font-semibold` |
| Body | 16px | Regular (400) | `text-base font-normal` |
| Small | 14px | Regular (400) | `text-sm` |
| Badge | 12px | Semi Bold (600) | `text-xs font-semibold` |

### Responsive Typography

- Mobile : `text-3xl` pour le titre principal.
- Desktop : `lg:text-5xl` pour le titre principal.
- Les paragraphes utilisent `leading-relaxed` pour améliorer la lisibilité.

---

## 4. Espacements, Bordures et Ombres

### A. Spacing

Les espacements utilisent l'échelle standard de Tailwind CSS.

| Classe | Valeur | Utilisation |
|---|---|---|
| `p-2` | 8px | Petit espacement |
| `p-4` | 16px | Padding standard |
| `p-6` | 24px | Padding des cartes |
| `p-8` | 32px | Sections |
| `gap-4` | 16px | Espacement entre éléments |
| `gap-6` | 24px | Espacement entre composants |

### B. Border Radius

- `rounded-lg` : 8px pour les boutons et champs.
- `rounded-xl` : 12px pour les cartes.
- `rounded-2xl` : 16px pour les grandes sections.
- `rounded-full` : filtres et badges.

### C. Shadows

- `shadow-sm` : ombre discrète.
- `shadow-lg shadow-black/20` : élévation des cartes.
- `hover:shadow-xl` : effet de survol.

Les ombres doivent rester discrètes pour préserver le style minimaliste.

---

## 5. Composants réutilisables (UI Components)

### A. Buttons

#### Bouton primaire

**Utilisation :** actions principales, comme « Explorer les articles ».

Classes Tailwind :

`inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#3A47BB] text-white text-sm font-semibold rounded-lg hover:bg-[#4B5BD6] transition duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#8792FF]`

#### Bouton secondaire

**Utilisation :** actions complémentaires, comme « En savoir plus ».

Classes Tailwind :

`inline-flex items-center justify-center px-5 py-3 border border-slate-600 text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition`

#### Bouton accent

**Utilisation :** action spéciale nécessitant une mise en évidence.

Classes Tailwind :

`inline-flex items-center justify-center px-5 py-3 bg-[#FBD412] text-slate-950 text-sm font-bold rounded-lg hover:bg-[#EAC400] transition`

---

### B. Badges (Pills)

Les badges permettent d'identifier les catégories et les filtres.

#### Badge actif

`inline-flex items-center px-4 py-2 rounded-full bg-[#3A47BB] text-white text-xs font-semibold`

#### Badge inactif

`inline-flex items-center px-4 py-2 rounded-full bg-slate-800 text-slate-300 border border-slate-700 text-xs font-medium hover:bg-slate-700 transition`

#### Badge de catégorie

`inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold`

Chaque catégorie utilise les couleurs définies dans la palette.

---

### C. Champ de recherche (Search Input)

**Utilisation :** permettre aux visiteurs de rechercher un article par mot-clé.

Classes Tailwind :

`w-full pl-11 pr-4 py-3 bg-[#151A2E] border border-[#2B3452] rounded-full text-white placeholder-[#7D89A8] focus:outline-none focus:ring-2 focus:ring-[#8792FF] transition`

**Éléments :**
- Icône de recherche.
- Placeholder : « Rechercher un article... ».
- Fond sombre.
- Bordure discrète.
- Focus bleu.

---

### D. Article Card

**Utilisation :** présenter un aperçu des articles publiés sur le Blog des Lauréats.

#### Structure

1. Image de couverture.
2. Badge de catégorie.
3. Temps de lecture.
4. Date de publication.
5. Titre de l'article.
6. Description courte.
7. Lien « Lire l'article ».

#### Classes Tailwind du conteneur

`flex flex-col bg-[#151A2E] border border-[#2B3452] rounded-xl overflow-hidden hover:border-[#3A47BB] hover:-translate-y-1 transition duration-300`

#### Image

`w-full h-48 object-cover`

#### Contenu

`p-5 flex flex-col gap-3`

#### Titre

`text-xl font-bold text-white hover:text-[#8792FF] transition`

#### Description

`text-sm text-slate-300 leading-relaxed`

#### Lien

`text-sm font-semibold text-[#8792FF] hover:text-white transition`

---

## 6. Navigation (Navbar)

La Navbar est la partie supérieure du site.

### Éléments

- Logo Solicode.
- Accueil.
- Articles.
- À propos.
- Contact.
- Champ de recherche.
- Bouton Espace Lauréat.

### Desktop

- Navigation horizontale.
- Logo à gauche.
- Liens au centre.
- Recherche et bouton utilisateur à droite.

Classes Tailwind :

`sticky top-0 z-50 w-full bg-[#0D1020]/95 backdrop-blur-md border-b border-[#2B3452]`

Conteneur :

`max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between`

### Mobile

- Logo visible.
- Bouton hamburger.
- Menu latéral ou déroulant.
- Recherche accessible dans le menu.

Le menu doit pouvoir s'ouvrir et se fermer.

---

## 7. Hero Section

La Hero Section est la première section visible sur la page d'accueil.

### Éléments

- Petit texte d'introduction en jaune.
- Titre principal : « Des parcours inspirants. Des expériences réelles. »
- Description du Blog des Lauréats.
- Bouton « Explorer les articles ».
- Bouton secondaire « En savoir plus ».
- Chiffres clés : nombre de lauréats, articles et satisfaction.
- Illustration ou photographie liée à la réussite et à la formation.

### Style

- Fond sombre.
- Texte blanc.
- Quelques accents bleus.
- Mise en évidence de certains mots en jaune.
- Composition en deux colonnes sur Desktop et en une colonne sur Mobile.

Classes Tailwind :

`grid grid-cols-1 lg:grid-cols-2 items-center gap-10 py-16 lg:py-24`

---

## 8. Barre de filtres

La barre de filtres permet de filtrer les articles par catégorie.

### Catégories

- Tous.
- Développement Web.
- Conseils Carrière.
- Tutoriels Laravel.
- Insertion Professionnelle.
- Architecture & Bonnes Pratiques.

### Comportement visuel

- Le filtre sélectionné utilise le bleu Solicode.
- Les filtres non sélectionnés utilisent un fond sombre avec une bordure discrète.
- Les filtres sont arrondis.
- Les filtres restent accessibles sur Mobile, avec retour à la ligne ou défilement horizontal.

---

## 9. Footer

Le Footer représente la partie inférieure du site.

### Contenu

**Colonne 1 – Présentation**
- Logo Solicode.
- Description courte : « Former aujourd'hui, réussir demain. »

**Colonne 2 – Liens utiles**
- Accueil.
- Articles.
- À propos.
- Contact.

**Colonne 3 – Catégories**
- Développement Web.
- Conseils Carrière.
- Tutoriels Laravel.
- Insertion Professionnelle.

**Colonne 4 – Réseaux sociaux**
- LinkedIn.
- YouTube.
- GitHub.
- Autres réseaux officiels.

**Bas de page**
- Copyright.
- Mention « Propulsé par Solicode ».

Classes Tailwind :

`bg-[#0D1020] text-slate-300 border-t border-[#2B3452] py-12`

---

## 10. Responsive Design

L'interface doit s'adapter aux différentes tailles d'écran.

| Élément | Mobile | Desktop |
|---|---|---|
| Navbar | Menu hamburger | Navigation horizontale |
| Hero | Une colonne | Deux colonnes |
| Recherche | Largeur disponible | Champ intégré à la Navbar |
| Filtres | Défilement horizontal | Ligne horizontale |
| Articles | Une carte par ligne | Trois cartes par ligne |
| Footer | Colonnes empilées | Plusieurs colonnes |

### Classes Responsive

- `sm:` : petits écrans.
- `md:` : écrans moyens.
- `lg:` : grands écrans.
- `xl:` : très grands écrans.

Exemple pour les articles :

`grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6`

---

## 11. États interactifs et Accessibilité

Chaque composant interactif doit proposer des états visuels cohérents.

- Hover : changement de couleur ou légère élévation.
- Focus : contour visible pour la navigation au clavier.
- Active : mise en évidence de l'élément sélectionné.
- Disabled : réduction de l'opacité et désactivation de l'interaction.

### Règles d'accessibilité

- Contraste suffisant entre le texte et l'arrière-plan.
- Utilisation de balises HTML sémantiques.
- Texte alternatif pour les images.
- Attribut `aria-label` pour les boutons contenant uniquement une icône.
- Navigation possible au clavier.
- Indicateur de focus visible.

---

## 12. Conclusion

Ce UI Kit constitue la référence visuelle du Blog des Lauréats.

Il définit les couleurs, la typographie, les espacements et les composants réutilisables afin de garantir une identité visuelle cohérente.

Tous les éléments de la maquette HTML devront respecter ces règles pour assurer une interface professionnelle, responsive et fidèle à l'identité visuelle de Solicode.