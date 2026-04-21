<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	if(!empty($this->item->id))
		JToolBarHelper::title( JText::_( 'Edit Groups : '). $this->item->name, 'user.png' );
	else
		JToolBarHelper::title( JText::_( 'Add Groups'), 'user.png' );
		
	JToolBarHelper::save();
	
	if(!empty($this->item->id))
		JToolBarHelper::apply();
	
	if(!empty($this->item->id)) {
		// for existing items the button is renamed `close`
		JToolBarHelper::cancel( 'cancel', 'Close' );
	} else {
		JToolBarHelper::cancel();
	}
	
?>
<script type="text/javascript">
function addUserManager(value) {
	var tmp = value.split("|"); 
	
	var uid = tmp[0];
	var username = tmp[1];
	
	if(!uid) return;
	
	// if user id already selected, alert it
	var valueexist = $('value-user-manager-' + uid);
	if(valueexist) {
		alert('This user has been in the list');
		return;
	}
	txthtml = '';
	txthtml = txthtml + username + '&nbsp;&nbsp;&nbsp;<a href="javascript:removeUserManager('+uid+')">Remove</a>';
	txthtml = txthtml + '<input type="hidden" id="value-user-manager-'+uid+'" name="usersmanager[]" value="'+uid+'" />';
	
	var myAnchor = new Element('div', {				   
		id : 'auser-manager-'+uid
	}).setHTML(txthtml).inject($('ajax-user-manager'));
	
	$('user_temp_id').setProperty('value','');
	
}
function removeUserManager(id) {
	$('auser-manager-'+id).remove();
}



function addUserComboBox() {
	
	var orig = document.getElementById('user_temp_id');
	var ob = document.getElementById('tmp_usersmanager');
	
	while (orig.selectedIndex != -1) { 
	
		var value = orig.options[orig.selectedIndex].value; // user id
		var strtext = orig.options[orig.selectedIndex].text;
		
		orig.options[orig.selectedIndex].remove();
		
		// add to user manager list
		var optelement = new Element('option', {'value': value}).setHTML(strtext);
		optelement.inject(ob);
		
		// add hidden for saving purpose into systems
		var inputelement = new Element('input', 
								{
									'value': value,
									'type' : 'hidden',
									'id' : 'current-user-manager-'+value,
									'name' : 'usersmanager[]'
								}).setHTML(strtext);
		
		inputelement.inject($('current-user-grouping-now'));
		
	}
}

function removeUserComboBox() {
	var ob = document.getElementById('tmp_usersmanager');
	var orig = document.getElementById('user_temp_id');
	
	arSelected = new Array();
	while (ob.selectedIndex != -1) { 
	
		var value = ob.options[ob.selectedIndex].value;
		var strtext = ob.options[ob.selectedIndex].text;
		
		ob.options[ob.selectedIndex].remove();
		$('current-user-manager-'+ value).remove();
		
		// add to user manager list
		var optelement = new Element('option', {'value': value}).setHTML(strtext);
		optelement.inject(orig);
	}
	
}
</script>
<style type="text/css">
span.red{color:red;}
</style>

<form action="index.php" method="post" name="adminForm">
<div class="col width-70">
	<fieldset class="adminform">
    <?php if(!empty($this->item->id)) : ?>
	<legend><?php echo JText::_( 'Group : '). $this->item->name ?></legend>
    <?php else : ?>
    <legend><?php echo JText::_( 'Add Groups') ?></legend>
    <?php endif; ?>
    <div><span class="red">* Mandatory Fields</span></div>
	<table class="admintable">
		<tr>
			<td width="200px" class="key">
				<label for="title">
					<?php echo JText::_( 'Group Name' ); ?>&nbsp;<span class="red">*</span>:
				</label>
			</td>
			<td>
				<input class="inputbox" type="text" name="name" id="title" size="60" value="<?php echo $this->item->name ?>" />
			</td>
		</tr>
        <tr>
			<td width="200px" class="key">
				<label for="title">
					<?php echo JText::_( 'Access' ); ?>:
				</label>
			</td>
			<td>
				<input type="radio" name="accesslvl" value="r" <?php echo (($this->item->access == 'r')?'checked="checked"':'') ?> <?php echo (!empty($this->item->id))?'':' checked="checked" ' ?> />Read Only
                <input type="radio" name="accesslvl" value="r,w" <?php echo (($this->item->access == 'r,w')?'checked="checked"':'') ?> />Read and Write
			</td>
		</tr>
        <tr>
			<td width="200px" class="key" valign="top">
				<label for="title">
					<?php echo JText::_( 'Country Manager' ); ?>&nbsp;<span class="red">*</span>:
				</label>
			</td>
			<td>
				<?php echo $this->country_manager; ?>
			</td>
		</tr>
        <tr>
			<td width="200px" class="key" valign="top">
				<label for="title">
					<?php echo JText::_( 'Distributor' ); ?>&nbsp;<span class="red">*</span>:
				</label>
			</td>
			<td>
				<?php echo $this->distributor_manager; ?>
			</td>
		</tr>
        <tr>
			<td width="200px" class="key" valign="top">
				<label for="title">
					<?php echo JText::_( 'Users' ); ?>:
				</label>
			</td>
			<td>
				<?php /*<?php echo $this->user_manager; ?><br />
                <div id="ajax-user-manager" style="margin-top:15px;">
                	<?php echo $this->current_user; ?>
                </div>
				*/ ?>
                <div style="float:left;"><?php echo $this->user_manager ?></div>
                <div style="float:left;margin:10px;">
                	<input type="button" onclick="javascript:addUserComboBox()" value=">>" /><br /><br />
                    <input type="button" onclick="javascript:removeUserComboBox()" value="<<" /><br /><br />
                </div>
                <div id="current-user-grouping-now" style="float:left;"><?php echo $this->current_user ?></div>
                <div style="clear:both"></div>
			</td>
		</tr>
	</table>
	</fieldset>
</div>
<div class="clr"></div>
	<input type="hidden" name="task" value="" />
    <input type="hidden" name="view" value="grouping" />
    <input type="hidden" name="cid" value="<?php echo $this->item->id ?>" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
