<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  
	JHTML::_('behavior.tooltip');
	JHTML::_('behavior.formvalidation');
	JHTML::_('behavior.calendar');
	
	//echo print_r($this->myenduserdata);
?>

<script type="text/javascript">
	var icon_err = '<img src="<?php echo JURI::root().'images/icon-error.png' ?>" />';
	var icon_good = '<img src="<?php echo JURI::root().'images/icon-correct.png' ?>" />';
	
	var row = 1;
	
	
	function myValidate(f) {
		if (document.formvalidator.isValid(f)) {
			return true; 
		}
   	else {
			var msg = 'Please insert following fields :\n';
			
			if($('email').hasClass('invalid')){msg += '\n- Empty / Invalid E-Mail Address';}
			
			/*var password = document.getElementById("code").value;
				var confirmPassword = document.getElementById("code2").value;
				if (password != confirmPassword) {
        msg += '\nPasswords do not match.';
			}*/
	  	//if($('customer_id').hasClass('invalid')){msg += '\n- Empty Company';}
	  	//if($('contact_name').hasClass('invalid')){msg += '\n- Empty Contact Name';}
			
			
			var stg = false;
 	  	$$('#RMARequestFormAdminForm .required').each(function(klass){
				if(!stg) {	
					
					if($(klass.id).hasClass('invalid')) {msg += '\n- Please fill all required fields (*) on RMA Request Items';stg = true;}
				}
			});
			alert(msg);
		}
   	return false;
	}
	
	function goSubmitRMA() {
		$('task').setProperty('value','insertRMADetail');
		$('RMARequestFormAdminForm').submit();
	}
	
</script>
<style type="text/css">
	input[type="text"]{ width:100%;}
	#company_list{position:absolute;width:300px;height:100px;overflow-y:auto;background:#fff;border:1px solid #ccc;}
	#company_complete{margin-top:5px;}
	table.admintable input[type="text"].disabled{background:#ccc;}
</style>

<form action="index.php" method="post" id="RMARequestFormAdminForm" name="adminForm" class="form-validate" onsubmit="return myValidate(this);">
	<div class="mc-form-frame">
		<div class="col width-70 mc-last-column">
			<fieldset class="adminform">
				<legend>Edit</legend>
				<table class="admintable mc-first-table">
					<tbody>
						<tr>
							<td class="key" width="200px"><label for="title">Company<span style="color:red;">*</span> :</label></td>
							<td><input id="ship_name" class="required" name="ship_name" value="<?php echo $this->myenduserdata->ship_name?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px" valign="top"><label for="title">Address:</label></td>
							<td><textarea name="ship_address1" id="ship_address1" style="width:100%;height:70px;"><?php echo $this->myenduserdata->ship_address1; ?></textarea></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">City</label></td>
							<td><input name="ship_city" id="ship_city" value="<?php echo $this->myenduserdata->ship_city ?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">ZIP/Postal Code</label></td>
							<td><input name="ship_zip" id="postal_code" value="<?php echo $this->myenduserdata->ship_zip ?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Country/Region</label></td>
							<td><input name="ship_country" id="country" value="<?php echo $this->myenduserdata->ship_country ?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Telephone:</label></td>
							<td><input id="telephone" name="ship_telephone" value="<?php echo $this->myenduserdata->ship_telephone ?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Fax:</label></td>
							<td><input id="fax" name="ship_fax" value="<?php echo $this->myenduserdata->ship_fax ?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">E-mail <span style="color:red;">*</span>:</label></td>
							<td>
								<input name="ship_email" id="email" class="required" value="<?php echo $this->myenduserdata->ship_email; ?>" type="text"><br>
								<!--Separate email addresses with a semicolon or semi-colon (;)<br>
								(e.g. 'username1@domain.com; username2@domain.com')-->
							</td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Contact Name:</label></td>
							<td><input name="contact_name" id="contact_name" value="<?php echo $this->myenduserdata->contact_name ?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Contact Telephone:</label></td>
							<td><input name="contact_telephone" id="contact_telephone" value="<?php echo $this->myenduserdata->contact_telephone?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Contact Mobile:</label></td>
							<td><input name="contact_mobile" id="contact_mobile" value="<?php echo $this->myenduserdata->contact_mobile ?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Contact Fax:</label></td>
							<td><input name="contact_fax" id="contact_fax" value="<?php echo $this->myenduserdata->contact_fax?>" type="text"></td>
						</tr>
						<!--<tr>
							<td class="key" width="200px"><label for="title">Contact Email:</label></td>
							<td><input id="contact_email" readonly="readonly" name="contact_email" value="<?php //echo $this->enduser_data['email'] ?>" type="text"></td>
						</tr>-->
					</tbody></table>
			</fieldset>
			<fieldset class="adminform">
				<legend>Edit Login ID or Password</legend>
				<table class="admintable mc-first-table">
					<tbody>
						<tr>
							<td class="key" width="200px" valign="top"><label for="title">Email ID</td>
							<td><?php echo $this->myenduserdata->username; ?></td>
						</tr>
						<tr>
							<td class="key" width="200px" valign="top"><label for="title">Password</label></td>
							<td><input name="code" id="code" value="" type="password" style="width:100%;"></td>
						</tr>
						<tr>
							<td class="key" width="200px" valign="top"><label for="title">Confirm Password</label></td>
							<td><input name="code2" id="code2" value="" type="password" style="width:100%;"></td>
						</tr>
					</tbody>
				</table>
			</fieldset>	
			<fieldset class="adminform">
				<div style="margin-bottom:20px;"><input type="submit" value="Submit" /><input type="button" value="Cancel" onclick="javascript:goSubmitRMA()" /></div>
				
				<!--<div>For assistance, please email to <a href="mailto:RMA@alliedtelesis.com.sg">RMA@alliedtelesis.com.sg</a></div>-->
			</fieldset>
		</div>
		<div class="clr"></div>
		<input name="id" id="end_user_id" value="<?php echo $this->myenduserdata->id ?>" type="hidden">
		<input name="task" id="task" value="saveEditEndUserForm" type="hidden">
		<input name="option" value="com_atelman" type="hidden">
		<?php echo JHTML::_( 'form.token' ); ?>
		</div>
			</form>			