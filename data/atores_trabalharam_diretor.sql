SELECT 
    ar.nome,
    fi.idFilme
FROM
    hollyood.ator AS ar
INNER JOIN
    hollyood.participa AS pa ON pa.Ator_idAtor = ar.idAtor
INNER JOIN
	hollyood.filme AS fi ON fi.idFilme = pa.Filme_idFilme
WHERE
	fi.idFilme IN (SELECT Filme_idFilme FROM hollyood.dirige WHERE Ator_idAtor = (SELECT idAtor FROM hollyood.ator WHERE ator.nome = 'Spielberg'))
	
