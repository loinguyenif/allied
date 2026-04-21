<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	
	JToolBarHelper::title( JText::_( 'Import customer.csv - User Management : ') , 'user.png' );
	
	/*if($this->user->gid == 25 || $this->group->access == 'r,w') : // admin, and read/write access can save this
		JToolBarHelper::save();
		JToolBarHelper::apply();
		endif;
	*/
	//JToolBarHelper::cancel( 'cancel', 'Close' );
	
?>
<script type="text/javascript">
	function proceeding() {
		var r=confirm("Are you sure you want to import current customer.csv?");
		if (r==true)
		{
			document.customerForm.submit();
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
<form action="index.php" method="post" name="customerForm" enctype="multipart/form-data">
	<div class="col width-70">
		<fieldset class="adminform">
			<legend><?php echo JText::_( 'IMPORTANT NOTE' ); ?></legend>
			<div>
				<div style="margin:0 0 10px 0"><i><b>Before proceed, please read the note below</b></i></div>
				<div>1. Please make sure you already have customer.csv in your folder ( Current folder is : <b>*root*/atelftp/customer.csv</b></div>
				<div>2. This will <b>ADD</b> Distributor / Customer ID and Name. Only <b>INSERTION</b> will be made here</div>
				<div>3. If you understand this, please proceed...</div>
				
				<div style="margin:20px 0;">
					<input type="button" value="OK" onclick="javascript:proceeding();" />
					<input type="button" value="Cancel" onclick="javascript:cancellation('<?php echo JRoute::_('index.php?option=com_users&task=view') ?>');" />
				</div>
			</div>
		</fieldset>
	</div>
	<div class="clr"></div>
	<input type="hidden" name="task" value="import_customer" />
	<input type="hidden" name="option" value="com_users" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>

