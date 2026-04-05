USE `millonesdeojos_qa`;

DELIMITER $$

DROP PROCEDURE IF EXISTS usp_categoria_list$$
CREATE PROCEDURE usp_categoria_list()
BEGIN
  SELECT
    idTag AS id,
    CAST(CONVERT(Nombre USING utf8mb4) AS CHAR(255) CHARACTER SET utf8mb4) AS descripcionCategoria,
    COALESCE(Icono, 'folder') AS iconoCategoria,
    COALESCE(Color, 'gray') AS colorCategoria
  FROM uvw_tag
  ORDER BY descripcionCategoria;
END$$

DROP PROCEDURE IF EXISTS usp_tema_list$$
CREATE PROCEDURE usp_tema_list()
BEGIN
  SELECT
    idTag AS idTema,
    CAST(CONVERT(Nombre USING utf8mb4) AS CHAR(255) CHARACTER SET utf8mb4) AS descripcionTema,
    idTag AS idCategoria,
    CAST(CONVERT(Nombre USING utf8mb4) AS CHAR(255) CHARACTER SET utf8mb4) AS descripcionCategoria
  FROM uvw_tag
  ORDER BY descripcionTema;
END$$

DROP PROCEDURE IF EXISTS usp_tema_by_categoria$$
CREATE PROCEDURE usp_tema_by_categoria(IN p_idCategoria INT)
BEGIN
  SELECT
    idTag AS idTema,
    CAST(CONVERT(Nombre USING utf8mb4) AS CHAR(255) CHARACTER SET utf8mb4) AS descripcionTema,
    idTag AS idCategoria,
    CAST(CONVERT(Nombre USING utf8mb4) AS CHAR(255) CHARACTER SET utf8mb4) AS descripcionCategoria
  FROM uvw_tag
  WHERE idTag = p_idCategoria;
END$$

DROP PROCEDURE IF EXISTS usp_proyectos_by_categoria$$
CREATE PROCEDURE usp_proyectos_by_categoria(IN p_idCategoria INT)
BEGIN
  SELECT
    l.idLey AS idProyecto,
    COALESCE(NULLIF(l.NombrePopular, ''), l.NombreOficial, CONCAT('Ley ', l.Numero)) AS tituloProyecto,
    COALESCE(NULLIF(l.LeyFacil, ''), l.NombreOficial, l.NombrePopular, '') AS descripcionProyecto,
    lt.idTag AS idTema
  FROM uvw_ley l
  INNER JOIN ley_tag lt ON lt.idLey = l.idLey
  WHERE lt.idTag = p_idCategoria
  ORDER BY l.idLey DESC;
END$$

DROP PROCEDURE IF EXISTS usp_proyectos_by_tema$$
CREATE PROCEDURE usp_proyectos_by_tema(IN p_idTema INT)
BEGIN
  CALL usp_proyectos_by_categoria(p_idTema);
END$$

DROP PROCEDURE IF EXISTS usp_politico_start_with$$
CREATE PROCEDURE usp_politico_start_with(IN p_start_with VARCHAR(255))
BEGIN
  SELECT
    idPolitico,
    NombresPolitico AS nombresPolitico,
    ApellidosPolitico AS apellidosPolitico,
    Imagen AS imagenPolitico,
    idPartidoPoliticoOrigen AS idPartido,
    NombrePartidoPoliticoOrigen AS nombrePartido,
    NULL AS colorPartido
  FROM uvw_politico_partido
  WHERE ApellidosPolitico LIKE CONCAT(p_start_with, '%')
  ORDER BY ApellidosPolitico
  LIMIT 25;
END$$

DROP PROCEDURE IF EXISTS usp_afinidad_select$$
CREATE PROCEDURE usp_afinidad_select(IN p_idUsuario INT)
BEGIN
  SELECT
    p.idPolitico AS idPolitico,
    p.NombresPolitico AS nombresPolitico,
    p.ApellidosPolitico AS apellidosPolitico,
    p.Imagen AS imagenPolitico,
    p.idPartidoPoliticoOrigen AS idPartido,
    p.NombrePartidoPoliticoOrigen AS nombrePartido,
    NULL AS colorPartido,
    COALESCE(
      (
        SUM(CASE WHEN pv.Voto = uv.voto THEN 1 ELSE 0 END)
        / NULLIF(COUNT(pv.idPoliticoVoto), 0)
      ) * 100,
      0
    ) AS afinidad
  FROM uvw_politico_partido p
  LEFT JOIN uvw_politicovoto pv ON pv.idPolitico = p.idPolitico
  LEFT JOIN usuariovoto uv ON uv.idLey = pv.idLey AND uv.idUsuario = p_idUsuario
  GROUP BY
    p.idPolitico,
    p.NombresPolitico,
    p.ApellidosPolitico,
    p.Imagen,
    p.idPartidoPoliticoOrigen,
    p.NombrePartidoPoliticoOrigen
  ORDER BY afinidad DESC;
END$$

DROP PROCEDURE IF EXISTS usp_voto_insert$$
CREATE PROCEDURE usp_voto_insert(IN p_idUsuario INT, IN p_idProyecto INT, IN p_voto BOOL)
BEGIN
  DECLARE v_voto VARCHAR(20);
  SET v_voto = IF(p_voto = 1, 'Afi', 'Neg');
  CALL usp_usuariovoto_insert(p_idProyecto, p_idUsuario, v_voto);
END$$

DELIMITER ;
