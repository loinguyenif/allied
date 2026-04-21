<?php defined('_JEXEC') or die('Restricted access'); ?>
<?php  JHTML::_('behavior.tooltip');  ?>
<?php
	JToolBarHelper::title( JText::_( 'Check Warranty Status'), 'user.png' );
	//JToolBarHelper::custom('checkrma', '','','Check', false);
	JToolBarHelper::cancel();
	
?>
<script type="text/javascript">
function checkWarrantyStatus() {
	var foo = new Date; // Generic JS date object
	var unixtime_ms = foo.getTime();
		
	var po_no 			= $('po_no').getProperty('value','');
	var so_no 			= $('so_no').getProperty('value','');
	var invoice_no 	= $('invoice_no').getProperty('value','');
	var serial_no 	= $('serial_no').getProperty('value','');
		
	var url = 'index.php?option=com_atelman&task=checkwarranty&r=' + unixtime_ms;	
		
	var req = new Ajax(url, {
		data		: 	
		{
			'po_no'	:	po_no,
			'so_no'	:	so_no,
			'invoice_no'	:	invoice_no,
			'serial_no'	:	serial_no
		},
		method		: "post",
		onSuccess	: function(data) {

			var obj1 		= 	Json.evaluate(data);
			var html_data		=		obj1.html_data;
			var status = obj1.status;
			
			if(status == 1) {
				$('results').setStyle('color','black');
				$('results').setHTML(html_data);
			} else {
				$('results').setStyle('color','red');
				$('results').setHTML('Warranty does not exist');
			}
		},
		evalScripts : true
	}).request();		
}
</script>
<form action="index.php" method="post" name="adminForm">
<div class="">
	<fieldset class="adminform">
	<legend><?php echo JText::_( ' Warranty Status ') ?></legend>
    
	<table class="admintable">
		<tr>
			<td width="200px" class="key"><label for="title"><?php echo JText::_( 'PO Number' ); ?>:</label></td>
			<td>
				<input type="text" id="po_no" name="po_no" value="" />
      </td>
		</tr>
		<tr>
			<td width="200px" class="key"><label for="title"><?php echo JText::_( 'SO Number' ); ?>:</label></td>
			<td>
				<input type="text" id="so_no" name="so_no" value="" />
      </td>
		</tr>
		<tr>
			<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Invoice Number' ); ?>:</label></td>
			<td>
				<input type="text" id="invoice_no" name="invoice_no" value="" />
      </td>
		</tr>
		<tr>
			<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Serial Number' ); ?>:</label></td>
			<td>
				<input type="text" id="serial_no" name="serial_no" value="" />
      </td>
		</tr>
		<tr>
			<td width="200px" class="key"><label for="title">&nbsp;</label></td>
			<td><input type="button" onclick="javascript:checkWarrantyStatus();return false;" value="Check" /></td>
		</tr>
	</table>
	<div id="results" style="color:red;"></div>
	</fieldset>
	
</div>
<div class="clr"></div>
	<input type="hidden" name="task" value="checkwarranty" />
  <input type="hidden" name="view" value="rmarequest" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
