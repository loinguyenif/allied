<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<form action="index.php" method="post" name="adminForm" class="form-validate" enctype="multipart/form-data">
	<div class="col width-70" style="width:100%">
		<fieldset class="adminform">
			<legend><?php echo JText::_( ' Update Warranty Registration ') ?></legend>
			<div style="margin:0 0 10px 0;"><strong>CSV file format:</strong></div>
			<div>1<sup>st</sup> column is SO Number (if no match found then skip this row)</div>
			<div>2<sup>nd</sup> column is Serial Number (if does not match then skip this row)</div>
			<div>3<sup>rd</sup> column is Replacement S/N </div>
			<div>4<sup>th</sup> column is Replacement P/N (must exist in Product database)</div>
			<div>5<sup>th</sup> column is Customer ID </div>
			<div>6<sup>th</sup> column is Manual Expiry Date (DD/MM/YYYY) </div>
			<div>7<sup>th</sup> column is Extended Warranty (Months) </div>
			<div>8<sup>th</sup> column is Comments </div>
			<br />
			<div>
				<strong><u>NB1</u>:</strong> 1<sup>st</sup> and 2<sup>nd</sup> columns are mandatory; Serial Number must match with SO Number, i.e. S/N exist in the sales order.<br />
				<strong><u>NB2</u>:</strong> 3<sup>rd</sup> to 8<sup>th</sup> columns are optional.  Enter a dash (-) if no update is required; otherwise, leave blank to clean-up this field.
			</div>
			<div style="margin-top:20px;">
			<table class="admintable">
				<tr>
					<td width="100px" class="key"><label for="title"><?php echo JText::_( 'File' ); ?>:</label></td>
					<td><input type="file" name="csvfile" /></td>
				</tr>
        <tr>
					<td width="200px" class="key"></td>
					<td><input type="submit" value="Update" /></td>
					</tr>
				</table>
				</div>
			</fieldset>
		</div>
		<div class="clr"></div>
		<input type="hidden" name="task" value="csv_update" />
    <input type="hidden" name="view" value="warrantyreg" />
		<input type="hidden" name="option" value="com_atelman" />
		<?php echo JHTML::_( 'form.token' ); ?>
	</form>
