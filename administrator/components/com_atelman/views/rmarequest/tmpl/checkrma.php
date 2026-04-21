<?php defined('_JEXEC') or die('Restricted access'); ?>
<?php  JHTML::_('behavior.tooltip');  ?>
<?php
	JToolBarHelper::title( JText::_( 'Check RMA Status'), 'user.png' );
	//JToolBarHelper::custom('checkrma', '','','Check', false);
	JToolBarHelper::cancel();
	
?>
<script type="text/javascript">
function checkRMAStatus() {
	var foo = new Date; // Generic JS date object
	var unixtime_ms = foo.getTime();
		
	var rma_number = $('rma_number').getProperty('value','');
		
	var url = 'index.php?option=com_atelman&task=checkrma&r=' + unixtime_ms;	
		
	var req = new Ajax(url, {
		data		: 	
		{
			'rma_number'	:	rma_number
		},
		method		: "post",
		onSuccess	: function(data) {
				
			var obj1 		= 	Json.evaluate(data);
			var status_code		=		obj1.status_code;
			var status = obj1.status;
			
			if(status == 1) {
				$('results').setHTML(status_code);
			} else {
				$('results').setHTML('RMA Number does not exist');
			}
		},
		evalScripts : true
	}).request();		
}
</script>
<form action="index.php" method="post" name="adminForm">
<div class="col width-70">
	<fieldset class="adminform">
	<legend><?php echo JText::_( ' RMA Status Check') ?></legend>
    
	<table class="admintable">
		<tr>
			<td width="200px" class="key"><label for="title"><?php echo JText::_( 'RMA Number' ); ?>:</label></td>
			<td>
				<input type="text" id="rma_number" name="rma_number" value="" />
      </td>
		</tr>
		<tr>
			<td width="200px" class="key"><label for="title">&nbsp;</label></td>
			<td><input type="button" onclick="javascript:checkRMAStatus();return false;" value="Check This RMA Number" /></td>
		</tr>
    <tr>
			<td>&nbsp;</td>
			<td><div id="results" style="color:red;"></div></td>
		</tr>		
	</table>
	</fieldset>
	
</div>
<div class="clr"></div>
	<input type="hidden" name="task" value="checkrma" />
  <input type="hidden" name="view" value="rmarequest" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
