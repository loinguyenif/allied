<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	if($this->layout == 'edit')
		JToolBarHelper::title( JText::_( 'Edit Company : '). $this->item->company_name, 'user.png' );
	else
		JToolBarHelper::title( JText::_( 'Add Company'), 'user.png' );
		
	JToolBarHelper::save();
	
	if($this->layout == 'edit')
		JToolBarHelper::apply();
	
	if ($this->layout == 'edit') {
		// for existing items the button is renamed `close`
		JToolBarHelper::cancel( 'cancel', 'Close' );
	} else {
		JToolBarHelper::cancel();
	}
	
?>

<form action="index.php" method="post" name="adminForm">
<div class="col width-45">
	<fieldset class="adminform">
    <?php if($this->layout == 'edit') : ?>
	<legend><?php echo JText::_( 'Company : '). $this->item->company_name ?></legend>
    <?php else : ?>
    <legend><?php echo JText::_( 'Add Company') ?></legend>
    <?php endif; ?>
    
	<table class="admintable">
		<tr>
			<td width="200px" class="key">
				<label for="title">
					<?php echo JText::_( 'Company Name' ); ?>:
				</label>
			</td>
			<td>
				<input class="inputbox" type="text" name="company_name" id="title" size="60" value="<?php echo $this->item->company_name ?>" />
			</td>
		</tr>
        <tr>
			<td width="200px" class="key">
				<label for="title">
					<?php echo JText::_( 'Address' ); ?>:
				</label>
			</td>
			<td>
				<input class="inputbox" type="text" name="address" id="title" size="60" value="<?php echo $this->item->address ?>" />
			</td>
		</tr>
	</table>
	</fieldset>
</div>
<div class="clr"></div>
	<input type="hidden" name="task" value="" />
    <input type="hidden" name="view" value="company" />
    <input type="hidden" name="cid" value="<?php echo $this->item->id ?>" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
