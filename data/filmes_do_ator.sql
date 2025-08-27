SELECT 
    fi.titulo,
    COUNT(pa.Filme_idFilme)
FROM
    hollyood.ator AS ar
INNER JOIN
    hollyood.participa AS pa ON pa.Ator_idAtor = ar.idAtor
INNER JOIN
	hollyood.filme AS fi ON fi.idFilme = pa.Filme_idFilme
WHERE
	fi.ano = 2015
GROUP BY
	fi.titulo