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










