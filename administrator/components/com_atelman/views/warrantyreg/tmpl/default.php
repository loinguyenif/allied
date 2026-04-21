<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	JToolBarHelper::title( JText::_( 'Warranty Registration Manager' ), 'user.png' );
	//JToolBarHelper::custom( 'logout', 'cancel.png', 'cancel_f2.png', 'Logout' );
	if($this->user->gid == 25) {
		//JToolBarHelper::addNewX('add','Upload CSV');
	}
	
	//JToolBarHelper::editListX();
	if($this->user->gid == 25) {	
		JToolBarHelper::addNewX('add','Add');
		JToolBarHelper::deleteList('Proceed to delete the selection?');
	}
	//JToolBarHelper::help( 'screen.users' );
?>
<script type="text/javascript">
	function exportToXLS() {
		$('task').setProperty('value','export_csv');
		document.adminForm.submit();
		$('task').setProperty('value','warrantyreg');
	}
</script>
<style type="text/css">
	table tr td{vertical-align:top;}
</style>
<?php if($this->user->gid != 24 && $this->user->gid != 23) : ?>
<?php
	$importisb = JRoute::_('index.php?option=com_atelman&task=warrantyreg&layout=importisb');
	$importisbdata = JRoute::_('index.php?option=com_atelman&task=warrantyreg&layout=importisbdata');
	$updatewarrantyreg = JRoute::_('index.php?option=com_atelman&task=warrantyreg&layout=updateregwarranty');
?>
<div style="border-bottom:1px solid #ccc;">
	<!--<div style="float:left;margin:0 0 10px 0;font-weight:bold;font-size:14px;"><a href="javascript:exportToXLS();">Export XLS</a></div>-->
	<div style="float:right;margin:0 0 10px 0;font-weight:bold;font-size:14px;"><a href="<?php echo $importisb ?>">Import isb.csv</a></div>
	<div style="float:right;margin:0 10px 10px 0;font-weight:bold;font-size:14px;"><a href="<?php echo $importisbdata ?>">Import isbdata.csv</a></div>
	<div style="float:right;margin:0 10px 10px 0;font-weight:bold;font-size:14px;"><a href="<?php echo $updatewarrantyreg ?>">Update Warranty Registration</a></div>
	<div style="clear:both"></div>
</div>
<?php endif; ?>

<form action="index.php?option=com_atelman&task=warrantyreg" method="post" name="adminForm">
	<table>
		<tr>
			<td width="100%">
				<?php echo JText::_( 'COM_ATELMAN_PO_NO' ) . ' / '.JText::_( 'COM_ATELMAN_SO_NO' ); ?>:<br />
				<input type="text" name="search" id="search" value="<?php echo htmlspecialchars($this->lists['search']);?>" class="text_area" style="width:150px;" /><br />
				<?php echo JText::_( 'COM_ATELMAN_PRODUCT_NO').' / '. JText::_( 'COM_ATELMAN_MODEL_NO' ).' / '.JText::_( 'COM_ATELMAN_SERIAL_NO' ); ?>:<br />
				<input type="text" name="search2" id="search2" value="<?php echo htmlspecialchars($this->lists['search2']);?>" class="text_area" style="width:150px;" /><br />
				<button onclick="this.form.submit();"><?php echo JText::_( 'Go' ); ?></button>
				<button onclick="document.getElementById('search').value='';document.getElementById('search2').value='';this.form.submit();"><?php echo JText::_( 'Reset' ); ?></button>
			</td>
			<td nowrap="nowrap">
				<?php echo ($this->user->gid == 25 || $this->user->gid == 34) ? $this->lists['countries']:'';?>
				<?php echo ($this->user->gid == 25 || $this->user->gid == 34) ? $this->lists['companies']:'';?>
				<?php echo $this->lists['expiry_month'];?>
			</td>
		</tr>
	</table>
	
	<table class="adminlist" cellpadding="1">
		<thead>
			<tr>
				<th width="2%" class="title">
					<?php echo JText::_( 'NUM' ); ?>
				</th>
				<th width="3%" class="title">
					<input type="checkbox" name="toggle" value="" onclick="checkAll(<?php echo count($this->items); ?>);" />
				</th>
				
				<th width="10%" class="title" >
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_PRODUCT_NO') , 'p.product_no', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="15%" class="title" >
					<?php echo JHTML::_('grid.sort',  JText::_( 'COM_ATELMAN_MODEL_NO'), 'p.model_no', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="10%" class="title" >
					<?php echo JHTML::_('grid.sort',  JText::_( 'COM_ATELMAN_SERIAL_NO'), 'w.serial_no', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="10%" class="title" >
					<?php echo JHTML::_('grid.sort',  JText::_( 'COM_ATELMAN_SERIAL_NO_2'), 'w.serial_no_2', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="2%" class="title">
					<?php echo JHTML::_('grid.sort',   'Extended Warranty <br />(Months)', 'w.extended_warranty', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="7%" class="title">
					<?php echo JHTML::_('grid.sort',   'Expiry Date', 'real_expiry_date', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th class="title">
					<?php echo JHTML::_('grid.sort',   'Customer', 'u.username', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
			</tr>
		</thead>
		<tfoot>
			<tr>
				<td colspan="10">
					<?php echo $this->pagination->getListFooter(); ?>
				</td>
			</tr>
		</tfoot>
		<tbody>
			<?php
				$k = 0;
				for ($i=0, $n=count( $this->items ); $i < $n; $i++)
				{
					$row 	=& $this->items[$i];
					
					/*$img 	= $row->block ? 'publish_x.png' : 'tick.png';
						$task 	= $row->block ? 'unblock' : 'block';
						$alt 	= $row->block ? JText::_( 'Enabled' ) : JText::_( 'Blocked' );
					*/
					$link 	= 'index.php?option=com_atelman&amp;task=warrantyreg&amp;layout=edit&amp;cid='. $row->id. '';
					
					/*
						if ($row->lastvisitDate == "0000-00-00 00:00:00") {
						$lvisit = JText::_( 'Never' );
						} else {
						$lvisit	= JHTML::_('date', $row->lastvisitDate, '%Y-%m-%d %H:%M:%S');
						}
					*/
				?>
				<tr class="<?php echo "row$k"; ?>">
					<td>
						<?php echo $i+1+$this->pagination->limitstart;?>
					</td>
					<td>
						<?php echo JHTML::_('grid.id', $i, $row->id ); ?>
					</td>
					<td align="center">
						<?php echo (($row->replacement_pn)?$row->replacement_pn:$row->product_no); ?>
					</td>
					<td align="center">
						<?php echo (($row->replacement_pn)?$row->model_no2:$row->model_no); ?>
					</td>
					<td align="center">
						<a href="<?php echo $link ?>">
							<?php echo ($row->serial_no)?$row->serial_no:'N/A'; ?>
						</a>
					</td>
					<td align="center">
						<?php echo ($row->serial_no_2)?$row->serial_no_2:'N/A'; ?>
					</td>
					<td align="center">
						<?php echo $row->extended_warranty; ?>
					</td>
					<td align="center">
						<?php echo date("d/m/Y",strtotime($row->real_expiry_date))?>
					</td>
					<td align="center">
						<?php if($row->customer_id) : ?>
						<?php echo ($row->company_name)?$row->company_name:'No Company Name' ?>
						<?php else : ?>
						N/A
						<?php endif; ?>
					</td>
					
				</tr>
				<?php
					$k = 1 - $k;
				}
			?>
		</tbody>
	</table>
	<input type="hidden" id="filter_purchase_year" name="filter_purchase_year" value="<?php echo $this->purchase_year ?>" />
	<input type="hidden" name="option" value="com_atelman" />
	<input type="hidden" id="task" name="task" value="warrantyreg" />
	<input type="hidden" name="view" value="warrantyreg" />
	<input type="hidden" name="boxchecked" value="0" />
	<input type="hidden" name="filter_order" value="<?php echo $this->lists['order']; ?>" />
	<input type="hidden" name="filter_order_Dir" value="<?php echo $this->lists['order_Dir']; ?>" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>					