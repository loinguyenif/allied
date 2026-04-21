<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	JToolBarHelper::title( JText::_( 'COM_ATELMAN_LOGS_ID' ).' : '.$this->item->id , 'user.png' );
	JToolBarHelper::save();
	JToolBarHelper::apply();
	if ($edit) {
		// for existing items the button is renamed `close`
		JToolBarHelper::cancel( 'cancel', 'Close' );
	} else {
		JToolBarHelper::cancel();
	}
	
	JHTML::_('behavior.formvalidation');
	
	$before_update 	= json_decode($this->item->before_update);
	$after_update 	= json_decode($this->item->after_update);
	
?>

<form action="index.php" method="post" name="adminForm" enctype="multipart/form-data" class="form-validate">
<div class="col width-70">
	<fieldset class="adminform">
	<legend><?php echo JText::_( 'ID # : '). $this->item->id ?></legend>
	<table class="admintable">
		<tr>
			<td class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_ACTION_BY' ); ?>
				</label>
			</td>
			<td>
				<?php echo $this->item->name ?>
			</td>
		</tr>
		<tr>
			<td class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_SECTION' ); ?>
				</label>
			</td>
			<td>
				<?php echo $this->item->section ?>
			</td>
		</tr>
		<tr>
			<td class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_ACTION_TYPE' ); ?>
				</label>
			</td>
			<td>
				<?php echo $this->item->action_type ?>
			</td>
		</tr>
		<tr>
			<td width="100px" class="key">
				<label for="title">
					<?php echo JText::_( 'COM_ATELMAN_REMARKS' ); ?>:
				</label>
			</td>
			<td>
				<?php echo $this->item->remarks ?>
			</td>
			<?php /*if($this->item->section == 'RMA_ITEM') : ?>
			<tr>
				<td colspan="2">
					<table width="100%">
					<tr>
						<td width="25%">
							RMA Number : 
							Fault Description : 
							Replacement (Days) : 
							Remarks : 
							Status : 
							Received Date : <?php echo $before_update->received_date ?><br />
							Shipped Date : <?php echo $before_update->shipped_date ?><br />
							Closed Date : <?php echo $before_update->closed_date ?><br />
							
						</td>
						<td width="25%">
							RMA Number : 
							Fault Description : 
							Replacement (Days) : 
							Remarks : 
							Status : 
							Received Date : <?php echo $after_update->received_date ?><br />
							Shipped Date : <?php echo $after_update->shipped_date ?><br />
							Closed Date : <?php echo $after_update->closed_date ?><br />
						</td>
				</td>
			</tr>
			<?php endif;*/ ?>
		</tr>
		
	</table>
	</fieldset>
</div>
<div class="clr"></div>
	<input type="hidden" name="task" value="" />
    <input type="hidden" name="view" value="logs" />
    <input type="hidden" name="cid" value="<?php echo $this->item->id ?>" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>
