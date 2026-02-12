# Thème WordPress - Portfolio Lobry Axel

Thème WordPress moderne avec design glassmorphism et néomorphique pour portfolio professionnel.

## 🚀 Installation

1. **Télécharger le thème**
   - Copier le dossier `portfolio-theme` dans `/wp-content/themes/` de votre installation WordPress

2. **Activer le thème**
   - Aller dans **Apparence > Thèmes** dans l'administration WordPress
   - Activer le thème "Portfolio Lobry Axel"

3. **Configurer le menu**
   - Aller dans **Apparence > Menus**
   - Créer un nouveau menu nommé "Menu Principal"
   - Ajouter les pages souhaitées (Accueil, À propos, Compétences, Projets, Contact, CV)
   - Assigner le menu à l'emplacement "Menu Principal"

4. **Créer la page CV**
   - Créer une nouvelle page dans WordPress
   - Nommer le slug "cv" (important pour le template)
   - Le template `page-cv.php` sera automatiquement utilisé

5. **Ajouter l'avatar**
   - Placer votre image avatar dans `/portfolio-theme/assets/images/avatar.jpg`
   - Ou modifier l'URL dans **Apparence > Personnaliser** (si disponible)

## 📁 Structure du thème

```
portfolio-theme/
├── style.css              # Fichier principal CSS avec en-tête du thème
├── functions.php           # Fonctions WordPress du thème
├── header.php             # En-tête du site
├── footer.php             # Pied de page
├── index.php              # Template par défaut
├── front-page.php         # Template page d'accueil
├── page.php               # Template pour les pages
├── page-cv.php            # Template spécial pour la page CV
├── single.php             # Template pour les articles individuels
├── archive.php            # Template pour les archives
├── 404.php                # Template page d'erreur 404
├── assets/
│   ├── js/
│   │   └── main.js        # JavaScript principal
│   └── images/
│       └── avatar.jpg     # Image avatar (à ajouter)
└── README.md              # Ce fichier
```

## 🎨 Fonctionnalités

- **Design moderne** : Glassmorphism et néomorphisme
- **Responsive** : Adapté mobile, tablette et desktop
- **Animations** : Effets parallax, fade-in au scroll
- **Formulaire de contact** : Envoi par email via AJAX
- **Gestion des projets** : Affiche les articles de la catégorie "projets"
- **Page CV dédiée** : Template spécial pour le CV
- **Menu WordPress** : Intégration native des menus

## 📝 Utilisation

### Ajouter des projets

1. Créer une catégorie "projets" dans **Articles > Catégories**
2. Créer des articles et les assigner à cette catégorie
3. Optionnel : Ajouter un champ personnalisé `project_icon` (emoji) pour l'icône
4. Les projets s'afficheront automatiquement sur la page d'accueil

### Personnaliser le contenu

- **Titre hero** : Modifiable via **Apparence > Personnaliser** (si disponible) ou directement dans `front-page.php`
- **Compétences** : Modifiables dans `front-page.php` section `#skills`
- **À propos** : Modifiable dans `front-page.php` section `#about`

### Formulaire de contact

Le formulaire envoie les messages à l'email de l'administrateur WordPress (réglé dans **Réglages > Général**).

## 🔧 Personnalisation avancée

### Modifier les couleurs

Éditer les variables CSS dans `style.css` :
```css
:root {
  --accent: #6b8dff;
  --accent-2: #a46bff;
  /* ... */
}
```

### Ajouter des fonctionnalités

Modifier `functions.php` pour ajouter :
- Support de widgets
- Options de personnalisation
- Champs personnalisés
- etc.

## 📄 Licence

GPL v2 ou ultérieure

## 👤 Auteur

Lobry Axel - Portfolio BTS SIO SISR


