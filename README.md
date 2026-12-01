# Herbert Bayer

Thème WordPress classique d'inspiration Bauhaus, accessible (WCAG 2.1 AA) et sans JavaScript propre.

![Capture d'écran du thème](screenshot.png)

## Caractéristiques

- Thème classique (PHP), sans éditeur de site ni `theme.json`.
- Aucun JavaScript propre au thème : menu et navigation utilisables sans script. Seul le script WordPress `comment-reply` est chargé, sur les articles aux commentaires imbriqués ouverts.
- Accessibilité visée : WCAG 2.1 AA (hiérarchie des titres, lien d'évitement, focus visible, contrastes vérifiés, textes cachés pour lecteurs d'écran). Testé au clavier avec Orca 48.1 sous Firefox ; Lighthouse : accessibilité 97 à 100.
- HTML sémantique : un seul `h1` par page, dates en `<time datetime>`, flux RSS déclarés.
- Typographie : Work Sans et Source Serif 4, hébergées avec le thème (dossier `fonts/`, sous-ensembles latin et latin-ext) : aucun service extérieur n'est contacté.
- Textes de l'interface en anglais, traduction française incluse (dossier `languages/`).
- Un menu (« Menu principal ») et une barre latérale ; sans widget, la mise en page passe sur une colonne.
- Logo personnalisé facultatif, affiché devant le nom du site.
- Images à la une et intégrations responsives.
- Pagination numérotée des listes d'articles (accueil, archives, recherche), et préchargement des deux polices principales.
- Lien vers la page de confidentialité dans le pied de page (page désignée dans *Réglages > Confidentialité*).
- Signature des articles (« par Auteur », avec lien vers la page de l'auteur).
- Articles sans titre : titre de remplacement « Billet du *date* » (« Post from *date* » en anglais), qui sert de titre principal et de lien dans les listes (le titre enregistré n'est pas modifié).

## Prérequis

- WordPress 6.5 ou plus (testé avec WordPress 7.1).
- PHP 7.4 ou plus (testé sous PHP 8.3 et 8.5).

## Installation

1. Télécharger `herbert-bayer-x.y.z.zip` depuis la page [Releases](https://github.com/scriptor-pro/herbert-bayer/releases).
2. Dans WordPress : *Apparence > Thèmes > Ajouter > Téléverser un thème*, choisir le fichier .zip, puis *Activer*.
3. Rattacher un menu à l'emplacement « Menu principal » (*Apparence > Menus*).

La traduction française s'applique d'elle-même si la langue du site est le français.

Réglage conseillé : format de date `j F Y` (*Réglages > Général*).

## Limites connues

- Les titres des widgets en blocs n'utilisent pas la police serif du thème.
- Le bouton du widget de recherche en blocs garde le style de WordPress.
- Le widget de recherche en blocs de la barre latérale crée un repère de recherche sans nom (le thème ne nomme que le formulaire classique).

## Licence

GNU General Public License v2 ou ultérieure. Voir [LICENSE](LICENSE).

Les polices du dossier `fonts/` sont sous licence SIL Open Font License 1.1 : Work Sans (The Work Sans Project Authors) et Source Serif 4 (Adobe). Voir `fonts/OFL-*.txt`.

Auteur : Baudouin — [somebaudy.com](https://somebaudy.com)
