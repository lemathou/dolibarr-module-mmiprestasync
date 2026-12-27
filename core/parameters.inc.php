<?php

// Onglets de la page de configuration (RM4003, moteur mmicommon RM4001). Chaque séparateur
// nomme son onglet ('tab') ; les paramètres qui le suivent en héritent. Un mmicommon sans
// gestion des onglets ignore ces clés et affiche la page à plat.
$arrayofparametertabs = array(
	'connection'=>array('label'=>'MMIPrestaSyncTabConnection'),
	'sync'=>array('label'=>'MMIPrestaSyncTabSync'),
);

// Parametres du module. Source unique pour le setup et l'activation.
$arrayofparameters = array(
	'MMI_PRESTASYNC_ADDRESS2'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>1),
	// Connexion
	'MMIPRESTASYNC_SEP_CONNECTION'=>array('type'=>'separator', 'enabled'=>1, 'tab'=>'connection'),
	'MMIPRESTASYNC_PS_URL'=>array('css'=>'minwidth500', 'enabled'=>1),
	'MMIPRESTASYNC_WS_SYNC_URL'=>array('css'=>'minwidth500', 'enabled'=>1),
	'MMIPRESTASYNC_WS_SYNC_PASS'=>array('type'=>'securekey', 'css'=>'minwidth500', 'enabled'=>1),

	// Config
	'MMIPRESTASYNC_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),

	// Synchro
	'MMIPRESTASYNC_SEP_SYNC'=>array('type'=>'separator', 'enabled'=>1, 'tab'=>'sync'),
	'MMIPRESTASYNC_CUSTOMER_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_SUPPLIER_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_ADDRESS_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_PRODUCT_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_PRODUCT_LOT_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_SUPPLIER_PRICE_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_STOCK_SYNC'=>array('type'=>'string', 'enabled'=>1),
	'MMIPRESTASYNC_ENTREPOT_IDS'=>array('type'=>'string', 'enabled'=>1),
	'MMIPRESTASYNC_ORDER_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_ORDER_DETAIL_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_INVOICE_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_PAYMENT_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_SHIPPING_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMIPRESTASYNC_COSTPRICE_UPDATE'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),

	// Spec
	'MMIPRESTASYNC_SEP_SPEC'=>array('type'=>'separator', 'enabled'=>1, 'tab'=>'sync'),
	'MMIPRESTASYNC_FIELD_KIT_UNSYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
);
