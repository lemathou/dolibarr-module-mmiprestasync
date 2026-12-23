# CHANGELOG MMIPRESTASYNC FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## 1.0

Initial version

## 1.0.1

Use new helper classes in module MMICommon : mmi_prices::price_format & co.

## 1.1.0

New customer (thirdparty) extrafields for synchronisation with Prestashop :
* newsletter <=> p_newsletter
* optin <=> p_optin

## Non publié — branche `4003-onglets-setup` (2026-12)

- Page de configuration en onglets : Connexion, Synchronisation (RM4003, moteur d'onglets de mmicommon RM4001). Aucun paramètre ajouté ni retiré ; les constantes créées à l'activation sont inchangées. Avec un mmicommon antérieur, la page reste affichée à plat. Trois séparateurs de section ajoutés (Connexion à PrestaShop, Objets synchronisés, Spécifique) : ils ne créent aucune constante.
