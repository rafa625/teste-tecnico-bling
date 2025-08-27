SELECT 
    ar.nome
FROM
    hollyood.ator AS ar
INNER JOIN
    hollyood.participa AS pa ON pa.Ator_idAtor = ar.idAtor
INNER JOIN
	hollyood.filme AS fi ON fi.idFilme = pa.Filme_idFilme
WHERE
	fi.titulo = 'Velozes e Furiosos 7'