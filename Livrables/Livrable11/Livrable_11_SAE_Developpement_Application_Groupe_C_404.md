# Livrable 11 : Cahier des Spécifications

Lien du google drive pour télécharger la maquette (Penpot) : 

https://drive.google.com/drive/folders/1Pc3bREDWeF887FppjGwJJ2SM1c6WczPV?usp=sharing


Ce livrable constitue le cahier des spécifications fonctionnelles et graphiques de notre application. Il a pour objectif de réunir l’ensemble des fonctionnalités et du design de notre application en les associant directement aux maquettes de l’interface utilisateur.

Tout d’abord, nous avons notre page d’accueil, elle constitue le point d’entrée de l’utilisateur. Elle permet de à l’utilisateur de visualiser les informations clés et d'accéder rapidement aux fonctionnalités principales.

<br>

## 1 - Page d’accueil

<div align="center">

![Page d’accueil](images/Page_accueil.png)  

</div>

On peut y retrouver les films les plus récents et les plus notables en accueil.

Ensuite dans notre header, il y a 3 catégories disponibles “Films”, “Séries” et “Émissions”, contenant également une barre de recherche et un bouton “Recherche avancée”, ces 5 éléments sont tous cliquables et permettent d'accéder à d’autres interfaces.

<br>

## 2 - Page Séries

<div align="center">

![Page Séries](images/Page_series.png)  

</div>

<br>

## 3 - Page Films

<div align="center">

![Page Films](images/Page_films.png)  

</div>

<br>

## 4 - Page Émissions

<div align="center">

![Page Émissions](images/Page_emissions.png)  

</div>

Lorsque l’utilisateur clique sur l’une des catégories, il atterrit sur une page dédiée à la catégorie, par exemple si l’utilisateur clique sur “Films”, il tombe sur plusieurs films eux-mêmes triés selon des catégories précises (ex: Horreur, Action, Aventure etc).

<br>

## 5 - Page Film 1 (Exemple d’une fiche de film)

<div align="center">

![Fiche du film Maman, J’ai Raté L’avion !](images/Fiche_film_maman_j_ai_rate_l_avion.png)  

</div>

<br>

## 6 - Page Série 1 (Exemple d’une fiche de série)

<div align="center">

![Fiche de la série Dark](images/Fiche_serie_dark.png)  

</div>

<br>

## 7 - Page Émission 1 (Exemple d’une fiche d’émission)

<div align="center">

![Fiche de l’émission Les 12 Coups De Midi](images/Fiche_emission_12_coups_de_midi.png)  

</div>

Nous pouvons accéder à ces différentes fiches en cliquant dessus soit dans les différentes catégories comme “Films”, “Séries” ou “Émissions”. Mais également avec des recherches.

Pour l’exemple de la fiche de film “Maman, J’ai Raté L’avion !”, cette page représente le film “Maman, J’ai Raté L’avion !” (un classique), on y voit tout d’abord l’affiche à gauche, la catégorie (FILM), les métadonnées telles que l’année de sortie, le genre et la durée de visionnage. On a aussi un aperçu du film avec le synopsis ainsi que la note calculée à partir des utilisateurs, avec un design semblable à la note de metacritic qu’on peut voir sur d’autres sites afin que ce soit naturel pour l’utilisateur.

Un peu plus bas, on a un aperçu de films similaires, pour que l’utilisateur intéressé par le film trouve d’autres alternatives à celui-ci.

<br>

## 8 - Recherche Approximative

<div align="center">

![Recherche approximative](images/Recherche_approximative.png)  

</div>

La barre recherche permet de taper des noms d’acteurs, films, séries… et donc par un algorithme de faire une recherche approximative selon le nom taper et propose des œuvres ayant un nom approximatif, elle garde également en mémoire les recherches récentes et des suggestions.

Nous pouvons par exemple interagir avec nos recherches récentes ou nos suggestions en cliquant dessus ce qui nous redirige vers la page des recherches.

<br>

## 9 - Page de recherche 1 (Exemple Dune)

<div align="center">

![Page de résultats pour la recherche Dune](images/Recherche_dune.png)  

</div>

Cette page représente la page de résultat pour la recherche “Dune”,
Pour commencer on a différentes features qui permettent de trier les résultats, tout d’abord la barre de filtres par catégorie (Tout, Films, Séries, Émissions, Personnages, Acteurs), qui affiche le compteur d’éléments correspondants pour chaque catégorie et permet de restreindre l’affichage au type souhaité.

A droite de cette barre se trouve le menu déroulant de tri (Pertinence, Note, Date et Alphabétique) permettant de réordonner la liste selon le critère choisi.

Chaque ligne de résultat présente ensuite les informations essentielles de l’élément :

- L’affiche suivi du titre, d’un badge indiquant le type de contenu (FILM, SERIE) et une potentielle mise en avant (par exemple : MEILLEUR RÉSULTAT) mais potentiellement d’autres mises en avant comme RÉCOMPENSÉ.

- Les données clés (année, durée, réalisation, distribution)

- L’indicateur de score coloré à droite en fonction du score (inspiré du metascore) et du volume de vote.

<br>

## 10 - Page Film 2 (Exemple d’une fiche de film)

<div align="center">

![Fiche du film Dune : Première Partie](images/Fiche_film_dune.png)  

</div>

Parmi toutes ces données, certaines sont cliquables et redirigent vers d’autres pages, c’est le cas de cadre entier, permettant de rediriger vers une page du film.

<br>

## 11 - Page d’Acteur 1 (Exemple d’une fiche d’acteur)

<div align="center">

![Fiche de l’acteur Timothée Chalamet](images/Fiche_acteur_timothee_chalamet.png)  

</div>

Mais les noms des acteurs sont aussi cliquables, par exemple si on clique sur l’acteur Timothée Chalamet depuis la page de recherche nous sommes redirigés vers la fiche de l’acteur.

Cette page présente pour l’instant sa biographie et les films principaux dans lesquels il a joué. Par la suite, nous pourrions ajouter d’autres informations tels que ses trophées ou sa note globale / par film.

<br>

## 12 - Recherche Avancée Par Critères

<div align="center">

![Recherche avancée par critères](images/Recherche_avancee_criteres.png)  

</div>

Le bouton “Recherche avancée” permet d’effectuer deux types de recherche, une recherche poussée que nous nommons “Critères” qui nous permet de sélectionner différents types de paramètres pour une recherche plus élaborée avec par exemple la possibilité de choisir des films, séries ou émissions, mais également des critères précis comme la durée, la note minimum et maximum, le pays de production du film, etc. Ensuite, en validant ces critères, des suggestions d'œuvres seront affichées selon les spécifications de l’utilisateur dans une page de recherche ressemblant à celle de l’exemple de Dune.

<br>

## 13 - Recherche Avancée Par Collaboration

<div align="center">

![Recherche avancée par collaboration](images/Recherche_avancee_collaboration.png)  

</div>

L’autre recherche que nous nommons la recherche par collaboration, est une recherche qui permet de mettre 2 noms d’acteurs/actrices ou de 2 titres d'œuvres puis ensuite de voir respectivement films, séries ou émissions dans lesquels les 2 personnes ont tourné ou toutes les personnes en commun ayant travaillé sur les 2 œuvres.

Si l’on clique sur “Voir les résultats”, une page de recherche s’ouvre affichant les films ou acteurs en commun, s'il y en a.

Si nous prenons les noms des acteurs et des films qui servent d’exemple, les pages de recherche qui s’affichons seront celles visibles en dessous.

<br>

## 14 - Page de recherche commun 1 (Ewan McGregor et Natalie Portman)

<div align="center">

![Résultats communs pour Ewan McGregor et Natalie Portman](images/Recherche_commun_mcgregor_portman.png)  

</div>

<br>

## 15 - Page de recherche commun 2 (The Dark Knight et Interstellar)

<div align="center">

![Résultats communs pour The Dark Knight et Interstellar](images/Recherche_commun_dark_knight_interstellar.png)  

</div>
