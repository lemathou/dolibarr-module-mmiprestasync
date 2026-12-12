-- Statuts de commande PrestaShop synchronisés (doli-presta-sync), lus par l'extrafield de commande `p_state`
-- (sellist ps_order_state:name:id_order_state). La synchro remplit la table ; le module la crée à l'activation
-- pour qu'une instance où la synchro n'a jamais tourné n'ait pas une erreur SQL sur chaque fiche commande (RM4094).
-- IF NOT EXISTS : une table déjà remplie par la synchro n'est pas touchée.
CREATE TABLE IF NOT EXISTS `llx_ps_order_state` (
  `id_order_state` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `statut` int(10) DEFAULT NULL,
  PRIMARY KEY (`id_order_state`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
