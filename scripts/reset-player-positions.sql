-- Antes de importar: pare o servidor e faça um backup do banco.
-- Troque town_id=1 pelo ID de uma cidade existente no mapa.
-- Coordenadas 0,0,0 fazem o servidor usar o templo da cidade no próximo login.
UPDATE `players`
SET `town_id` = 1, `posx` = 0, `posy` = 0, `posz` = 0
WHERE `world_id` = 0 AND `deleted` = 0;
