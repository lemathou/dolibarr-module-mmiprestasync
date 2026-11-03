<?php

// Parametres du module. Source unique pour le setup et l'activation.
$arrayofparameters = array(
	// Connexion
	'MMIPRESTASYNC_PS_URL'=>array('css'=>'minwidth500', 'enabled'=>1),
	'MMIPRESTASYNC_WS_SYNC_URL'=>array('css'=>'minwidth500', 'enabled'=>1),
	'MMIPRESTASYNC_WS_SYNC_PASS'=>array('type'=>'securekey', 'css'=>'minwidth500', 'enabled'=>1),

	// Config
	'MMIPRESTASYNC_SYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),

	// Synchro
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
	'MMIPRESTASYNC_FIELD_KIT_UNSYNC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
);
