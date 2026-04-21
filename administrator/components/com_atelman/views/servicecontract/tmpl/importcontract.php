<?php 
	
	defined('_JEXEC') or die('Restricted access'); 
	JHTML::_('behavior.tooltip');  
	JHTML::_('behavior.formvalidation');
	
	JToolBarHelper::title( JText::_( 'Service Contract Import'), 'user.png' );
	
	if($this->user->gid == 25) : 
	//JToolBarHelper::save();
	//JToolBarHelper::apply();
	endif; 
	
	JToolBarHelper::cancel();
	
	$user = JFactory::getUser();

?>

<script type="text/javascript">
	window.addEvent('domready', function(){
	});
</script>
<?php if($this->user->gid == 25) :  ?>
<div style="margin-bottom:20px;">
	
</div>
<?php endif; ?>
<form action="index.php" method="post" name="adminForm" enctype="multipart/form-data" class="form-validate">
	<div class="col width-55">
		
		<fieldset class="adminform">
			<legend><?php echo JText::_( 'Service Contract Import') ?></legend>
			<div style="margin-bottom:20px;">Note : Files must be in CSV Format</div>
			<div style="margin-bottom:20px;">
				Column A : Service Contract No. <br />
				Column B : PO Number <br />
				Column C : Client Name <br />
				Column D : Service Type <br />
				Column E : Length Cover <br />
				Column F : Model No <br />
				Column G : Serial No <br />
				Column H : Expiry Date <br />
				Column I : Start Date <br /><br />
				
				System will check "Column A", <br />
				If not exist, it will insert record from A-G,I Column<br />
				Otherwise, it will update record from B-G,I Column <br />
				<br />
				For Column G, it will always insert record.<br />
			</div>
			<table class="admintable" style="margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid #ccc;">
				<tr id="fileUploadStatus">
					<td class="key" valign="top">
						<label for="title">
							<?php echo JText::_( 'Files' ); ?>:
						</label>
					</td>
					<td>
						<input type="file" id="" name="servicecontractfile" value="" /><br /><br />
					</td>	
				</tr>
				
				<tr>
					<td class="key">
						<label for="title">
							&nbsp;
						</label>
					</td>
					<td>
						<input type="submit" value="Import!" />
					</td>
				</tr>
			</table>	
			
		</fieldset>
		
	</div>
	<div class="clr"></div>
	<input type="hidden" id="task" name="task" value="servicecontractimport" />
	<input type="hidden" name="view" value="servicecontract" />
	<input type="hidden" name="option" value="com_atelman" />
	<?php echo JHTML::_( 'form.token' ); ?>
	</form>
