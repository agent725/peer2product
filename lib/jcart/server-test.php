<?php

// jCart v1.3
// http://conceptlogic.com/jcart/

session_start();

/**
 * Render one server-test result as a styled list item.
 */
function jcart_status_item(string $status, string $label, string $message): string {
	return "<li class='$status'><strong>$label</strong> $message</li>\n";
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />

		<title>P2P Webshop Server Test</title>

		<style type="text/css">
			.success { color:green; }
			.error { color:red; }
		</style>

	</head>
	<body>

		<h2>P2P Webshop Server Test</h2>

<?php

echo "<h3>Required settings</h3>\n";
echo "<ul>";

$phpVersion = phpversion();
$class = 'error';
if ($phpVersion >= 5.2) {
	$class = 'success';
}
echo jcart_status_item($class, 'PHP version:', 'Requires version 5.2 or newer, this server is using version ' . $phpVersion);

echo jcart_status_item('success', 'Session support:', 'Enabled');
echo "</ul>";

echo "<h3>Recommended settings</h3>\n";
echo "<ul>";

$registerGlobals = ini_get('register_globals');
echo $registerGlobals
	? jcart_status_item('error', 'Register globals:', 'On')
	: jcart_status_item('success', 'Register globals:', 'Off');

$errorReporting = ini_get('error_reporting');
echo $errorReporting
	? jcart_status_item('error', 'Display errors:', 'On')
	: jcart_status_item('success', 'Display errors:', 'Off');
echo "</ul>";

?>

	</body>
</html>
