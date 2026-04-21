<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  JHTML::_('behavior.tooltip');  ?>

<?php
	JToolBarHelper::title( JText::_( 'Product Manager' ), 'user.png' );
	//JToolBarHelper::custom( 'logout', 'cancel.png', 'cancel_f2.png', 'Logout' );
	JToolBarHelper::deleteList('Proceed to delete the selection?');
	//JToolBarHelper::editListX();
	JToolBarHelper::addNewX('upload','Upload CSV');
	JToolBarHelper::addNewX('add','Add');
	//JToolBarHelper::help( 'screen.users' );
	//echo '<a class="toolbar" href="javascript:if(confirm(\''.JText::_( 'WARNRESTORE' ).'\')){ submitbutton(\'restore\');}">Test</a>';
?>

<form action="index.php?option=com_atelman&task=product" method="post" name="adminForm">
	<table>
		<tr>
			<td width="100%">
				<?php echo JText::_( 'COM_ATELMAN_PRODUCT_NO' ). ' / '.  JText::_( 'COM_ATELMAN_MODEL_NO' ).' / '.JText::_( 'COM_ATELMAN_PRODUCT_DESCRIPTION' ); ?>:
				<input type="text" name="search" id="search" value="<?php echo htmlspecialchars($this->lists['search']);?>" class="text_area" onchange="document.adminForm.submit();" />
				<button onclick="this.form.submit();"><?php echo JText::_( 'Go' ); ?></button>
				<button onclick="document.getElementById('search').value='';this.form.getElementById('filter_type').value='0';this.form.getElementById('filter_logged').value='0';this.form.submit();"><?php echo JText::_( 'Reset' ); ?></button>
			</td>
			<td nowrap="nowrap">
				<?php //echo $this->lists['type'];?>
				<?php //echo $this->lists['logged'];?>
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
				<th width="20%" class="title" >
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_PRODUCT_NO' ), 'p.product_no', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="20%" class="title" nowrap="nowrap">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_MODEL_NO' ), 'p.model_no', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="40%" class="title">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_PRODUCT_DESCRIPTION' ), 'p.product_name', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
                <th width="10%" class="title">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_WARRANTY2' ), 'p.warranty', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
				<th width="" class="title">
					<?php echo JHTML::_('grid.sort',   JText::_( 'COM_ATELMAN_WARRANTY_PREVIOUSLY' ), 'p.is_previous3years', @$this->lists['order_Dir'], @$this->lists['order'] ); ?>
				</th>
			</tr>
		</thead>
		<tfoot>
			<tr>
				<td colspan="7">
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
				$link 	= 'index.php?option=com_atelman&amp;task=product&amp;layout=edit&amp;cid='. $row->id. '';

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
				<td align="center">
					<?php echo JHTML::_('grid.id', $i, $row->id ); ?>
				</td>
				<td align="center">
					<a href="<?php echo $link; ?>">
						<?php echo $row->product_no; ?></a>
				</td>
				<td align="center">
					<?php echo $row->model_no; ?>
				</td>
				<td align="center">
					<?php echo $row->product_name ?>
				</td>
				<td align="center">
					<?php echo $row->warranty; ?>
				</td>
				<td align="center">
					<?php echo ($row->is_previous3years)?'36':'-'; ?>
				</td>
			</tr>
			<?php
				$k = 1 - $k;
				}
			?>
		</tbody>
	</table>

	<input type="hidden" name="option" value="com_atelman" />
	<input type="hidden" name="task" value="product" />
    <input type="hidden" name="view" value="product" />
	<input type="hidden" name="boxchecked" value="0" />
	<input type="hidden" name="filter_order" value="<?php echo $this->lists['order']; ?>" />
	<input type="hidden" name="filter_order_Dir" value="<?php echo $this->lists['order_Dir']; ?>" />
	<?php echo JHTML::_( 'form.token' ); ?>
</form>