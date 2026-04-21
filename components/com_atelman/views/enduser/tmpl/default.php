<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  
	JHTML::_('behavior.tooltip');  
	//JHTML::_('behavior.formvalidation');
	//JHTML::_('behavior.calendar');
?>

<form action="index.php?option=com_atelman&task=checkEndUserEmail" method="post" name="login" id="form-login" style="clear: both;">
	<div id="login-wrapper">
		<input name="username" id="modlgn_email" type="text" placeholder="Email ID" class="inputbox required" size="30" style="width:170px;" />
		<input name="code" id="modlgn_password" type="password" placeholder="Password" class="inputbox required" size="30" style="width:170px;" />
		<span class="button" onclick="login.submit();">
			<?php echo JText::_( 'Enter' ); ?>
		</span>
		<div class="clr"></div>
		<br /><br />
		<a class="button" href="<?php echo JRoute::_('index.php?option=com_atelman&task=insertEndUserDetail')?>" style="width:200px;">Create Account</a>
	</div>

	<div class="clr"></div>
	<input type="submit" style="border: 0; padding: 0; margin: 0; width: 0px; height: 0px;" value="<?php echo JText::_( 'Submit' ); ?>" />
	<input type="hidden" name="option" value="com_atelman" />
	<input type="hidden" name="task" value="checkEndUserLogin" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>