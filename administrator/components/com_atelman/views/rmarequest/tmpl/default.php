<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	$db = JFactory::getDBO();

	JToolBarHelper::title( JText::_( 'RMA Management' ), 'user.png' );
	if($this->user->gid == 25 || $this->user->gid == 31 || $this->user->gid == 32) : 
	JToolBarHelper::custom('updatermapage', 'save-new.png', 'save-new_f2.png', 'Update', true);
	endif;
	
	if($this->user->gid == 25) :
	JToolBarHelper::deleteList('Proceed to delete the selection?');
	endif;
	//JToolBarHelper::editListX();
	
	/*if ($this->user->gid == '24') : // if distributor, they can add RMA
	JToolBarHelper::addNewX();
	endif;
	*/
	
	//JToolBarHelper::help( 'screen.users' );
	$export_link = 'index.php';
	$submit_rma_req_link	= 'index.php?option=com_atelman&amp;task=rmarequest&amp;layout=submitrma';
	$check_rma_req_link	= 'index.php?option=com_atelman&amp;task=rmarequest&amp;layout=checkrma';
	
?>
<script type="text/javascript">
	function exportToXLS() {
		$('task').setProperty('value','export_csv');
		document.adminForm.submit();
		$('task').setProperty('value','rmarequest');
	}
</script>
<div style="margin:10px 0;font-weight:bold;font-size:14px;float:left">
<?php if($this->user->gid == 25 || $this->user->gid == 33 || $this->user->gid == 34) : ?>
	<a href="javascript:void(0);" onclick="javascript:exportToXLS();">Export XLS</a>
<?php endif; ?>
<?php if($this->user->gid == 25 || $this->user->gid == 33) : ?>
	&nbsp;/&nbsp;
	<a href="index.php?option=com_atelman&task=rmarequest&layout=importrma">Import CSV</a>
<?php endif; ?>
</div>
<?php if($this->user->gid < 31 || $this->user->gid == 34) : ?>
<div style="float:right;margin:10px 0;font-weight:bold;font-size:14px;">
	<a href="<?php echo $submit_rma_req_link ?>">Submit RMA Request</a>&nbsp;/&nbsp;<a href="<?php echo $check_rma_req_link ?>">Check RMA Request</a>
</div>
<?php endif; ?>
<div style="clear:both"></div>
<form action="index.php?option=com_atelman&task=rmarequest" method="post" name="adminForm">
	<table>
		<tr>
			<td width="100%">
				<?php echo JText::_( 'COM_ATELMAN_RMA_NO'). ' / '. JText::_( 'COM_ATELMAN_PRODUCT_NO' ).' / '. JText::_( 'COM_ATELMAN_MODEL_NO' ) .' / '. JText::_( 'COM_ATELMAN_SERIAL_NO' ) ?>:<Br />
				<input type="text" style="width:180px;" name="search" id="search" value="<?php echo htmlspecialchars($this->lists['search']);?>" class="text_area" onchange="document.adminForm.submit();" />
				<button onclick="this.form.submit();"><?php echo JText::_( 'Go' ); ?></button>
				<button onclick="document.getElementById('search').value='';this.form.getElementById('filter_type').value='0';this.form.getElementById('filter_logged').value='0';this.form.submit();"><?php echo JText::_( 'Reset' ); ?></button>
			</td>
			<td nowrap="nowrap">
				<?php echo $this->lists['status'];?>
				<?php echo ($this->user->gid == 25 || $this->user->gid == 31 || $this->user->gid == 32 || $this->user->gid == 34 || $this->user->gid == 35)?$this->lists['countries']:'';?>
				<?php echo ($this->user->gid == 25 || $this->user->gid == 23 ||$this->user->gid == 31 || $this->user->gid == 32 || $this->user->gid == 34 || $this->user->gid == 35)?$this->lists['companies']:'';?>
			</td>
		</tr>
	</table>
	
	<table class="adminlist" cellpadding="1">
		<thead>
			<tr>
				<th width="2%" class="title">
					<?php echo JText::_( 'NUM' ); ?>
				</th>
				<?php if($this->user->gid != 35) : ?>
				<th width="3%" class="title">
					<input type="checkbox" name="toggle" value="" onclick="checkAll(<?php echo count($this->items); ?>);" />
				</th>
				<?php endif; ?>
				
				<th width="8%" class="title" >
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_RMA_NO' ), 'r.rmacode', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="10%" class="title" nowrap="nowrap">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_PRODUCT_NO' ), 'p.product_no', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="20%" class="title" nowrap="nowrap">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_MODEL_NO' ), 'p.model_no', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="10%" class="title">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_SERIAL_NO' ), 'r.requested_sn', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="10%" class="title">
					<?php echo JHTML::_('grid.sort',   'Status', 'r.status', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<?php if ($this->user->gid == 25 || $this->user->gid == 31 || $this->user->gid == 32 || $this->user->gid == 34 || $this->user->gid == 35) : // if super admin  or Store or Logistics or Supervisor or Finance ?>
				<th width="25%" class="title">
					<?php echo JHTML::_('grid.sort',   'Company', 'rr.fullname', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<?php endif; ?>
				
				<?php if ($this->user->gid == 23) : // if manager ?>
				<th width="25%" class="title">
					<?php echo JHTML::_('grid.sort',   'Distributor', 'distributor_name', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<?php endif; ?>
				
				<th class="title">
					<?php echo JHTML::_('grid.sort',   'Request Date', 'r.created_date', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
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
					
					$warranty_link 	= 'index.php?option=com_atelman&amp;task=warrantyreg&amp;layout=edit&cid='. $row->warranty_item_id;
					$status_link = 'index.php?option=com_atelman&amp;task=rmarequest&amp;layout=edit&amp;cid='. $row->id;
					/*if ($row->lastvisitDate == "0000-00-00 00:00:00") {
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
					<?php if($this->user->gid != 35) : ?>
					<td>
						<?php echo JHTML::_('grid.id', $i, $row->id ); ?>
					</td>
					<?php endif; ?>
					<td align="center">
						<a href="<?php echo $status_link ?>"  class="hasTip" title="Edit RMA :: <?php echo ($row->rmacode)?$row->rmacode:'N/A'; ?>">
						<?php echo ($row->rmacode)?$row->rmacode:'N/A'; ?>
						</a>	
					</td>
					<td align="center">
						<?php echo $row->product_no; ?>
					</td>
					<td align="center">
						<?php echo $row->model_no; ?>
					</td>
					<td align="center">
						<?php echo $row->requested_sn ?>
					</td>
					<td align="center">
						<?php echo $this->rmastatus[$row->status]; ?>
					</td>
					<?php if ($this->user->gid == 25 || $this->user->gid == 31 || $this->user->gid == 32 || $this->user->gid == 34 || $this->user->gid == 35) : // if super admin or Store or Supervisor or Finance ?>
					<td align="center">
            <?php echo $row->customer_name; ?>
					</td>
					<?php endif; ?>
					
					<?php if ($this->user->gid == 23) : // if managers ?>
					<td align="center">
            <?php echo $row->distributor_name; ?>
					</td>
					<?php endif; ?>
					
					<td align="center">
						<?php echo date("d/m/Y",strtotime($row->created_date)); ?>
					</td>
				</tr>
				<?php
					$k = 1 - $k;
				}
			?>
		</tbody>
	</table>
	
	<input type="hidden" name="option" value="com_atelman" />
	<input type="hidden" id="task" name="task" value="rmarequest" />
	<input type="hidden" name="view" value="rmarequest" />
	<input type="hidden" name="boxchecked" value="0" />
	<input type="hidden" name="filter_order" value="<?php echo $this->lists['order']; ?>" />
	<input type="hidden" name="filter_order_Dir" value="<?php echo $this->lists['order_Dir']; ?>" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>