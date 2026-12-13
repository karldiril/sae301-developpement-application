<?php

require 'recherche_approximative.php';

$acteurs = [
    1  => 'Leonardo DiCaprio',
    2  => 'Quentin Tarantino',
    3  => 'Marion Cotillard',
    4  => 'Jean-Luc Godard',
    5  => 'François Truffaut',
    6  => 'Scarlett Johansson',
    7  => 'Omar Sy',
    8  => 'Jean Dujardin',
    9  => 'Jean Reno',
    10 => 'Jeanne Moreau',
    11 => 'Robert De Niro',
    12 => 'Al Pacino',
    13 => 'Brad Pitt',
    14 => 'Tom Hanks',
    15 => 'Tom Cruise',
    16 => 'Natalie Portman',
    17 => 'Vincent Cassel',
    18 => 'Léa Seydoux',
    19 => 'Denzel Washington',
    20 => 'Christopher Nolan',
];

function comparerResultatsClassement(array $a, array $b): int
{
    // 1. On trie d'abord par distance la plus petite
    if ($a['distance'] < $b['distance']) {
        return -1;
    }
    if ($a['distance'] > $b['distance']) {
        return 1;
    }

    // 2. Si les distances sont égales on trie par ordre alphabétique sur le nom
    if ($a['nom'] < $b['nom']) {
        return -1;
    }
    if ($a['nom'] > $b['nom']) {
        return 1;
    }

    return 0;
}

function classerTousLesNoms(string $recherche, array $acteurs): array
{
    $rechercheNorm = normaliserNom($recherche);
    if ($rechercheNorm === '') {
        return [];
    }

    $classement = [];

    foreach ($acteurs as $id => $nom) {
        $nomNorm = normaliserNom($nom);

        // Compare à la fois le nom complet et chaque mot séparément (prénom, nom...)
        $morceaux = array_unique(array_merge([$nomNorm], explode(' ', $nomNorm)));

        $meilleureDistance = null;
        foreach ($morceaux as $morceau) {
            $d = distanceLevenshtein($rechercheNorm, $morceau);
            if ($meilleureDistance === null || $d < $meilleureDistance) {
                $meilleureDistance = $d;
            }
        }

        $classement[] = [
            'id' => $id,
            'nom' => $nom,
            'distance' => $meilleureDistance,
        ];
    }

    usort($classement, 'comparerResultatsClassement');

    return $classement;
}

function afficherClassementComplet(string $recherche, array $acteurs, int $limite = 20): void
{
    echo "\n";
    echo "Classement pour : \"$recherche\"\n";

    // Limite le nombre de résultats affichés
    $resultats = array_slice(classerTousLesNoms($recherche, $acteurs), 0, $limite);

    foreach ($resultats as $index => $r) {
        $rang = $index + 1;
        echo "#$rang - {$r['nom']} (distance : {$r['distance']})\n";
    }

    echo "\n";
}

// Exemples de test pouvant être fait par des utilisateurs
afficherClassementComplet('jean', $acteurs);
afficherClassementComplet('dicapryo', $acteurs);
