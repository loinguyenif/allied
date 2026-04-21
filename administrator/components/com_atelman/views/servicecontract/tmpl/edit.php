<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php

	JToolBarHelper::title( JText::_( 'Service Contract : '). $this->item->service_contract_no, 'user.png' );
	
	if($this->user->gid == 25 || 
		 $this->user->gid == 32 || 
		 $this->user->gid == 34 || 
		 ($this->user->gid == 31 )) :
		JToolBarHelper::save();
	
		if($this->layout == 'edit') {
			JToolBarHelper::apply();
		}
	endif; 
	
	if ($this->layout == 'edit') {
		// for existing items the button is renamed `close`
		JToolBarHelper::cancel( 'cancel', 'Close' );
		} else {
		JToolBarHelper::cancel();
		}
	
	$user = JFactory::getUser();
	
	$documents = JFactory::getDocument();
	$documents->addScript('../media/system/js/jquery-1.10.1.js');
	$documents->addScript('../media/system/js/jquery-noconflict.js');
	
?>
<script type="text/javascript">
	window.addEvent('domready', function(){
		
	});
	
	
	
	function hideshowId(id) {
		var status = $(id).getStyle('display');
		if(status == 'none') {
			$(id).setStyle('display','block');
		} 
		else
		{
			$(id).setStyle('display','none');
		}
	}
	
	function print_popup(service_contract_id, service_contract_number) {
		
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		
		var purl = 'index.php?option=com_atelman&task=ajax&r=' + unixtime_ms;	
		
		jQuery.ajax({
			url: purl,
			type : "POST",
			cache: false,
			data : {
				section : "ServiceContractPrint", 
				s_id : service_contract_id,
				s_number : service_contract_number
			}	
			}).done(function( data ) {
			var win = window.open('', 'name'+unixtime_ms,'height=500,width=500,scrollbars=yes,menubar=yes');
			win.document.write(data);
			setTimeout(function(){win.print();}, 500);
			if (window.focus) {win.focus();}
		});
		
		return false;

	}	
	
	
	function files_checkbox(value) {

		if(value) {
			jQuery('.rma_detail_files_checkbox input[type="checkbox"]').prop('checked', true);
		} else {
			jQuery('.rma_detail_files_checkbox input[type="checkbox"]').prop('checked', false);
		}
		
	}
	
</script>
<?php if($this->user->gid == 25 || $this->user->gid == 34) :  ?>
<div style="margin-bottom:20px;">
	Note : <br />
	1. Save => Save Service Contract and go back to Service Contract Listing<br />
	2. Apply => Save Service Contract and stay in the page<br />
	3. Close => Operation Cancelled
</div>
<?php endif; ?>
<div style="margin-bottom:20px;">
	<button href="javascript:void(0);" onclick="javascript:print_popup(<?php echo $this->item->id ?>,'<?php echo $this->item->service_contract_no ?>');">Print Service Contract : <?php echo $this->item->service_contract_no ?></button>
</div>

<div class="col width-70">
	<form action="index.php" method="post" name="adminForm" enctype="multipart/form-data" id="RMARequestFormAdminForm">
		<fieldset class="adminform">
			<legend><?php echo JText::_( 'Service Contract Detail' ) ?></legend>
			<table class="admintable">
				<tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Company' ); ?>:</label></td>
					<td>
						<?php if($user->gid == 25) : // Super Admin ?>
						<?php echo $this->companiesHTML; ?><br /><?php echo $this->item->distributor_name; ?>
						<?php else : ?>
						<?php echo $this->item->distributor_name; ?>
						<?php endif; ?>	
					</td>
				</tr>
				
				<tr>
					<td width="200px" class="key" valign="top"><label for="title"><?php echo JText::_( 'Service Contract #' ); ?>:</label></td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<input name="service_contract_no" class="inputbox" value="<?php echo $this->item->service_contract_no ?>" />
						<?php else : ?>
						<?php echo (($this->item->service_contract_no)?$this->item->service_contract_no:'-'); ?>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td width="200px" class="key" valign="top"><label for="title"><?php echo JText::_( 'Start Date' ); ?>:</label></td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<?php echo $this->lists['start_date']; ?>
						<?php else : ?>
						<?php echo (($this->item->start_date)?$this->item->start_date:'-'); ?>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td width="200px" class="key" valign="top"><label for="title"><?php echo JText::_( 'Expiry Date' ); ?>:</label></td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<?php echo $this->lists['expiry_date']; ?>
						<?php else : ?>
						<?php echo (($this->item->expiry_date)?$this->item->expiry_date:'-'); ?>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td width="200px" class="key" valign="top"><label for="title"><?php echo JText::_( 'PO Number' ); ?>:</label></td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<input name="po_no" class="inputbox" type="text" size="34" value="<?php echo $this->item->po_no ?>" />
						<?php else : ?>
						<?php echo (($this->item->po_no)?$this->item->po_no:'-'); ?>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td width="200px" class="key" valign="top"><label for="title"><?php echo JText::_( 'Cover Length' ); ?>:</label></td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<input name="cover_length" class="inputbox" type="text" size="34" value="<?php echo $this->item->cover_length ?>" />
						<?php else : ?>
						<?php echo (($this->item->cover_length)?$this->item->cover_length:'-'); ?>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td width="200px" class="key" valign="top"><label for="title"><?php echo JText::_( 'Service Type' ); ?>:</label></td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<input name="service_type" class="inputbox" type="text" size="34" value="<?php echo $this->item->service_type ?>" />
						<?php else : ?>
						<?php echo (($this->item->service_type)?$this->item->service_type:'-'); ?>
						<?php endif; ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Client Name' ); ?>:</label></td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<input name="client_name" class="inputbox" type="text" size="34" value="<?php echo $this->item->client_name ?>" />
						<?php else : ?>
						<?php echo (($this->item->client_name)?$this->item->client_name:'-'); ?>
						<?php endif; ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Remarks' ); ?>:</label></td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<textarea name="remarks" class="inputbox"><?php echo $this->item->remarks ?></textarea>
						<?php else : ?>
						<?php echo (($this->item->remarks)?$this->item->remarks:'-'); ?>
						<?php endif; ?>
					</td>
				</tr>
			</table>
			
			</fieldset>
		<fieldset class="adminform">
			<?php if($this->layout == 'edit') : ?>
			<legend><?php echo JText::_( 'Product') ?></legend>
			<?php endif; ?>
			
			<table class="admintable">
				<tr>
					<td colspan="2">
						<tr>
							<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Serial No' ); ?>:</label></td>
							<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
						<input name="serial_no" class="inputbox" type="text" size="34" value="<?php echo $this->item->serial_no ?>" /><br />						
						<?php else : ?>
						<?php echo (($this->item->serial_no)?$this->item->serial_no:'-'); ?>
						<?php endif; ?>
							</td>
						</tr>	
					<td colspan="2">
						<tr>
							<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Model No.' ); ?>:</label></td>
							<td>
							<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
							<input name="model_no" class="inputbox" type="text" size="34" value="<?php echo $this->item->model_no ?>" /><br />
							<?php else : ?>
							<?php echo (($this->item->model_no)?$this->item->model_no:'-'); ?>
							<?php endif; ?>
							</td>
						</tr>
					</td>
					<td colspan="2">
						<tr>
							<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Part No.' ); ?>:</label></td>
							<td>
							<?php if($this->user->gid == 25 || $this->user->gid == 32 || $this->user->gid == 34) :  ?>
							<input name="part_no" class="inputbox" type="text" size="34" value="<?php echo $this->item->part_no ?>" /><br />
							<?php else : ?>
							<?php echo (($this->item->part_no)?$this->item->part_no:'-'); ?>
							<?php endif; ?>
							</td>
						</tr>
					</td>
				</tr>
			</table>
		</fieldset>
		<input type="hidden" name="service_contract_id" value="<?php echo $this->item->id ?>" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="view" value="servicecontract" />
		<input type="hidden" name="cid" value="<?php echo $this->item->service_contract_item_id ?>" />
		<input type="hidden" name="option" value="com_atelman" />
		<?php echo JHTML::_( 'form.token' ); ?>
	</form>
</div>

<div class="clr"></div>

