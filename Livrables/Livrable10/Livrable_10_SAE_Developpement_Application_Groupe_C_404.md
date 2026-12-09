# Livrable 10 : Rapport des algorithmes.

## 1 - Algorithme d’approximation d’un nom

pour cet algorithme, nous allons principalement utiliser la distance de Levenshtein


Le principe de l’algorithme est de calculer le coût minimal pour transformer un mot de départ A en un mot d’arrivée B. A Chaque étape, **trois opérations sont possibles**, avec chacune un coût de 1 point. 

La **première** option est de **supprimer** une lettre du mot A, par exemple si on a deux mots “chiens” et “chien”, pour arriver au mot B, on retire “s”, ce qui donne un coût de 1 point pour aller du mot A au mot B.

La **deuxième** option est **l’insertion** de lettre, par exemple si on a deux mots “moi” et “mois”, on insère la lettre “s” à la fin du mot A pour arriver au mot B ce qui donne un coût de 1 point.

La **troisième** et dernière option est de **substituer** une lettre, c’est-à-dire remplacer une lettre par une autre, par exemple si on a deux mots “moi” et “roi”, on substitue la lettre “m” par “r”, ce qui donne un coût de 1 point.


Pour calculer la distance, on utilise une matrice (n+1)*(n+1) avec n = la longueur du mot
Les lignes correspondent aux insertions, les colonnes aux suppressions et les diagonales aux substitutions.


On commence par remplir les cases où l’un des deux mots est vide

<div align="center">

|  | “” | L | E | O |
| :---: | :---: | :---: | :---: | :---: |
| “” | 0 | 1 | 2 | 3 |
| N | 1 |  |  |  |
| E | 2 |  |  |  |
| O | 3 |  |  |  |

</div>

Ensuite on compare N avec L, E et O. Comme N est différent des trois lettres, chaque case prend le minimum de ses trois voisins + 1 (substitution).

<div align="center">

|  | “” | L | E | O |
| :---: | :---: | :---: | :---: | :---: |
| “” | 0 | 1 | 2 | 3 |
| N | 1 | 1 | 2 | 3 |
| E | 2 |  |  |  |
| O | 3 |  |  |  |

</div>

On compare E avec L, E et O. A la colonne E, les deux lettres sont identiques   
(E == E)  on recopie directement la diagonale (1 + 0 = 1)

<div align="center">

|  | “” | L | E | O |
| :---: | :---: | :---: | :---: | :---: |
| “” | 0 | 1 | 2 | 3 |
| N | 1 | 1 | 2 | 3 |
| E | 2 | 2 | 1 | 2 |
| O | 3 |  |  |  |

</div>


On termine la dernière ligne avec 0. A la dernière case (0, 0), les lettres correspondent (O == O), on recopie donc la valeur en diagonale (1 + 0 = 1)

<div align="center">

|  | “” | L | E | O |
| :---: | :---: | :---: | :---: | :---: |
| “” | 0 | 1 | 2 | 3 |
| N | 1 | 1 | 2 | 3 |
| E | 2 | 2 | 1 | 2 |
| O | 3 | 3 | 2 | 1 |

</div>

La valeur finale en bas à droite vaut 1 donc le coût est de 1 soit une seule substitution de N vers L suffit pour passer de “NEO” à “LEO”.

Pour la partie code, dans notre fichier qui contient l’algorithme nous avons mis en place des fonctions nécessaires pour que la recherche s’effectue dans de bonnes conditions.
Tout d’abord la fonction normaliserNom(string $nom): string donc elle prend un paramètre une chaîne de caractères et renvoie en retour une chaîne de caractères, donc on va tout d’abord transformer notre chaine caractere en lower case, c’est à dire transformer tous les caractères en minuscules avec mb_strtolower($nom, 'UTF-8'), le ‘UTF-8’ permet de faire en sorte que n’importe quel caractère soit compté comme 1 octet plutôt que 2 notamment pour les caractères avec accent puis avec une autre fonction que nous avons même créé nous remplaçons tous les caractères ayant un accent par son caractère de base, par exemple à → a, ù → u etc…. avec supprimerAccents.
Ensuite pour les noms qui possèdent des “-” comme par exemple “Jean-christophe” elle le transfert en “jean christophe” avec preg_replace('/[\s\-]+/u', ' ', $nom) ?? $nom.Ensuite on enlève tous ce qui n’est pas une lettre, un chiffre ou un espace comme par exemple “o’malley” rn “o malley” avec preg_replace('/[^\p{L}\p{N} ]/u', '', $nom) ?? $nom   .
Puis enfin avec la fonction trim, nous enlevons le vide au début et fin de chaque chaîne de caractères. 

Notre deuxième fonction,  nous permet de supprimer tous les accents pour faciliter la recherche et la comparaison entre les noms.
D'abord, il vérifie s'il possède l’outil Normalizer. Si cet outil est présent, il sépare chaque lettre accentuée en deux morceaux, la lettre normale d'un côté et l'accent de l'autre  puis il efface simplement l'accent.
Si jamais Normalizer n’est pas disponible , le programme passe à une autre méthode qui va remplacer manuellement les accents, Il utilise alors une liste de correspondance avec la fonction strtr() pour remplacer chaque lettre accentuée une par une par sa version sans accent. Et à la fin, elle retourne la chaîne de caractère. 



Pour la fonction distanceLevenshtein(string $a, string $b) : int mesure le nombre minimal d’opérations (ajout, suppression ou remplacement d’un caractère) nécessaires pour transformer la chaîne $a en la chaîne $b, c’est la fonction principale de l’algo expliqué au dessus : 

On commence par les cas particuliers : si l’une des chaînes est vide, le coût correspond simplement à la longueur de l’autre chaine (mb_strlen(..., ‘UTF-8’)) (Cette fonction a été utilisée à la place du len classique pour éviter que les caractères avec accent soient comptés comme double à cause des 2 octets qu’ils prennent en mémoire). Sinon mb_str_split(..., 1, ‘UTF-8’) découpe chaque texte en tableau de caractères UTF-8 pour comparer lettre par lettre.

On construit ensuite un tableau à deux dimensions où la première colonne ($d[$i][0]) représente le coût de suppression de i caractères pour revenir à une chaîne vide, et la première ligne ($d[0][$j]) le coût d’insertion de j caractères depuis une chaîne vide un peu comme l’exemple d’application de l’algorithme à la main qui a été fait plus haut.

Les deux boucles for parcourent la grille case par case. Si les deux lettres comparées sont identiques, le coût de substitution vaut 0, sinon 1. Chaque case prend alors le minimum entre : 


- Le coût de suppression ($d[i - 1][$j] + 1) qui correspond à la case situé au dessus augmentée de 1

- Le coût d’insertion ($d[$i[$j - 1] + 1) qui correspond à la case située immédiatement à gauche augmentée de 1

- Le cout de substitution ($d[$i - 1][$j - 1] + $cout) qui correspond à la case en diagonale en haut à gauche additionné du coût calculé précédemment (0 ou 1)

Une fois les boucles terminées, la matrice est remplie et la fonction retourne directement la valeur située dans la case en bas à droite qui donne la distance d’édition minimale entre les deux chaînes.

### Test de l'algorithme

On a donc créé un fichier de test (le code est sur le repo) avec des fausses données qu’on a tiré de la base de données : 

Voici le tableau de données qu’on a utilisé

<div align="center">

![Diagramme de Gantt](Image_test/Donnees.png)  

</div>

Pour le premier résultat, on a choisi comme entrée le prénom “Jean” qui est sensé donné dans un ordre croissant de score et un ordre alphabétique ensuite au moins : 

1. Jean Dujardin
2. Jean Reno
3. Jean-Luc Godard


et le résultat est bien fidèle à l’algorithme : 

<div align="center">

![Diagramme de Gantt](Image_test/Resultat.png)  

</div>


Ensuite on a juste à piocher selon les besoins un nombre limité de résultats, par exemple les 5 ou 10 premiers pour éviter de polluer l’UI.


<br>

## 2 - Trouver des films ou personnes en commun

Pour cet algorithme, nous avons choisi une implémentation SQL avec des commandes psql pour le moment, en attendant que l’application soit créée. 

Pour ce faire nous avons utilisé des commandes psql comme \prompt, \if, \else, \echo,  \endif et \gset. Cela fonctionne, car nous utilisons PostgreSQL et que notre futur serveur l’utilisera sûrement. De plus, les commandes \prompt seront normalement remplacées par des formulaire HTML et les commandes \if par des condition en PHP.

Le début de l'algorithmes demande à l'utilisateur s’il veut savoir si deux acteurs ont joué dans un ou plusieurs films en commun (choix 1) ou si deux films contiennent un ou plusieurs acteurs en commun (choix 2), l’utilisateur entre donc soit 1 pour connaîtres les films en commun, soit 2 pour connaître les acteurs en commun. 

Si l'utilisateur ne sélectionne aucune de ces deux options, nous affichons un message indiquant que le choix est invalide. Si le choix est valide, nous l'enregistrons dans la variable choix que l’on transforme en booléen pour les \if, ce qui nous permet de d’aller dans la bonne branche de l'algorithme. 

La commande \gset nous permet de stocker des valeurs dans des variables, et les “:” nous permettent d’accéder aux valeurs contenus dans ces variables.

En fonction du choix du l'utilisateur, l'algorithme va lui proposer de saisir soit le nom de deux acteurs, soit le nom de deux films, afin de trouver respectivement des films en commun ou des acteurs en commun.

Les deux requêtes reposent exactement sur le même principe. Les seules différences entre les deux concernent les tables que l’on interroge, c’est pourquoi je ne vais détailler que l’exemple de la première requête, mais je préciserais à chaque fois les différences entre les deux requêtes. 

Pour la première requête nous recherchons les films dans lesquels deux personnes ont pu jouer en commun. Pour ce faire, nous sélectionnons de manière unique chaque titre qui apparaît à la fin de la requête et on renomme cette colonnes Films_en_commun. Nous commençons donc par la table OEUVRE qui contient le nom des différents films et leurs id à laquelle nous allons ajouter deux fois la tables DISTRIBUTION qui associe un id_oeuvre a un id_personne. Pour ensuite ajouter deux fois la table PERSONNE qui associe un nom et prénom à un id.


Je sais que dit comme ça, ça n'a peut-être pas de sens, mais le but de faire ça est d’obtenir un tableau qui ressemble à ça (cette table est simplifiée car il y a plus de colonnes dans les différentes tables utilisées). 

<br>
<br>

<div align="center">

| titre_principal | d1.id_personne | p1.nom_complet | d2.id_personne | p2.nom_complet |
| :---: | :---: | :---: | :---: | :---: |


</div>

<br>
Voici un exemple de ce qui est concrètement réalisé par la requête : je vais utiliser des tables avec des noms inventés et des films inventés juste pour être compris car c’est exactement le même système qui est fait sur nos vraies tables. 

#### Table PERSONNE : 

<br>

<div align="center">

| id_personne | nom_complet |
| :---: | :---: |
| p_1 | Paul Polo |
| p_2 | Jorge Rock |
| p_3 | Thomas Dita |

</div>

#### Table OEUVRE : 

<div align="center">

| id_oeuvre | titre_principal |
| :---: | :---: |
| f_1 | L'igloo |
| f_2 | Star Wars |
| f_3 | Ring |

</div>

<br>

La table DISTRIBUTION va nous permettre de faire le lien entre ces deux tables en créant un lien entre ces tables avec l’association d’un *id_film* à un *id_personne*.

#### Table DISTRIBUTION : 

<div align="center">

| id_oeuvre | id_personne |
| :---: | :---: |
| f_1 | p_1 |
| f_1 | p_3 |
| f_2 | p_1 |
| f_2 | p_2 |
| f_2 | p_3 |
| f_3 | p_2 |

</div>

<br>

Donc lors de la première jointure, la table finale ressemblera à ça :  

JOIN DISTRIBUTION d1 ON d1.id_oeuvre = o.id_oeuvre 

<br>

<div align="center">

| id_oeuvre | titre_principal | d1.id_personne |
| :---: | :---: | :---: |
| f_1 | L'igloo | p_1 |
| f_1 | L'igloo | p_3 |
| f_2 | Star Wars | p_1 |
| f_2 | Star Wars | p_2 |
| f_2 | Star Wars | p_3 |
| f_3 | Ring | p_2 |

</div>

<br>

Lors de la deuxième jointure, la table finale ressemblera à ça :


JOIN DISTRIBUTION d2 ON d2.id_oeuvre = o.id_oeuvre 

<br>

<div align="center">

| id_oeuvre | titre_principal | d1.id_personne | d2.id_personne |
| :---: | :---: | :---: | :---: |
| f_1 | L'igloo | p_1 | p_1 |
| f_1 | L'igloo | p_1 | p_3 |
| f_1 | L'igloo | p_3 | p_1 |
| f_1 | L'igloo | p_3 | p_3 |
| f_2 | Star Wars | p_1 | p_1 |
| f_2 | Star Wars | p_1 | p_2 |
| f_2 | Star Wars | p_1 | p_3 |
| f_2 | Star Wars | p_2 | p_1 |
| f_2 | Star Wars | p_2 | p_2 |
| f_2 | Star Wars | p_2 | p_3 |
| f_2 | Star Wars | p_3 | p_1 |
| f_2 | Star Wars | p_3 | p_2 |
| f_2 | Star Wars | p_3 | p_3 |
| f_3 | Ring | p_2 | p_2 |

</div>

<br>

Pour la troisième jointure, la table finale ressemblera à ça (j’ai enlevé la colonne id_oeuvre pour la lisibilité mais elle est toujours présente) :


JOIN PERSONNE p1 ON p1.id_personne = d1.id_personne  

<br>

<div align="center">

| titre_principal | d1.id_personne | p1.nom_complet | d2.id_personne |
| :---: | :---: | :---: | :---: |
| L'igloo | p_1 | Paul Polo | p_1 |
| L'igloo | p_1 | Paul Polo | p_3 |
| L'igloo | p_3 | Thomas Dita | p_1 |
| L'igloo | p_3 | Thomas Dita | p_3 |
| Star Wars | p_1 | Paul Polo | p_1 |
| Star Wars | p_1 | Paul Polo | p_2 |
| Star Wars | p_1 | Paul Polo | p_3 |
| Star Wars | p_2 | Jorge Rock | p_1 |
| Star Wars | p_2 | Jorge Rock | p_2 |
| Star Wars | p_2 | Jorge Rock | p_3 |
| Star Wars | p_3 | Thomas Dita | p_1 |
| Star Wars | p_3 | Thomas Dita | p_2 |
| Star Wars | p_3 | Thomas Dita | p_3 |
| Ring | p_2 | Jorge Rock | p_2 |

</div>

<br>

Et pour la dernière jointure, la table finale ressemblera à ça :

JOIN PERSONNE p2 ON p2.id_personne = d2.id_personne 

<br>

<div align="center">

| titre_principal | d1.id_personne | p1.nom_complet | d2.id_personne | d2.nom_complet |
| :---: | :---: | :---: | :---: | :---: |
| L'igloo | p_1 | Paul Polo | p_1 | Paul Polo |
| L'igloo | p_1 | Paul Polo | p_3 | Thomas Dita |
| L'igloo | p_3 | Thomas Dita | p_1 | Paul Polo |
| L'igloo | p_3 | Thomas Dita | p_3 | Thomas Dita |
| Star Wars | p_1 | Paul Polo | p_1 | Paul Polo |
| Star Wars | p_1 | Paul Polo | p_2 | Jorge Rock |
| Star Wars | p_1 | Paul Polo | p_3 | Thomas Dita |
| Star Wars | p_2 | Jorge Rock | p_1 | Paul Polo |
| Star Wars | p_2 | Jorge Rock | p_2 | Jorge Rock |
| Star Wars | p_2 | Jorge Rock | p_3 | Thomas Dita |
| Star Wars | p_3 | Thomas Dita | p_1 | Paul Polo |
| Star Wars | p_3 | Thomas Dita | p_2 | Jorge Rock |
| Star Wars | p_3 | Thomas Dita | p_3 | Thomas Dita |
| Ring | p_2 | Jorge Rock | p_2 | Jorge Rock |

</div>

<br>


Voilà le résultat de quand toutes les jointures sont effectuées, il manque bien évidemment dans cette table toutes les colonnes que nous avons en plus dans nos tables PERSONNE, DISTRIBUTION et OEUVRE. Mais le but était de montrer ce qui se passe dans les colonnes qui nous intéresse. 

Si l’utilisateur avait tapé 2, pour trouver un ou plusieurs acteurs avec deux films. La table finale à la fin des jointures ressemblerait à ça : 

<br>

<div align="center">

| nom_complet | d1.id_oeuvre | o1.titre_principal | d2.id_oeuvre | o2.titre_principal |
| :---: | :---: | :---: | :---: | :---: |

</div>

<br>

Maintenant que nous avons un tableau qui contient soit deux colonnes nom_complet ou titre_principal nous allons utiliser un WHERE, qui va nous permettre de sélectionner les lignes où apparaissent en même temps les deux acteurs ou les deux films.

Dans notre cas, si l’on lance le script directement :   
  
Que souhaitez-vous rechercher (1=Films / 2=Personnes) :  1   
  
Nom du premier acteur : Paul Polo   
Nom du deuxième acteur : Thomas Dita   
  
L’utilisateur a donc choisi la première requête, celle du tableau que j’ai réalisée plus haut. Grâce à notre WHERE je sélectionne donc dans mon tableau uniquement les lignes dans lesquelles apparaissent en même temps Paul Polo et Thomas Dita. Ce qui nous donne ce tableau.

WHERE LOWER(p1.nom_complet) = LOWER(:'personne1')   
AND LOWER(p2.nom_complet) = LOWER(:'personne2')   

Ou : (:’personne1’) et (:’personne2’) sont respectivement Paul Polo et Thomas Dita 

<br>

<div align="center">

| titre_principal | d1.id_personne | p1.nom_complet | d2.id_personne | d2.nom_complet |
| :---: | :---: | :---: | :---: | :---: |
| L'igloo | p_1 | Paul Polo | p_3 | Thomas Dita |
| L'igloo | p_3 | Thomas Dita | p_1 | Paul Polo |
| Star Wars | p_1 | Paul Polo | p_3 | Thomas Dita |
| Star Wars | p_3 | Thomas Dita | p_1 | Paul Polo |


</div>

<br>


Une fois le WHERE réalisé, nous sélectionnons la colonne titre_principal avec un DISTINCT et la renommons ensuite en Film_en_commun. Ce qui a pour but de supprimer les titres en doublon. Voici le résultat : 

<br>

<div align="center">

| Films_en_commun |
| :---: | 
| L'igloo |
| Star Wars | 

</div>

<br>

S'il n’y avait pas eu de films en commun entre ces deux acteurs, par exemple si nous avions choisi Paul Polo et Jorge Rock comme acteurs. Le tableau visible à la fin n'aurait contenu aucune ligne pour les films en commun. 

<br>

<div align="center">

| Films_en_commun |
| :---: | 
|    |

</div>

<br>

### Test de l'algorithme sur la base de données (STAR)

Pour ces tests, nous avons limité la base de données aux 15 000 premières lignes de chaque fichier.

<br>

<ins>**TEST 1 :** </ins>

Pour ce faire, nous avons commencé avec ces deux personnes, Lionel Barrymore et Lillian Gish.

Que souhaitez-vous rechercher (1=Films / 2=Personnes) :  1

Nom du premier acteur : Lionel Barrymore  
Nom du deuxième acteur : Lillian Gish   


La table que nous voyons à la fin contient ces films : 


<br>

<div align="center">

| Films_en_commun |
| :---: | 
| A Cry for Help |
| Gold and Glitter |
| The Burglar's Dilemma |
| The New York Hat |

</div>

<br>

Et quand nous testons l’inverse avec deux films que ces personnes ont en commun, nous retrouvons bien.  

Que souhaitez-vous rechercher (1=Films / 2=Personnes) :  2  

Titre du premier film : A Cry for Help  
Titre du deuxième film : The Burglar's Dilemma  

<br>

<div align="center">

| Personnes_en_commun |
| :---: | 
| D.W. Griffith |
| G.W. Bitzer |
| Harry Carey |
| Lillian Gish |
| Lionel Barrymore  |

</div>

<br>


Nous retrouvons donc bien Lionel Barrymore et Lillian Gish en plus de D.W. Griffith, G.W. Bitzer et Harry Carey.

<br>

<ins>**TEST 2 :** </ins>


Que souhaitez-vous rechercher (1=Films / 2=Personnes) :  1  

Nom du premier acteur : Lionel Barrymore   
Nom du deuxième acteur : Harry Carey  

Résultat attendu :   

<br>

<div align="center">

| Films_en_commun |
| :---: | 
| A Cry for Help |
| Brutality |
| Friends |
| Gold and Glitter |
| Heredity |
| My Hero |
| The Burglar's Dilemma |
| The Informer |
| The One She Loved |
| The Painted Lady |

</div>

<br>

<ins>**TEST 3 :** </ins>

Que souhaitez-vous rechercher (1=Films / 2=Personnes) :  2   

Titre du premier film : Her First Adventure   
Titre du deuxième film : Old Isaacs, the Pawnbroker   


Résultat attendu :  


<br>

<div align="center">

| Personnes_en_commun |
| :---: | 
| D.W. Griffith |
| G.W. Bitzer |

</div>

<br>

<ins>**TEST 4 :** </ins>

Que souhaitez-vous rechercher (1=Films / 2=Personnes) :  2  

Titre du premier film : Rescued from an Eagle's Nest   
Titre du deuxième film : Her First Adventure   

Résultat attendu :   


<br>

<div align="center">

| Personnes_en_commun |
| :---: | 
| D.W. Griffith |

</div>

<br>

<ins>**TEST 5 :** </ins>

Que souhaitez-vous rechercher (1=Films / 2=Personnes) :  1

Nom du premier acteur : D.W. Griffith
Nom du deuxième acteur : Mack Sennett

Résultat attendu : 

<br>

<div align="center">

| Personnes_en_commun |
| :---: | 
| |

</div>

<br>

Rien dans la colonne il y a deux raison : un manque de donnée ou il n’ont pas fait de film ensemble
