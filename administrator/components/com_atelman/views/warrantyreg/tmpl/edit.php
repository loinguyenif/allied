<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>
<?php JHTML::_('behavior.formvalidation'); ?>
<?php
	$serialnotitle = '';
	if(trim($this->item->serial_no_2)) {
		$serialnotitle = trim($this->item->serial_no_2); 
		}else{
		if($this->item->serial_no) { $serialnotitle = $this->item->serial_no;}
	}
	
	if($this->item) {
		JToolBarHelper::title( JText::_( 'View : '). $this->item->product_no.' :: S/No = '. $serialnotitle, 'user.png' );
	} else {
		JToolBarHelper::title( JText::_( 'New Warranty Registration '), 'user.png' );
	}
	if($this->user->gid == 25 || $this->user->gid == 34) : // admin and supervisor can write the file
	JToolBarHelper::save();
	JToolBarHelper::apply();
	endif;
	JToolBarHelper::cancel( 'cancel', 'Close' );
	
	$product_mainlink = JRoute::_('index.php?option=com_atelman&task=product');
?>

<script language="javascript" type="text/javascript">
	window.addEvent('domready', function(){
   	document.formvalidator.setHandler('dates', function(value) { // dd-mm-yyyy											   
			regex=/\b(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[012])\/\d{4}\b/;
			return regex.test(value);
		});
	});
	
	<!--
	function submitbutton(pressbutton) {
		var form = document.adminForm;
    if (pressbutton == 'cancelemployer') {
    	form.task.value = pressbutton;
			form.submit();
		}
    if (document.formvalidator.isValid(form)) {
			form.task.value = pressbutton;
			form.submit();
		}
    else {
			alert('<?php echo JText::_('Please correct the fields below : Date Format'); ?>');
		}
	}
	//-->
	
	/*function setExpiryDateForThisProduct(inputx, value) {
		if(!value) {
			inputx.setProperty('value','<?php echo $this->lists['warranty_based_on_product'] ?>');
		}
	}*/
	
</script>
<style type="text/css">
	table tr td{vertical-align:top;}
	input.invalid {border:1px solid #ff0000 !important;}
</style>

<form action="index.php" method="post" name="adminForm" class="form-validate" >
	<div class="col width-70">
		<?php if($this->item): ?>
		<fieldset class="adminform">
			<legend><?php echo JText::_( ' Warranty Registrant ') ?></legend>
			<table class="admintable">
				<tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'First Name' ); ?>:</label></td>
					<td><?php echo ($this->item->first_name)?$this->item->first_name:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Last Name' ); ?>:</label></td>
					<td><?php echo $this->item->last_name?$this->item->last_name:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Address' ); ?>:</label></td>
					<td><?php echo $this->item->address?$this->item->address:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'City' ); ?>:</label></td>
					<td><?php echo $this->item->city?$this->item->city:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Postal Code' ); ?>:</label></td>
					<td><?php echo $this->item->postal_code?$this->item->postal_code:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Country' ); ?>:</label></td>
					<td><?php echo $this->item->country_name_3?$this->item->country_name_3:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Telephone' ); ?>:</label></td>
					<td><?php echo $this->item->telephone?$this->item->telephone:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Fax' ); ?>:</label></td>
					<td><?php echo $this->item->fax?$this->item->fax:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Email' ); ?>:</label></td>
					<td><?php echo $this->item->email?$this->item->email:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Company Name' ); ?>:</label></td>
					<td><?php echo $this->item->company_name?$this->item->company_name:'N/A' ?></td>
				</tr>
        <tr>
					<td width="200px" class="key"><label for="title"><?php echo JText::_( 'Job Title' ); ?>:</label></td>
					<td><?php echo $this->item->job_title?$this->item->job_title:'N/A' ?></td>
				</tr>
			</table>
		</fieldset>
		<?php endif; ?>
		<fieldset class="adminform">
			<?php if($this->item): ?>
			<legend><?php echo JText::_( 'View : '). $this->item->product_no.' :: S/No = '. $this->item->serial_no ?></legend>
			<?php else : ?>
			<legend><?php echo JText::_( 'New Warranty Registration ') ?></legend>
			<?php endif; ?>
			<table class="admintable">
				<tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_PRODUCT_NO') ?>:
						</label>
					</td>
					<td>
						<?php //echo $this->item->product_no ?>
						<?php echo $this->lists['product_no'] ?><br />
						<?php if($this->user->gid == 25 || $this->user->gid == 34) : ?>
						* Part Number must be exist in <a href="<?php echo $product_mainlink ?>" target="_blank">Product</a>. Otherwise, it will not save this field.
						<?php endif; ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_MODEL_NO') ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['model_no'] ?><br />
						<!--* Model Number is linked to Part Number.-->
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_SERIAL_NO') ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['serial_no'] ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_SERIAL_NO_2') ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['serial_no_2'] ?><br />
						<?php if($this->user->gid == 25 || $this->user->gid == 34) : ?>
						* If this exist, <b>Serial Number</b> (Above) will be ignored and not searchable. 
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_REPLACEMENT_PART_NUMBER') ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['replacement_pn'] ?><br />
						<?php if($this->user->gid == 25 || $this->user->gid == 34) : ?>
						*If Replacement P/N is not exist in Product DB, value will be empty 
						<?php endif; ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_CUSTOMER_NO') ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['customer_id'] ?>
						<?php if($this->item->customer_id) : ?>
						&nbsp;<a href="index.php?option=com_users&view=user&task=edit&cid[]=<?php echo $this->item->customer_user_id ?>">Edit <?php echo $this->item->customer_name ?></a>
						<?php endif; ?>
						<br />
						<?php if($this->user->gid == 25 || $this->user->gid == 34) : ?>
						* This Customer links to <a href="<?php echo JRoute::_('index.php?option=com_users'); ?>">User Management Customer ID</a>
						<?php endif; ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_PO_NO') ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['po_no'] ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_SO_NO') ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['so_no'] ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'COM_ATELMAN_INVOICE_NO') ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['invoice_no'] ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'Purchase Date' ); ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['purchase_date'] ?>
						<?php //echo date("d-m-Y",strtotime($this->item->purchase_date)) ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'Expiry Date' ); ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['warranty_based_on_product'] ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'Expiry Date (Manual) ' ); ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['expired_date'] ?>
					</td>
				</tr>
        <tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'Extended Warranty (Months)' ); ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['extended_warranty'] ?>
					</td>
				</tr>
				<?php if($this->user->gid != 25 && $this->user->gid != 34) : ?>
				<tr>
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'Extended Warranty Expiry Date' ); ?>:
						</label>
					</td>
					<td>
						<?php echo $this->lists['extended_warranty_date'] ?><br />
					</td>
				</tr>
				<?php endif; ?>
				<tr>	
					<td width="200px" class="key">
						<label for="title">
							<?php echo JText::_( 'Comments' ); ?>:
						</label>
					</td>
					<td>
						<?php if($this->user->gid == 25 || $this->user->gid == 34) : ?>
							<textarea name="comments"><?php echo $this->item->comments ?></textarea>
						<?php else : ?>
						<?php echo (trim($this->item->comments))?$this->item->comments:'N/A' ?>
						<?php endif; ?>
					</td>
				</tr>
				</table>
			</fieldset>
		</div>
		<div class="clr"></div>
		<input type="hidden" name="task" value="" />
    <input type="hidden" name="view" value="warrantyreg" />
    <input type="hidden" name="cid" value="<?php echo $this->item->warranty_item_id ?>" />
		<input type="hidden" name="option" value="com_atelman" />
		<?php echo JHTML::_( 'form.token' ); ?>
	</form>
