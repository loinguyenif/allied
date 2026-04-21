<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	
	if ($this->layout == 'edit') {
		// for existing items the button is renamed `close`
		//JToolBarHelper::cancel( 'cancel', 'Close' );
		} else {
		//JToolBarHelper::cancel();
	}
	
	$user = JFactory::getUser();
	
	$documents = JFactory::getDocument();
	$documents->addScript('../media/system/js/jquery-1.10.1.js');
	$documents->addScript('../media/system/js/jquery-noconflict.js');
	
?>

<script type="text/javascript">
	window.addEvent('domready', function(){
	
		jQuery('#rma_report_type').val('');
		jQuery('.rma-report-table .toggle1 td').css('display','none');
	
		jQuery('.rma-report-table input.all-country-chxbox').prop('checked', true);
		jQuery('.rma-report-table input.country-chxbox').prop('disabled','true');
		
		jQuery('#rma_report_type').change(function(){
		
			jQuery('input#fieldSort').val('');
			jQuery('input#fieldSortDir').val('');
		
			switch(this.value) {
				case 'most-rma-country':
				case 'most-rma-model':
				jQuery('.rma-report-table .toggle1 td').css('display','');
				break;
				default:
				jQuery('.rma-report-table .toggle1 td').css('display','none');
				break;
			}
		});
		
		jQuery('#rma-all-countries').click(function(){
			if(this.checked){
				jQuery('.rma-report-table input.country-chxbox').prop('disabled','true');
				jQuery('.rma-report-table input.country-chxbox').prop('checked','');
			} else {
				jQuery('.rma-report-table input.country-chxbox').prop('disabled','');
				jQuery('.rma-report-table input.country-chxbox').prop('checked','');
			}
		});
		
	});
	
	function sortFieldAndDirection(sortField, sortFieldDir) {
		
		jQuery('input#fieldSort').val(sortField);
		jQuery('input#fieldSortDir').val(sortFieldDir);

		generateReport();
		
	}
	
	function generateReport() {
		// ajax report here
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		
		var purl = 'index.php?option=com_atelman&task=ajax&r=' + unixtime_ms;	

		var data = jQuery('#RMAReportAdminForm').serialize();
		
		jQuery.ajax({
			url: purl,
			type : "POST",
			cache: false,
			data : {
				section : "RMAReport", 
				jdata : data
			}	
		}).done(function( data ) {
			jQuery('#report_result').html(data);
		});
		
		return false;
	}
	
	function loadCountryDetail(country_id) {
		jQuery('#productCountryDetailTable'+country_id).toggle();
	}
	
	function loadModelDetailTable(product_no_xx) {
		jQuery('#partNumberDetailTable'+product_no_xx).toggle();
	}
	</script>
<style type="text/css">
	table.rma-report-table{width:100%;}
	table.rma-report-table tr td:first-child{width:200px;}
	table.rma-report-table tr td{clear:both}
	table.rma-report-table tr td .column{float:left;}
</style>
<div class="col" style="width:100%;">	
	<form action="index.php" method="post" name="adminForm" enctype="multipart/form-data" id="RMAReportAdminForm">
		<fieldset class="adminform">
			<legend><?php echo JText::_( 'RMA Report' ) ?></legend>
			<div style="margin-bottom:20px;">
				Note :<br />
				1. "From (date)" field and "To (date)" field are disabled for <b>Respond</b>, <b>Receive</b>, <b>Ship</b> and <b>Total Time</b>.
			</div>
			<table class="admintable rma-report-table">
				<tr>
					<td class="key"><label for="title"><?php echo JText::_( 'RMA Report Type' ); ?>:</label></td>
					<td>
						<?php echo $this->lists['rma_report_type']; ?>
					</td>
				</tr>
				<tr class="toggle1">
					<td class="key"><label for="title"><?php echo JText::_( 'From (DD/MM/YYYY)' ); ?>:</label></td>
					<td>
						<?php echo $this->lists['from_date']; ?>
					</td>
				</tr>
				<tr class="toggle1">
					<td class="key"><label for="title"><?php echo JText::_( 'To (DD/MM/YYYY)' ); ?>:</label></td>
					<td>
						<?php echo $this->lists['to_date']; ?>
					</td>
				</tr>
				<tr>
					<td class="key"><label for="title"><?php echo JText::_( 'Country' ); ?>:</label></td>
					<td>
						<?php echo $this->lists['country']; ?>
					</td>
				</tr>
        <tr>
					<td class="key" valign="top">&nbsp;</td>
					<td>
						<button type="button" onclick="javascript:generateReport();">Generate Report</button>
						<button type="submit">Export Report</button>
					</td>
				</tr>
			</table>
			<div id="report_result"></div>
		</fieldset>
    <input type="hidden" name="task" value="export_csv" />
		<input type="hidden" name="view" value="reportrma" />
		<input type="hidden" name="option" value="com_atelman" />
		<input type="hidden" id="fieldSort" name="fieldSort" value="" />
		<input type="hidden" id="fieldSortDir" name="fieldSortDir" value="" />
		<?php echo JHTML::_( 'form.token' ); ?>
	</form>
	
</div>

<div class="clr"></div>