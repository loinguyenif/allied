<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  
	JHTML::_('behavior.tooltip');  
	JHTML::_('behavior.formvalidation');
	
	$documents = JFactory::getDocument();
	$documents->addScript('../media/system/js/jquery-1.10.1.js');
	$documents->addScript('../media/system/js/jquery-noconflict.js');
	
	$user = JFactory::getUser();
?>

<?php
	
	JToolBarHelper::title( JText::_( 'RMA Request Form'), 'user.png' );
	
	//JToolBarHelper::custom( 'submitrma','','', 'Submit', false );
	
	if ($this->layout == 'edit') {
		// for existing items the button is renamed `close`
		JToolBarHelper::cancel( 'cancel', 'Close' );
		} else {
		JToolBarHelper::cancel();
	}
	
?>
<style type="text/css">
	input[type="text"],textarea{width:400px;}
	.serial_no_listing{background-color: #FFFFFF;border: 1px solid #333333;height: 150px;overflow-x: hidden;overflow-y: scroll;position: absolute;z-index: 200;}
	.serial_no_listing a{display:block;padding:0 10px;}
</style>
<script type="text/javascript">
	
	function resetProductNo(id) {
		$('product_complete_'+id).setHTML('N/A');
		$('product_id_'+id).setProperty('value','');
	}
	
	function print_popup() {
		
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		
		var purl = 'index.php?option=com_atelman&task=ajax&r=' + unixtime_ms;	
		
		var data = jQuery('#RMARequestFormAdminForm').serialize();
		
		jQuery.ajax({
			url: purl,
			type : "POST",
			cache: false,
			data : {
				section : "submitRMAPrint", 
				jdata : data
			}	
			}).done(function( data ) {
			var win = window.open('', 'name'+unixtime_ms,'height=500,width=500,scrollbars=yes,menubar=yes');
			win.document.write(data);
			setTimeout(function(){win.print();}, 500);
			if (window.focus) {win.focus();}
		});
		
		return false;
		
	}	
	
	function loadCustomer(customer_id) {
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		
		var url = 'index.php?option=com_atelman&task=ajax&r=' + unixtime_ms;	
		
		var req = new Ajax(url, {
			data		: 	
			{
				'section' 		: 	'loadCompany',
				'customer_id' :		customer_id
			},
			method		: "post",
			onSuccess	: function(data) {
				
				var obj1 		= 	Json.evaluate(data);
				var data		=	obj1.data;
				
				if(data) {			
					$('fullname').setProperty('value', data.company_name);
				}
				
			},
			evalScripts : true
		}).request();		
	}
	
	/*
		Search Serial No, Every Serial No has Product ID
	*/
	
	function searchSerialNo(value, id) {
		
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		
		$('serial_no_list_'+id).setStyle('display','none');
		
		var url = 'index.php?option=com_atelman&task=ajax&r=' + unixtime_ms;	
		
		var req = new Ajax(url, {
			data		: 	
			{
				'section' 		: 	'getSerialNo',
				'row_id'		:	id,
				'keyword'		:	value
			},
			method		: "post",
			onSuccess	: function(data) {
				
				var obj1 		= 	Json.evaluate(data);
				var status		=	obj1.status;
				var data		=	obj1.data;
				
				if(status) { // true, load the data in
					$('serial_no_list_'+id).setHTML(data);
					$('serial_no_list_'+id).setStyle('display','block');
					
					/* i need to load this model id */
					
					} else {
					$('serial_no_list_'+id).setHTML('');
				}
				
			},
			evalScripts : true
		}).request();		
	}
	
	function chooseSerialNo(id, strText, product_id, product_name, product_no,warranty_status, invoice_no, so_no,po_no,ship_date,expiry_date, warranty_id, warranty_customer_id, previous_rma_number) {
		
		$('search_serial_no_'+id).setStyle('display','none');
		$('search_serial_no_reset_' + id).setStyle('display','');
		$('serial_no_'+id).setProperty('value',strText);
		$('serial_no_'+id).removeClass('invalid');
		
		$('serial_no_complete_'+id).setHTML(strText);
		$('serial_no_list_'+id).setStyle('display','none');
		$('serial_no_list_'+id).setHTML('');
		
		$('product_id_'+id).setProperty('value',product_id);
		$('product_id_'+id).removeClass('invalid');
		
		$('product_complete_'+id).setHTML(product_name  + ' ( '+ product_no +' ) ' );
		$('invoice_no_'+id).setHTML(invoice_no);
		$('so_no_' + id).setHTML(so_no);
		$('po_no_' + id).setHTML(po_no);
		$('ship_date_' + id).setHTML(ship_date);
		$('expiry_date_' + id).setHTML(expiry_date);
		$('warranty_status_' + id).setHTML(warranty_status);
		
		$('product_model_'+id+'a').setProperty('value',product_name);
		$('product_no_'+id+'a').setProperty('value',product_no);
		$('warranty_id_'+id+'a').setProperty('value',warranty_id);
		$('warranty_customer_id_'+id+'a').setProperty('value',warranty_customer_id);
		$('invoice_no_'+id+'a').setProperty('value',invoice_no);
		$('so_no_' + id+'a').setProperty('value',so_no);
		$('po_no_' + id+'a').setProperty('value',po_no);
		$('ship_date_' + id+'a').setProperty('value',ship_date);
		$('expiry_date_' + id+'a').setProperty('value',expiry_date);
		$('warranty_status_'+id+'a').setProperty('value',warranty_status);
		$('previous_rma_number_' + id + 'a').setProperty('value',previous_rma_number);
	}
	
	function resetSerialNo(id) {
		$('search_serial_no_'+id).setStyle('display','');
		$('search_serial_no_reset_'+id).setStyle('display','none');
		$('serial_no_complete_'+id).setHTML('');
		$('serial_no_'+id).setProperty('value','');
		$('invoice_no_'+id).setProperty('value','');
		
		$('invoice_no_'+id).setHTML('');
		$('so_no_' + id).setHTML('');
		$('po_no_' + id).setHTML('');
		$('ship_date_' + id).setHTML('');
		$('expiry_date_' + id).setHTML('');
		$('warranty_status_' + id).setHTML('');
		
		$('product_model_'+id+'a').setProperty('value','');
		$('product_no_'+id+'a').setProperty('value','');
		$('warranty_status_'+id+'a').setProperty('value','');
		$('invoice_no_'+id+'a').setProperty('value','');
		$('so_no_' + id+'a').setProperty('value','');
		$('po_no_' + id+'a').setProperty('value','');
		$('ship_date_' + id+'a').setProperty('value','');
		$('expiry_date_' + id+'a').setProperty('value','');
		$('warranty_status_' + id+'a').setProperty('value','');
		$('previous_rma_number_' + id + 'a').setProperty('value','');
		
		resetProductNo(id);
		
		$('search_serial_no_input_'+id).setProperty('value','');
	}
	
	var row = 1;
	
	function addRMARequestRow() {
		
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		
		var url = 'index.php?option=com_atelman&task=ajaxaddrow&r=' + unixtime_ms;	
		
		var req = new Ajax(url, {
			data		: 	
			{
				'section' 	: 	'rma_request',
				'row_id'	:	row
			},
			method		: "get",
			onSuccess	: function(data) {
				
				// add hidden for saving purpose into systems
				var div_element = new Element('div', 
				{
					'id' : 'div-rma-request-'+row
				}).setHTML(data);
				
				div_element.inject($('ajax-addrow-rma-request'));
				
				row = row + 1;
				
				// reinitializes
				document.formvalidator = null;
				document.formvalidator = new JFormValidator();
				
			},
			evalScripts : true
		}).request();						
	}
	
	function deleteRMARequestRow(row_id) {
		$('div-rma-request-'+ row_id).remove();
		
		row = row - 1;
	}
	
	function resetAJAXDropDown(id) {
		$(id).setHTML('');
		$(id).setStyle('display','none');
	}
	
	function myValidate(f) {
		
		var task = $('task').getProperty('value');
		
		if(task == 'cancel') return true;
		
		if (document.formvalidator.isValid(f)) {
			return true; 
		}
   	else {
			var msg = 'Please insert following fields :\n';
			
	  	if($('fullname').hasClass('invalid')){msg += '\n- Empty Company';}
	  	if($('contact_name').hasClass('invalid')){msg += '\n- Empty Contact Name';}
			if($('email').hasClass('invalid')){msg += '\n- Empty / Invalid E-Mail Address';}
			
			var stg = false;
 	  	$$('#RMARequestFormAdminForm .required').each(function(klass){
				if(!stg) {	
					
					if($(klass.id).hasClass('invalid')) {msg += '\n- Please fill all required fields (*) on RMA Request Items';stg = true;}
				}
			});
			alert(msg);
		}
   	return false;
	}
	
	window.addEvent('domready', function(){
		addRMARequestRow();
		loadCustomer('<?php echo $this->user->customer_id ?>');
	});
	
</script>
<form action="index.php" method="post" id="RMARequestFormAdminForm" name="adminForm" class="form-validate" onSubmit="return myValidate(this);">
	<div class="col width-70">
		<fieldset class="adminform">
			<legend><?php echo JText::_( ' Requestor\'s Details ') ?></legend>
			<table class="admintable">
				<tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Company' ); ?> <span style="color:red;">*</span> :</label></td>
					<td>
						<?php if($user->gid == 25 || $user->gid == 23) : // Super Admin OR Manager ?>
						<?php echo $this->companiesHTML; ?>
						<input type="hidden" id="fullname" class="required" name="fullname" value="<?php //echo $this->user->name ?>" />
						<?php else : ?>
						<?php echo $this->user->name ?><input type="hidden" id="fullname" class="required" name="fullname" value="<?php echo $this->user->name ?>" />
						<?php endif; ?>	
					</td>
				</tr>
				<tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Contact' ); ?> <span style="color:red;">*</span> :</label></td>
					<td><input type="text" id="contact_name" class="required" name="contact_name" value="<?php echo $this->user->contact_name ?>" /></td>
				</tr>
        <tr>
					<td width="200px" class="key" valign="top"><label for="title"><?php echo JText::_( 'Address' ); ?>:</label></td>
					<td><textarea name="address" id="address" style="width:100%;height:70px;"><?php echo $this->user->address ?></textarea></td>
				</tr>
				<tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'City' ); ?></label></td>
					<td><input type="text" name="city" id="city" value="<?php echo $this->user->city ?>" /></td>
				</tr>
				<tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'State/Province' ); ?></label></td>
					<td><input type="text" name="state" id="state" value="<?php echo $this->user->state ?>" /></td>
				</tr>
				<tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'ZIP/Postal Code' ); ?></label></td>
					<td><input type="text" name="postal_code" id="postal_code" value="<?php echo $this->user->zipcode ?>" /></td>
				</tr>
				<tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Country/Region' ); ?></label></td>
					<td><input type="text" name="country" id="country" value="<?php echo $this->user->country_name ?>" /></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Telephone' ); ?>:</label></td>
					<td><input type="text" id="telephone" name="telephone" value="<?php echo $this->user->telephone ?>" /></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Fax' ); ?>:</label></td>
					<td><input type="text" id="fax" name="fax" value="<?php echo $this->user->fax?>" /></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Email' ); ?> <span style="color:red;">*</span>:</label></td>
					<td>
						<input type="text" name="email" id="email" class="required" value="<?php echo $this->user->email ?>" /><br />
						Separate email addresses with a semicolon or semi-colon (;)<br />
						(e.g. 'username1@domain.com; username2@domain.com')
					</td>
				</tr>
			</table>
		</fieldset>
		
		<fieldset class="adminform">
			<legend><?php echo JText::_( ' Requested Item(s): ') ?></legend>
			<div id="ajax-addrow-rma-request">
				<!-- ajax add row for RMA Request -->
			</div>
			<div style="margin-bottom:20px;"><input type="submit" value="Submit" />&nbsp;&nbsp;&nbsp;<input type="button" onclick="javascript:addRMARequestRow();" value="Add Row" />&nbsp;&nbsp;&nbsp;<input type="button" onclick="javascript:print_popup();" value="Print" /></div>
			<div>For assistance, please email to <a href="mailto:RMA@alliedtelesis.com.sg">RMA@alliedtelesis.com.sg</a></div>
		</fieldset>
	</div>
	<div class="clr"></div>
	<input type="hidden" name="task" id="task" value="submitrma" />
	<input type="hidden" name="view" value="rmarequest" />
<input type="hidden" name="cid" value="<?php echo $this->item->rma_id ?>" />
<input type="hidden" name="option" value="com_atelman" />
<?php echo JHTML::_( 'form.token' ); ?>
</form>
