<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	
	JToolBarHelper::title( JText::_( 'Import isbdata.csv - Warranty Registration : ') , 'user.png' );
	
	/*if($this->user->gid == 25 || $this->group->access == 'r,w') : // admin, and read/write access can save this
		JToolBarHelper::save();
		JToolBarHelper::apply();
		endif;
	*/
	//JToolBarHelper::cancel( 'cancel', 'Close' );
	
?>
<script type="text/javascript">
	function proceeding() {
		var r=confirm("Are you sure you want to import current isbdata.csv?");
		if (r==true)
		{
			document.isbdataForm.submit();
		}
		else
		{
			alert("Nothing happened! Cancel it")
		}
	}
	function cancellation(redirect_to) {
		window.location = redirect_to;
	}
	
</script>
<form action="index.php" method="post" name="isbdataForm" enctype="multipart/form-data">
	<div class="col width-70">
		<fieldset class="adminform">
			<legend><?php echo JText::_( 'IMPORTANT NOTE' ); ?></legend>
			<div>
				<div style="margin:0 0 10px 0"><i><b>Before proceed, please read the note below</b></i></div>
				<div>1. Please make sure you already have isbdata.csv in your folder ( Current folder is : <b>*root*/atelftp/isbdata.csv</b></div>
				<div>2. This will only ADD-ing warranty registration (non-Cumulative) , basically, only doing INSERTION based on CSV you have</div>
				<div>3. If you understand this, please proceed...</div>
				<div style="margin:20px 0;">
					<input type="button" value="OK" onclick="javascript:proceeding();" />
					<input type="button" value="Cancel" onclick="javascript:cancellation('<?php echo JRoute::_('index.php?option=com_atelman&task=warrantyreg') ?>');" />
				</div>
			</div>
		</fieldset>
	</div>
	<div class="clr"></div>
<input type="hidden" name="task" value="import_isbdata" />
<input type="hidden" name="option" value="com_atelman" />
<?php echo JHTML::_( 'form.token' ); ?>
</form>

