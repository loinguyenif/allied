<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	
	JToolBarHelper::title( JText::_( 'Import isb.csv - Warranty Registration : ') , 'user.png' );
	
	/*if($this->user->gid == 25 || $this->group->access == 'r,w') : // admin, and read/write access can save this
		JToolBarHelper::save();
		JToolBarHelper::apply();
		endif;
	*/
	JToolBarHelper::cancel( 'cancel', 'Close' );
	
?>
<script type="text/javascript">
	function proceeding() {
		var r=confirm("Are you sure you want to import current isb.csv?");
		if (r==true)
		{
			setInterval("runAndLoadingTotalData()", 5000);
			document.isbForm.submit();
		}
		else
		{
			alert("Nothing happened! Cancel it")
		}
	}
	function cancellation(redirect_to) {
		window.location = redirect_to;
	}
	function runAndLoadingTotalData(){
		
		$('loadthedata').setStyle('display','');
		
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();			
		
		var url = 'index.php?option=com_atelman&task=ajaxLoadTotalCSV&r=' + unixtime_ms;		
		var req = new Ajax(url, {
			data		: 	
			{
				'type'	:	'isb'
			},
			method		: "get",
			onSuccess	: function(data) {
				var obj1 = Json.evaluate(data);
				$('totaldata').setHTML(obj1.total);
			},
			evalScripts : true
		}).request();
	}
</script>
<form action="index.php" method="post" name="isbForm" enctype="multipart/form-data">
	<div class="col width-70">
		<fieldset class="adminform">
			<legend><?php echo JText::_( 'IMPORTANT NOTE' ); ?></legend>
			<div>
				<div style="margin:0 0 10px 0"><i><b>Before proceed, please read the note below</b></i></div>
				<div>1. Please make sure you already have isb.csv in your folder ( Current folder is : <b>*root*/atelftp/isb.csv</b></div>
				<div>2. This will <b>OVERWRITE / WIPE OUT WHOLE Warranty Registration</b>. </div>
				<div>3. If you understand this, please proceed...</div>
				<div style="margin-top:10px;">Please take note this will take longer as the data itself is REALLY BIG (<b>Once it runs, it cannot be stopped. Do not attempt to stop it</b> )</div>
				<div style="margin:20px 0;">
					<input type="button" value="OK" onclick="javascript:proceeding();" />
					<input type="button" value="Cancel" onclick="javascript:cancellation('<?php echo JRoute::_('index.php?option=com_atelman&task=warrantyreg') ?>');" />
				</div>
				<div id="loadthedata" style="margin:10px 0;display:none;">Loading the file... <span id="totaldata"></span>&nbsp;data(s) loaded.</div>
			</div>
		</fieldset>
	</div>
	<div class="clr"></div>
	<input type="hidden" name="task" value="import_isb" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>

