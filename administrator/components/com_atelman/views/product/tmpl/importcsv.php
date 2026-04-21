<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	JToolBarHelper::title( JText::_( 'Add Product' ), 'user.png' );
	/*JToolBarHelper::save();
	JToolBarHelper::apply();
	*/
	if ($edit) {
		// for existing items the button is renamed `close`
		JToolBarHelper::cancel( 'cancel', 'Close' );
	} else {
		JToolBarHelper::cancel();
	}
	//JToolBarHelper::help( 'screen.users' );
?>

<form action="index.php" method="post" name="adminForm" enctype="multipart/form-data">
<div class="col width-45">
	<fieldset class="adminform">
	<legend><?php echo JText::_( 'Add Product by CSV' ); ?></legend>
	<table class="admintable">
		<tr>
			<td width="110" class="key">
				<label for="title">
					<?php echo JText::_( 'CSV File' ); ?>:
				</label>
			</td>
			<td>
				<input class="inputbox" type="file" name="csvfile" id="title" size="60" value="" />
			</td>
		</tr>
		<tr>
			<td width="120" class="key">&nbsp;
				
			</td>
			<td>
				<input type="submit" value="Import" />
			</td>
		</tr>
	</table>
	</fieldset>
</div>
<div class="clr"></div>
	<input type="hidden" name="task" value="import_csv" />
	<input type="hidden" name="option" value="com_atelman" />
    <input type="hidden" name="section" value="product" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
