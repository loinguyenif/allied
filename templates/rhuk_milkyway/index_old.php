<?php
/**
 * @copyright	Copyright (C) 2005 - 2010 Open Source Matters. All rights reserved.
 * @license		GNU/GPL, see LICENSE.php
 * Joomla! is free software. This version may have been modified pursuant
 * to the GNU General Public License, and as distributed it includes or
 * is derivative of works licensed under the GNU General Public License or
 * other free or open source software licenses.
 * See COPYRIGHT.php for copyright notices and details.
 */

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $this->language; ?>" lang="<?php echo $this->language; ?>" >
<head>
<jdoc:include type="head" />

<link rel="stylesheet" href="<?php echo $this->baseurl ?>/templates/<?php echo $this->template ?>/css/template.css" type="text/css" />
<!--[if lte IE 6]>
<link href="<?php echo $this->baseurl ?>/templates/<?php echo $this->template ?>/css/ieonly.css" rel="stylesheet" type="text/css" />
<![endif]-->

<script src="<?php echo $this->baseurl ?>/templates/<?php echo $this->template ?>/js/jquery-1.10.1.js" type="text/javascript"></script>
<script src="<?php echo $this->baseurl ?>/templates/<?php echo $this->template ?>/js/jquery.placeholder.min.js" type="text/javascript"></script>
<script type="text/javascript">
	jQuery.noConflict();
	jQuery( document ).ready(function() {
		
	});
</script>
</head>
<body>
<div id="allied-telesis-front">
	<div id="wrapper">
		<div class="top-header">
			<div id="logo"></div>
      <div id="topmenu"><jdoc:include type="modules" name="mainmenu" /></div>
			<div class="clear"></div>
    </div>    
		<jdoc:include type="message" />
        
        <jdoc:include type="component" />
            
			<?php /*<div id="search">
				<jdoc:include type="modules" name="user4" />
			</div>
			*/ ?>
			

		<div id="footer">
        	Allied Telesis  &#169; <?php echo date("Y"); ?>
		</div>
	</div>
</div>
<jdoc:include type="modules" name="debug" />
</body>
</html>
