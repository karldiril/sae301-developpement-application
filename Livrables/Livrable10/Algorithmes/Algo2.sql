
\prompt 'Que souhaitez-vous rechercher ? (1 = Films / 2 = Personnes) : ' choix

SELECT :'choix' = '1' AS recherche_films \gset

\if :recherche_films

	\prompt 'Nom du premier acteur : ' personne1
	\prompt 'Nom du deuxième acteur : ' personne2

	SELECT DISTINCT o.titre_principal AS Films_en_commun
	FROM OEUVRE o
	JOIN DISTRIBUTION d1 ON d1.id_oeuvre = o.id_oeuvre
	JOIN DISTRIBUTION d2 ON d2.id_oeuvre = o.id_oeuvre
	JOIN PERSONNE p1 ON p1.id_personne = d1.id_personne
	JOIN PERSONNE p2 ON p2.id_personne = d2.id_personne
	WHERE LOWER(p1.nom_complet) = LOWER(:'personne1')
		AND LOWER(p2.nom_complet) = LOWER(:'personne2')
	ORDER BY o.titre_principal;

\else

	SELECT :'choix' = '2' AS recherche_personnes \gset

	\if :recherche_personnes

		\prompt 'Titre du premier film : ' film1
		\prompt 'Titre du deuxième film : ' film2

		SELECT DISTINCT p.nom_complet AS Personnes_en_commun
		FROM PERSONNE p
		JOIN DISTRIBUTION d1 ON d1.id_personne = p.id_personne
		JOIN DISTRIBUTION d2 ON d2.id_personne = p.id_personne
		JOIN OEUVRE o1 ON o1.id_oeuvre = d1.id_oeuvre
		JOIN OEUVRE o2 ON o2.id_oeuvre = d2.id_oeuvre
		WHERE LOWER(o1.titre_principal) = LOWER(:'film1')
			AND LOWER(o2.titre_principal) = LOWER(:'film2')
		ORDER BY p.nom_complet;

	\else
		\echo 'Choix invalide.'
	
	\endif

\endif

