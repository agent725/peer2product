<?php

// jCart v1.3
// http://conceptlogic.com/jcart/

// This file is called when any button on the checkout page (PayPal checkout, update, or empty) is clicked

// Include jcart before session start
include_once('jcart.php');

$config = $jcart->config;

// Build and send a Location redirect to the given path using the request protocol
$redirect = function ($path) {
	$protocol = !empty($_SERVER['HTTPS']) ? 'https://' : 'http://';
	header('Location: ' . $protocol . $_SERVER['HTTP_HOST'] . $path);
	exit;
};

// The update and empty buttons are displayed when javascript is disabled 
// Re-display the cart if the visitor has clicked either button
if (isset($_POST['jcartUpdateCart']) || isset($_POST['jcartEmpty'])) {

	// Update the cart
	if (isset($_POST['jcartUpdateCart']) && $_POST['jcartUpdateCart']) {
		if ($jcart->update_cart() !== true)	{
			$_SESSION['quantityError'] = true;
		}
	}

	// Empty the cart
	if (isset($_POST['jcartEmpty']) && $_POST['jcartEmpty']) {
		$jcart->empty_cart();
	}

	// Redirect back to the checkout page
	$redirect($config['checkoutPath']);
}

?>
