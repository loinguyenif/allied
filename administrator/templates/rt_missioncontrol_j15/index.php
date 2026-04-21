<?php

/**
 * @version � 1.5.3 July 9, 2011
 * @author � �RocketTheme http://www.rockettheme.com
 * @copyright Copyright (C) 2007 - 2011 RocketTheme, LLC
 * @license � http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 only
 */
// no direct access
defined('_JEXEC') or die('Restricted index access');
error_reporting(E_ERROR | E_PARSE);
error_reporting(0);
// load and init the MissioControl Class
require_once('lib/missioncontrol.class.php');

global $mctrl;
$mctrl = &MissionControl::getInstance();
$mctrl->processAjax();
$mctrl->initRenderer();
$mctrl->addStyle("core.css");
$mctrl->addStyle("menu.css");
$mctrl->addStyle("colors.css.php");
$mctrl->addScript('MC.js');
$mctrl->addOverrideStyles();

$user = &JFactory::getUser();
//<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $mctrl->language; ?>" lang="<?php echo $mctrl->language; ?>" dir="<?php echo $mctrl->direction; ?>">

<head>
	<meta http-equiv="X-UA-Compatible" content="IE=Edge">
	<jdoc:include type="head" />
</head>

<body id="mc-standard" class="<?php $mctrl->displayBodyTags(); ?>">
	<div id="mc-frame">
		<div id="mc-header">
			<div class="mc-wrapper">
				<div id="mc-status">
					<?php $mctrl->displayStatus(); ?>
				</div>
				<div id="mc-logo">
					<?php $mctrl->displayLogo(); ?>
					<h1>
						<?php echo ($user->gid == 24 || $user->gid == 23) ? $mctrl->params->get('adminTitle') : JText::_('Administrator'); ?>
					</h1>
				</div>
				<div id="mc-nav">
					<?php $mctrl->displayMenu(); ?>
				</div>
				<div id="mc-userinfo">
					<?php $mctrl->displayUserInfo(); ?>
				</div>
				<div class="clr"></div>
			</div>
		</div>
		<div id="mc-body">
			<div class="mc-wrapper">
				<jdoc:include type="message" />
				<div id="mc-title">
					<?php $mctrl->displayTitle(); ?>
					<?php //$mctrl->displayHelpButton(); 
					?>
					<?php $mctrl->displayToolbar(); ?>
					<div class="clr"></div>
				</div>
				<div id="mc-submenu">
					<?php $mctrl->displaySubMenu(); ?>
				</div>


				<?php if ($option == 'com_cpanel') : ?>
					<div id="mc-sidebar">
						<jdoc:include type="modules" name="sidebar" style="sidebar" />
					</div>
					<div id="mc-cpanel">
						<?php $mctrl->displayDashText(); ?>

						<?php if ($user->gid == 25) : ?>
							<jdoc:include type="modules" name="dashboard" style="standard" />
						<?php endif; ?>

						<?php if ($user->gid == 24 || $user->gid == 23) : ?>
							<jdoc:include type="modules" name="ddashboard" style="standard" />
						<?php endif; ?>

						<?php if ($user->gid == 31) : // store 
						?>
							<jdoc:include type="modules" name="dashboard-store" style="standard" />
						<?php endif; ?>

						<?php if ($user->gid == 32) : // logistics 
						?>
							<jdoc:include type="modules" name="dashboard-logistics" style="standard" />
						<?php endif; ?>

						<?php if ($user->gid == 33) : // management 
						?>
							<jdoc:include type="modules" name="dashboard-management" style="standard" />
						<?php endif; ?>

						<?php if ($user->gid == 34) : // supervisor 
						?>
							<jdoc:include type="modules" name="dashboard-supervisor" style="standard" />
						<?php endif; ?>

						<?php if ($user->gid == 35) : // finance 
						?>
							<jdoc:include type="modules" name="dashboard-finance" style="standard" />
						<?php endif; ?>

					<?php endif; ?>

					<div id="mc-component">
						<jdoc:include type="component" />
					</div>
					<?php if ($option == 'com_cpanel') : ?>
					</div>
				<?php endif; ?>
				<div class="clr"></div>
			</div>
		</div>
		<div id="mc-footer">
			<div class="mc-wrapper">
				<p class="copyright">
					Allied Telesis <?php echo date("Y") ?>
					<?php /*<span class="mc-footer-logo"></span>
						<a href="http://www.joomla.org" target="_blank">Joomla!</a>
						<?php echo JText::_('ISFREESOFTWARE') ?> - Joomla! <?php echo  JText::_('Version') ?> <?php echo  JVERSION; ?><br />
						<?php echo JText::_('MISSION_CONTROL_FOOTER') ?> (MC Version <?php echo CURRENT_VERSION; ?>)
						*/ ?>
				</p>
			</div>
		</div>
		<div id="mc-message">

		</div>
	</div>
</body>

</html>