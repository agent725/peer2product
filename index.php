<?php
  include('lib/init.php');

  // When serving a payment-gateway request (query param or Pay button),
  // return only the shop body — no surrounding HTML chrome.
  $isGatewayRequest = isset($_GET['q']) || (isset($_POST['next']) && $_POST['next'] === 'Pay');

  // Include a layout part from the active theme, falling back to the built-in ui/ copy.
  function include_theme_part($name) {
    global $SET, $DEF;
    $path = $SET['data/'] . $SET['them/'] . $SET['shoptheme'] . '/' . $name;
    include (file_exists($path) ? $path : 'ui/' . $name);
  }

  if ($isGatewayRequest) {
    include('lib/main.php');
  } else {
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
  <?php include_theme_part('header.htm'); ?>
  <body>
    <div id="peer2product">
      <div class="row">
        <div class="col-xs-12" id='shopbanner'>
          <a href="<?= $SITE; ?>"><img class='img-responsive' src="<?php echo ($SET['shopmainlogo'] ? $SET['data/'] . $SET['shopmainlogo'] : $DEF['shopmainlogo']); ?>"/></a>
        </div>
      </div>
      <div class="row">
        <?php include_theme_part('navbar.htm'); ?>
      </div>
      <?php include('lib/main.php'); ?>
    </div>
  </div>
  <?php }
  include_theme_part('footer.htm'); ?>
</div>
  </body>
</html>
