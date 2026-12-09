<?php

function normaliserNom(string $nom): string # La fonction prend en entrée une chaine de caracteres et retourne une chaine de caracteres
{
    # On transforme tous les caracteres en minuscules et en format UTF-8
    $nom = mb_strtolower($nom, 'UTF-8');

    # Supprime toutes les lettres avec des accents et remplace par les lettres de bases sans accent
    $nom = supprimerAccents($nom);

    # Les tirets et espaces multiples deviennent un seul espace (pratique pour les noms composés)
    $nom = preg_replace('/[\s\-]+/u', ' ', $nom) ?? $nom;

    # On vire tout ce qui n'est ni lettre, ni chiffre, ni espace (apostrophes, ponctuation, symboles)
    $nom = preg_replace('/[^\p{L}\p{N} ]/u', '', $nom) ?? $nom;

    # retourne la chaine de caracteres en appliquant la fonction trim qui enleve tous les espaces au debut et fin de chaine
    return trim(preg_replace('/ +/', ' ', $nom) ?? $nom);
}


function supprimerAccents(string $texte): string # La fonction prend en entrée une chaine de caracteres et retourne une chaine de caracteres
{

    # Vérifie si la classe Normalizer est disponible
    # Décompose chaque lettre accentuée en lettre de base + accent séparé
    if (class_exists('Normalizer')) {
        $decompose = Normalizer::normalize($texte, Normalizer::FORM_D);
        # Si la décomposition a réussi, on supprime les accents séparés
        if ($decompose !== false) {
            return preg_replace('/\p{Mn}/u', '', $decompose) ?? $texte;
        }
    } else {
        # Si la premiere methode n'es pas dispo alors on passe a une autre methode
        # On utilise a fonction strtr qui remplace des caracteres presents dans une chaine de caractere par d'autres caracteres
        return strtr($texte, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'å' => 'a',
            'ç' => 'c',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ñ' => 'n',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ý' => 'y', 'ÿ' => 'y',
        ]);
    }
}

function distanceLevenshtein(string $a, string $b): int
{

    # On verifie si soit le mot a est vide
    # Si elle est vide on retourne la longueur du mot b puisque pour arriver au mot il faut un nombre de point egale au nombre de caractere de l'aute mot
    if ($a === '') {
        return mb_strlen($b, 'UTF-8');
    }
    # pareil pour l'autre mot
    if ($b === '') {
        return mb_strlen($a, 'UTF-8');
    }

    # On crée des listes qui contiennent chaque caractere des mots a et b
    # et on stocke la longueur de chaque mot dans des variables
    $lettresA = mb_str_split($a, 1, 'UTF-8');
    $lettresB = mb_str_split($b, 1, 'UTF-8');
    $n = count($lettresA);
    $m = count($lettresB);

    # on cree une grille qui vas contenir des lignes et des colonnes
    $d = [];

    # On remplit la 1re colonne (0, 1, 2...) pour le cas où le 2e mot est vide
    for ($i = 0; $i <= $n; $i++) {
        $d[$i][0] = $i;
    }
    # On remplit la 1re ligne (0, 1, 2...) pour le cas où le 1er mot est vide
    for ($j = 0; $j <= $m; $j++) {
        $d[0][$j] = $j;
    }

    # On parcourt toutes les autres cases de la grille, une par une
    # Si les deux lettres sont pareilles, ça coûte 0. Sinon, ça coûte 1
    for ($i = 1; $i <= $n; $i++) {
        for ($j = 1; $j <= $m; $j++) {
            // Pas de pénalité si les deux lettres sont identiques
            $cout = ($lettresA[$i - 1] === $lettresB[$j - 1]) ? 0 : 1;
            # On prend le plus petit score possible parmi les 3 cases voisines (haut, gauche ou Diagonale)
            $d[$i][$j] = min(
                $d[$i - 1][$j] + 1,
                $d[$i][$j - 1] + 1,
                $d[$i - 1][$j - 1] + $cout
            );
        }
    }

    # On retourne le nombre total de se trouve dans la toute dernière case
    return $d[$n][$m];
}