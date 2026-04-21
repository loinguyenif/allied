<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  
	JHTML::_('behavior.tooltip');  
	JHTML::_('behavior.formvalidation');
	JHTML::_('behavior.calendar');
?>

<script type="text/javascript">
	var icon_err = '<img src="<?php echo JURI::root().'images/icon-error.png' ?>" />';
	var icon_good = '<img src="<?php echo JURI::root().'images/icon-correct.png' ?>" />';
	
	/*function searchProductListing(value, id) {
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		
		$('product_list_'+id).setStyle('display','none');
		
		var url = 'index.php?option=com_atelman&task=ajax&r=' + unixtime_ms;	
		
		var req = new Ajax(url, {
			data		: 	
			{
				'section' 	: 	'getProductListing',
				'row_id'	:	id,
				'keyword'	:	value
			},
			method		: "post",
			onSuccess	: function(data) {
				
				var obj1 		= 	Json.evaluate(data);
				var status		=	obj1.status;
				var data		=	obj1.data;
				
				if(status) { // true, load the data in
					$('product_list_'+id).setHTML(data);
					$('product_list_'+id).setStyle('display','block');
					} else {
				}
				
			},
			evalScripts : true
		}).request();		
	}
	*/
	/*function chooseProductNo(id, product_id, strText) {
		$('product_id_'+id).setProperty('value',product_id);
		$('product_complete_'+id).setHTML(strText);
		$('product_list_'+id).setStyle('display','none');
		$('product_list_'+id).setHTML('');
		
		$('search_product_no_'+id).setStyle('display','none');
		$('search_product_no_reset_'+id).setStyle('display','');
		
		// serial_no search displayed
		$('serial_no_box_'+id).setStyle('display','block');
		
		// reset serial no
		$('serial_no_'+id).setProperty('value','');
		$('serial_no_complete_'+id).setHTML('');
	}
	*/
	
	function resetProductNo(id) {
		//$('search_product_no_'+id).setStyle('display','');
		//$('search_product_no_reset_'+id).setStyle('display','none');
		$('product_complete_'+id).setHTML('N/A');
		$('product_id_'+id).setProperty('value','');
		//$('search_product_no_input_'+id).setProperty('value','');
		
		//resetSerialNo(id);
		
		// serial_no search not displayed
		//$('serial_no_box_'+id).setStyle('display','none');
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
				
				}
				
			},
			evalScripts : true
		}).request();		
	}
	function chooseSerialNo(id, strText, product_id, product_name) {
		$('search_serial_no_'+id).setStyle('display','none');
		$('search_serial_no_reset_' + id).setStyle('display','');
		$('serial_no_'+id).setProperty('value',strText);
		$('serial_no_complete_'+id).setHTML(strText);
		$('serial_no_list_'+id).setStyle('display','none');
		$('serial_no_list_'+id).setHTML('');
		
		
		$('product_id_'+id).setProperty('value',product_id);
		$('product_complete_'+id).setHTML(product_name);
	}
	
	function resetSerialNo(id) {
		$('search_serial_no_'+id).setStyle('display','');
		$('search_serial_no_reset_'+id).setStyle('display','none');
		$('serial_no_complete_'+id).setHTML('');
		$('serial_no_'+id).setProperty('value','');
		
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
				
				div_element.inject($('RMARequestFields'));
				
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
	}
	
	function resetAJAXDropDown(id) {
		$(id).setHTML('');
		$(id).setStyle('display','none');
	}
	
	function myValidate(f) {
		if (document.formvalidator.isValid(f)) {
			return true; 
		}
   	else {
			var msg = 'Please insert following fields :\n';
			
	  	if($('fullname').hasClass('invalid')){msg += '\n- Empty First Name';}
	  	if($('address').hasClass('invalid')){msg += '\n- Empty Address';}
			if($('email').hasClass('invalid')){msg += '\n- Empty / Invalid E-Mail Address';}
			
			var stg = false;
 	  	$$('#RMARequestFields .required').each(function(klass){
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
	});
	
</script>
<div class="header">
	<?php echo $this->item->name ?>
</div>
<div id="ATRMARequest" class="ATFormFormat">
	<div class="note1">Note : RMA Number will be given after confirmation by Allied Telesis</div>
	<form action="index.php" method="post" name="adminForm" id="ATelesisCheckRMAStatusForm" class="form-validate" onSubmit="return myValidate(this);">
    <div>
			<div class="left">
				<div class="fields">
					<div class="label">Name&nbsp;<span class="red">*</span></div>
					<div class="inputs"><input type="text" id="fullname" name="fullname" class="required inputbox" value="" /></div>
					<div class="clear"></div>
				</div>
				<div class="fields">
					<div class="label">Address&nbsp;<span class="red">*</span></div>
					<div class="inputs"><textarea name="address" id="address" class="required inputbox"></textarea></div>
					<div class="clear"></div>
				</div>
			</div>
			
			<div class="right">
				<div class="fields">
					<div class="label">Telephone</div>
					<div class="inputs"><input type="text" name="telephone" class="inputbox" value="" /></div>
					<div class="clear"></div>
				</div>
				<div class="fields">
					<div class="label">Fax</div>
					<div class="inputs"><input type="text" name="fax" class="inputbox" value="" /></div>
					<div class="clear"></div>
				</div>
				<div class="fields">
					<div class="label">Email&nbsp;<span class="red">*</span></div>
					<div class="inputs"><input type="text" id="email" name="email" class="required validate-email inputbox" value="" /></div>
					<div class="clear"></div>
				</div>
			</div>
			
			<div class="clear"></div>
		</div>
    <?php /*<div style="margin-top:10px;">
    	<span class="red">Before submitting, please make sure <b>Model No.</b> and <b>Serial No.</b> are filled up.</span>
			</div>
		*/ ?>
		<div style="margin-top:10px;">
    	<div id="RMARequestFields"><!-- ajax --></div>
			<input type="hidden" name="option" value="com_atelman" />
			<input type="hidden" name="task" value="save" />
    	<input type="hidden" name="section" value="rma_request" />
			<input type="hidden" name="Itemid" value="<?php echo JRequest::getVar('Itemid') ?>" />
    	<?php echo JHTML::_( 'form.token' ); ?>
		</div>
		<div class="compulsoryfield">
			* Compulsory Field
		</div>
    <div>
			<div class="" style="float:left;margin-top:10px;"><a style="font-size:16px;" href="javascript:void(0);" onclick="javascript:addRMARequestRow();">+ Add Another Model</a></div>
			<div class="" style="float:right;"><input type="submit" class="button" value="Submit RMA Request" /></div>
			<div class="clear"></div>
		</div>
	</form>
</div>