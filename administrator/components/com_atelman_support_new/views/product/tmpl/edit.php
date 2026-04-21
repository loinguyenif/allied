<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	JToolBarHelper::title( (($this->item->id)?(JText::_( 'Edit Product : '). $this->item->product_no):(JText::_( 'Add Product : '))), 'user.png' );
	JToolBarHelper::save();
	JToolBarHelper::apply();
	if ($edit) {
		// for existing items the button is renamed `close`
		JToolBarHelper::cancel( 'cancel', 'Close' );
	} else {
		JToolBarHelper::cancel();
	}
	
	JHTML::_('behavior.formvalidation')
?>

<form action="index.php" method="post" name="adminForm" enctype="multipart/form-data" class="form-validate">
<div class="col width-45">
	<fieldset class="adminform">
	<legend><?php echo JText::_( 'Product : '). $this->item->product_name ?></legend>
	<table class="admintable">
		<tr>
			<td width="200px" class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_PRODUCT_NO' ); ?>:
				</label>
			</td>
			<td>
				<input class="inputbox" type="text" name="product_no" id="title" size="60" value="<?php echo $this->item->product_no ?>" />
			</td>
		</tr>
		<tr>
			<td class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_MODEL_NO' ); ?>:
				</label>
			</td>
			<td>
				<input class="inputbox" type="text" name="model_no" id="title" size="60" value="<?php echo $this->item->model_no ?>" />
			</td>
		</tr>
        <tr>
			<td class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_PRODUCT_DESCRIPTION' ); ?>:
				</label>
			</td>
			<td>
				<input class="inputbox" type="text" name="product_name" id="title" size="60" value="<?php echo $this->item->product_name ?>" />
			</td>
		</tr>
        <tr>
			<td class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_WARRANTY' ); ?>
				</label>
			</td>
			<td>
				<input class="inputbox" type="text" name="warranty" id="title" size="60" value="<?php echo $this->item->warranty ?>" />
			</td>
		</tr>
		<tr>
			<td class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_IS_PREVIOUS3YEARS' ); ?>
				</label>
			</td>
			<td>
				<input class="inputbox" type="checkbox" name="is_previous3years" id="title" <?php echo ($this->item->is_previous3years == 1)?' checked="checked" ':'' ?> value="1" />
			</td>
		</tr>
	</table>
	</fieldset>
</div>
<div class="clr"></div>
	<input type="hidden" name="task" value="" />
    <input type="hidden" name="view" value="product" />
    <input type="hidden" name="cid" value="<?php echo $this->item->id ?>" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
