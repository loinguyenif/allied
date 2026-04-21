<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  
	JHTML::_('behavior.tooltip');  
	//JHTML::_('behavior.formvalidation');
	//JHTML::_('behavior.calendar');

	$my_submission = array();
	if(!empty($this->myenduserdata->sbmt_later)) :
		$my_submission = json_decode($this->myenduserdata->sbmt_later);
	endif;	
	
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
	
	/*function loadCustomer(customer_id) {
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
	}*/
	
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
				'section' 		: 	'getSerialNoEndUser',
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
		
		var warranty_status_OUT = '';
		if(warranty_status == 'OUT') {
			warranty_status_OUT = ' ( Please refer back to AT with contact details) ';
		}
		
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
		$('warranty_status_' + id).setHTML(warranty_status + warranty_status_OUT);
		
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
	
	function addRMARequestRow(productObj) {
		
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		
		var url = 'index.php?option=com_atelman&task=ajaxaddrow&r=' + unixtime_ms;	

		var req = new Ajax(url, {
			data		: 	
			{
				'section' 			: 	'rma_request_enduser',
				'productObj'		:		JSON.stringify(productObj),
				'row_id'				:		row
			},
			method		: "get",
			onSuccess	: function(data) {
				
				// add hidden for saving purpose into systems
				var div_element = new Element('div', 
				{
					'id' : 'div-rma-request-'+row
				}).setHTML(data);
				
				div_element.inject($('ajax-addrow-rma-request'));
				
				// reinitializes
				document.formvalidator = null;
				document.formvalidator = new JFormValidator();
				
			},
			evalScripts : true
		}).request();
		
		row = row + 1;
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
			var mytext = 'Pls confirm RMA details. Click "OK" to submit.';
			if(confirm(mytext)) {
				return true; 
			}
		}
   	else {
			var msg = 'Please insert following fields :\n';
			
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
	function saveAndSubmitLater() {
		$('task').setProperty('value','saveAndSubmitLater');
		$('RMARequestFormAdminForm').submit();
	}
	function logoutEndUser() {
		$('task').setProperty('value','cancelEndUser');
		$('RMARequestFormAdminForm').submit();
	}
	
	window.addEvent('domready', function(){
	
		<?php if(!empty($my_submission)) : ?>
		<?php foreach($my_submission as $m => $v): ?>
		addRMARequestRow({serial_no:'<?php echo $v->serial_no?>',product_id:'<?php echo $v->product_id?>',product_model:'<?php echo $v->product_model ?>',
			                product_no:'<?php echo $v->product_no?>',warranty_id:'<?php echo $v->warranty_id?>',warranty_customer_id:'<?php echo $v->warranty_customer_id?>',
											previous_rma_number:'<?php echo $v->previous_rma_number?>',po_no:'<?php echo $v->po_no?>',so_no:'<?php echo $v->so_no?>',
											invoice_no:'<?php echo $v->invoice_no?>',ship_date:'<?php echo $v->ship_date?>',expiry_date:'<?php echo $v->expiry_date?>',
											warranty_status:'<?php echo $v->warranty_status?>',description:'<?php echo $v->description ?>',remarks:'<?php echo $v->remarks?>'});
		<?php endforeach; ?>
		<?php else: ?>
		addRMARequestRow();
		<?php endif; ?>
		
		/*loadCustomer('<?php //echo $this->user->customer_id ?>');*/
	});
</script>
<div style="float:right;padding:20px;">
	<div>
		<strong>Logged in: <?php echo $this->myenduserdata->contact_name ?></strong>&nbsp;&nbsp;<a href="<?php echo JRoute::_('index.php?option=com_atelman&task=editEndUserDetail') ?>">Edit</a><br />
		Last Visit: <?php echo $this->myenduserdata->lastVisit; ?>
	</div>
</div>
<!-- RMA Submission START -->
<form action="index.php" method="post" id="RMARequestFormAdminForm" name="adminForm" class="form-validate" onsubmit="return myValidate(this);"><div class="mc-form-frame">
	<div class="col width-70 mc-last-column">
		<fieldset class="adminform">
			<legend> Requested Item(s): </legend>
			<div id="ajax-addrow-rma-request"></div>
			<div style="margin-bottom:20px;">
				<input value="Submit" type="submit">&nbsp;&nbsp;&nbsp;
				<input onclick="javascript:saveAndSubmitLater();" value="Save & Submit Later" type="button">&nbsp;&nbsp;&nbsp;
				<input onclick="javascript:addRMARequestRow();" value="Add Row" type="button">&nbsp;&nbsp;&nbsp;
				<input type="button" value="Logout" onclick="javascript:logoutEndUser()" />
				<?php /*&nbsp;&nbsp;&nbsp;<input onclick="javascript:print_popup();" value="Print" type="button">*/ ?>
			</div>
			<div>For assistance, please email to <a href="mailto:RMA@alliedtelesis.com.sg">RMA@alliedtelesis.com.sg</a></div>
		</fieldset>
	</div>
	<div class="clr"></div>
	<input name="task" id="task" value="submitrma" type="hidden"><input name="view" value="rmarequest" type="hidden"><input name="cid" value="" type="hidden"><input name="option" value="com_atelman" type="hidden"><input name="712a11c911d097f8da320f71e2b73dcc" value="1" type="hidden">
</form>
<!-- RMA Submission END -->