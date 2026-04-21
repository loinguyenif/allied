<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	JToolBarHelper::title( JText::_( 'System Logs' ), 'user.png' );
	//JToolBarHelper::custom( 'logout', 'cancel.png', 'cancel_f2.png', 'Logout' );
	//JToolBarHelper::deleteList('Proceed to delete the selection?');
	//JToolBarHelper::editListX();
	//JToolBarHelper::addNewX('add','Add');
	//JToolBarHelper::help( 'screen.users' );
	//echo '<a class="toolbar" href="javascript:if(confirm(\''.JText::_( 'WARNRESTORE' ).'\')){ submitbutton(\'restore\');}">Test</a>';
?>

<form action="index.php?option=com_atelman&task=logs" method="post" name="adminForm">
	<table>
		<tr>
			<td width="100%">
				<?php echo JText::_( 'COM_ATELMAN_ACTION_BY' ); ?>:
				<input type="text" name="search" id="search" value="<?php echo htmlspecialchars($this->lists['search']);?>" class="text_area" onchange="document.adminForm.submit();" />
				<button onclick="this.form.submit();"><?php echo JText::_( 'Go' ); ?></button>
				<button onclick="document.getElementById('search').value='';this.form.getElementById('filter_type').value='0';this.form.getElementById('filter_logged').value='0';this.form.submit();"><?php echo JText::_( 'Reset' ); ?></button>
			</td>
			<td nowrap="nowrap">
				<?php //echo $this->lists['type'];?>
				<?php //echo $this->lists['logged'];?>
				<a href="index.php?option=com_atelman&task=export_logs&filter_order=<?php echo $this->lists['order']; ?>&filter_order_Dir=<?php echo $this->lists['order_Dir']; ?>">Export</a>
			</td>
		</tr>
	</table>

	<table class="adminlist" cellpadding="1">
		<thead>
			<tr>
				<th width="2%" class="title">
					<?php echo JText::_( 'NUM' ); ?>
				</th>
				<!--<th width="3%" class="title">
					<input type="checkbox" name="toggle" value="" onclick="checkAll(<?php echo count($this->items); ?>);" />
				</th>-->
				<th width="15%" class="title">
					<?php echo JHTML::_('grid.sort',   JText::_( ' Action Date' ), 'l.action_date', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="10%" class="title" >
					<?php echo JHTML::_('grid.sort',   JText::_( ' Module ' ), 'l.section', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="10%" class="title" nowrap="nowrap">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_ACTION_TYPE' ), 'l.action_type', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="10%" class="title">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_ACTION_BY' ), 'u.name', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="50%" class="title">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_REMARKS' ), 'l.remarks', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				
				<th class="title" width="10%">
					&nbsp;
				</th>
			</tr>
		</thead>
		<tfoot>
			<tr>
				<td colspan="8">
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
				
				$link = '';
				$detail_link = 'index.php?option=com_atelman&task=logs&layout=edit&cid='.$row->id;

				if($row->which_id > 0) {
				
					switch($row->section ) {
						case 'RMA_ITEM':
							$link 	= 'index.php?option=com_atelman&amp;task=rmarequest&amp;layout=edit&amp;cid='. $row->which_id. '';
							break;
						
						case 'WARRANTY_REG_ITEM' :
							$link 	= 'index.php?option=com_atelman&task=warrantyreg&layout=edit&cid='.$row->which_id;
							break;
						
						case 'PRODUCT_ITEM' :
							$link 	= 'index.php?option=com_atelman&task=product&layout=edit&cid='.$row->which_id;
							break;
						
						case 'CUSTOMER' :
							$link 	=	'index.php?option=com_users&task=edit&view=user&cid[]='.$row->which_id;
							break;
							
						case 'COUNTRY_ITEM' : 
							$link		=	'index.php?option=com_atelman&task=country&layout=edit&cid='.$row->which_id;
							break;
						default :
					
						break;
					}
					
				}
				/*if ($row->lastvisitDate == "0000-00-00 00:00:00") {
					$lvisit = JText::_( 'Never' );
				} else {
					$lvisit	= JHTML::_('date', $row->lastvisitDate, '%Y-%m-%d %H:%M:%S');
				}*/
			?>
			<tr class="<?php echo "row$k"; ?>">
				<td>
					<?php echo $i+1+$this->pagination->limitstart;?>
				</td>
				<?php /*<td align="center">
					<?php echo JHTML::_('grid.id', $i, $row->id ); ?>
				</td>
				*/ ?>
				<td align="center">
					<?php echo ($row->action_date)?$row->action_date:''; ?>
				</td>
				<td align="center">
					<a href="<?php echo $detail_link; ?>">
						<?php echo $row->section; ?></a>
				</td>
				<td align="center">
					<?php echo $row->action_type; ?>
				</td>
				<td align="center">
					<?php echo $row->name ?>
				</td>
				<td>
					<?php echo $row->remarks ?>
				</td>
				
				<td>
					<?php if($link) : ?>
					<a href="<?php echo $link ?>">Details</a>
					<?php endif; ?>
				</td>
			</tr>
			<?php
				$k = 1 - $k;
				}
			?>
		</tbody>
	</table>

	<input type="hidden" name="option" value="com_atelman" />
	<input type="hidden" name="task" value="logs" />
    <input type="hidden" name="view" value="logs" />
	<input type="hidden" name="boxchecked" value="0" />
	<input type="hidden" name="filter_order" value="<?php echo $this->lists['order']; ?>" />
	<input type="hidden" name="filter_order_Dir" value="<?php echo $this->lists['order_Dir']; ?>" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>