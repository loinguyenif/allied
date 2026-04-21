<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	if($this->layout == 'edit')
		JToolBarHelper::title( JText::_( 'Edit Country : '). $this->item->country, 'user.png' );
	else
		JToolBarHelper::title( JText::_( 'Add Country'), 'user.png' );
		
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
	<legend><?php echo JText::_( 'Country : '). $this->item->country ?></legend>
    <?php else : ?>
    <legend><?php echo JText::_( 'Add Country') ?></legend>
    <?php endif; ?>
    
	<table class="admintable">
		<tr>
			<td width="200px" class="key">
				<label for="title">
					<?php echo JText::_( 'Country' ); ?>:
				</label>
			</td>
			<td>
				<input class="inputbox" type="text" name="country" id="title" size="60" value="<?php echo $this->item->country ?>" />
			</td>
		</tr>
	</table>
	</fieldset>
</div>
<div class="clr"></div>
	<input type="hidden" name="task" value="" />
    <input type="hidden" name="view" value="country" />
    <input type="hidden" name="cid" value="<?php echo $this->item->id ?>" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
