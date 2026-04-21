<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php JHTML::_('behavior.tooltip'); ?>

<?php
	
	JToolBarHelper::title( JText::_( 'User Account Request' )  , 'user.png' );
	
	JToolBarHelper::custom('sendAcctRequest','','','Send Request', false);
	JToolBarHelper::cancel();
	
	$cparams = JComponentHelper::getParams ('com_media');
?>

<?php
	// clean item data
	JFilterOutput::objectHTMLSafe( $this->user, ENT_QUOTES, '' );
	
	if ($this->user->get('lastvisitDate') == "0000-00-00 00:00:00") {
		$lvisit = JText::_( 'Never' );
		} else {
		$lvisit	= JHTML::_('date', $this->user->get('lastvisitDate'), '%Y-%m-%d %H:%M:%S');
	}
?>
<script language="javascript" type="text/javascript">
	function submitbutton(pressbutton) {
		var form = document.adminForm;
		if (pressbutton == 'cancel') {
			submitform( pressbutton );
			return;
		}
		var r = new RegExp("[\<|\>|\"|\'|\%|\;|\(|\)|\&]", "i");
		var regex= /^[a-zA-Z0-9._-]+@([a-zA-Z0-9.-]+\.)+[a-zA-Z0-9.-]{2,4}$/;
		
		// do field validation
		var isValid = true;
		var bodyMsg = '';
		
		if (trim(form.first_name.value) == "") {
			bodyMsg = bodyMsg + '<?php echo JText::_( 'You must provide a first name.', true ); ?>\n';
			isValid = false;
		} 
		
		if (form.last_name.value == "") {
			bodyMsg = bodyMsg + '<?php echo JText::_( 'You must provide a last name.', true ); ?>\n';
			isValid = false;
		}
		
		if (trim(form.email.value) == "") {
			bodyMsg = bodyMsg + '<?php echo JText::_( 'You must provide an email address.', true ); ?>\n';
			isValid = false;
		} 
		
		if (!regex.test(form.email.value) ) {
			bodyMsg = bodyMsg + '<?php echo JText::_( 'Invalid Email Address Format', true ); ?>\n';
			isValid = false;
		} 
		
		if(isValid) {
			submitform( pressbutton );
		} else {
			alert(bodyMsg);
		}
	}
	
</script>
<style type="text/css">
	input[type="text"],
	input[type="password"], 
	textarea{
	width:500px;
	}
</style>
<form action="index.php" method="post" name="adminForm" autocomplete="off">
	<div class="col width-70">
		<fieldset class="adminform">
			<legend><?php echo JText::_( 'User Account Request' ); ?></legend>
			<table class="admintable" cellspacing="1">
				<tr>
					<td width="150" class="key"><label for="first_name"><?php echo JText::_( 'First Name' ); ?> * </label></td>
					<td><input type="text" name="first_name" id="first_name" class="inputbox" size="40" value="" /></td>
				</tr>
				<tr>
					<td class="key"><label for="last_name"><?php echo JText::_( 'Last Name' ); ?> * </label></td>
					<td><input type="text" name="last_name" id="last_name" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
				<tr>
					<td class="key"><label for="email"><?php echo JText::_( 'Email' ); ?> *</label></td>
					<td><input class="inputbox" type="text" name="email" id="email" size="40" value="" /></td>
				</tr>
				<tr>
					<td class="key"><label for="job_title"><?php echo JText::_( 'Job Title' ); ?></label></td>
					<td><input type="text" name="job_title" id="job_title" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
				<tr>
					<td class="key"><label for="company_name"><?php echo JText::_( 'Company Name' ); ?></label></td>
					<td><input type="text" name="company_name" id="company_name" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
				<tr>
					<td class="key"><label for="website"><?php echo JText::_( 'Website URL' ); ?></label></td>
					<td><input type="text" name="website" id="website" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
				<tr>
					<td class="key"><label for="address"><?php echo JText::_( 'Address' ); ?></label></td>
					<td><textarea name="address" id="address" autocomplete="off" ></textarea></td>
				</tr>
				<tr>
					<td class="key"><label for="city"><?php echo JText::_( 'City' ); ?></label></td>
					<td><input type="text" name="city" id="city" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
				<tr>
					<td class="key"><label for="state"><?php echo JText::_( 'State' ); ?></label></td>
					<td><input type="text" name="state" id="state" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
				<tr>
					<td class="key"><label for="postalcode"><?php echo JText::_( 'Postal Code' ); ?></label></td>
					<td><input type="text" name="postalcode" id="postalcode" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
				<tr>
					<td class="key"><label for="country"><?php echo JText::_( 'Country' ); ?></label></td>
					<td><input type="text" name="country" id="country" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
				<tr>
					<td class="key"><label for="phone"><?php echo JText::_( 'Phone' ); ?></label></td>
					<td><input type="text" name="phone" id="phone" class="inputbox" size="40" value="" autocomplete="off" /></td>
				</tr>
			</table>
		</fieldset>
	</div>
	<div class="clr"></div>

	<input type="hidden" name="option" value="com_users" />
	<input type="hidden" name="task" value="" />
	<input type="hidden" name="section" value="" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
