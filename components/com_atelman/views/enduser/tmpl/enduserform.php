<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php  
	JHTML::_('behavior.tooltip');  
	JHTML::_('behavior.formvalidation');
	JHTML::_('behavior.calendar');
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
	
	function logoutEndUser() {
		$('task').setProperty('value','cancelEndUser');
		$('RMARequestFormAdminForm').submit();
	}
	
	function searchCompany() {
		
		var foo = new Date; // Generic JS date object
		var unixtime_ms = foo.getTime();
		var value = $('company').value;
		var search_by = $('search_by').value;
		
		$('company_list').setStyle('display','none');
		
		var url = 'index.php?option=com_atelman&task=ajax&r=' + unixtime_ms;	
		
		var req = new Ajax(url, {
			data		: 	
			{
				'section' 		: 	'getCompany',
				'search_by'		:		search_by,
				'keyword'		  :	  value
			},
			method		: "post",
			onSuccess	: function(data) {
				
				var obj1 		= 	Json.evaluate(data);
				var status		=	obj1.status;
				var data		=	obj1.data;
				
				if(status) { // true, load the data in
					$('company_list').setHTML(data);
					$('company_list').setStyle('display','block');
				} 
				else 
				{
					$('company_list').setHTML('');
				}
				
			},
			evalScripts : true
		}).request();		
	}
	
	function chooseCompany(customer_id, company_name) {
		$('company_complete').setProperty('value', company_name);
		$('customer_id').setProperty('value', customer_id);
		$('company_list').setHTML('');
		$('company_list').setStyle('display','none');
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
				<legend>End User Account Creation</legend>
				<table class="admintable mc-first-table">
					<tbody>
						<tr>
							<td class="key mc-first-cell" width="200px" valign="top"><label for="title">Search by:</label></td>
							<td class="mc-last-cell" width="300px">
								<select id="search_by" name="search_by" placeholder="Search" type="text" style="width:100%;">
									<!--<option value="company">Company</option>-->
									<option value="serial_no">Serial No.</option>
								</select>
							</td>
						</tr>
						<tr>
							<td class="key mc-first-cell" width="200px" valign="top"><label for="title">Keyword Search :</label></td>
							<td class="mc-last-cell" width="300px">
								<input id="company" name="company_search" placeholder="Search" value="" type="text" style="width:73%;"><?php //echo $this->companiesHTML; ?><input type="button" onclick="javascript:searchCompany();" value="Search!" />
								<div class="company_listing" id="company_list" style="display:none;"><!-- ajax company listing --></div>
							</td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Distributor<span style="color:red;">*</span> :</label></td>
							<td>
								<input id="company_complete" style="background:#aaa;" readonly="readonly" class="required" name="company_complete" value="<?php echo $this->enduser_data['company_complete']?>" type="text">
								<input type="hidden" id="customer_id" class="inputbox required" name="customer_id" value="<?php echo $this->enduser_data['customer_id']?>" />
							</td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Company<span style="color:red;">*</span> :</label></td>
							<td><input id="ship_name" class="required" name="ship_name" value="<?php echo $this->enduser_data['ship_name']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px" valign="top"><label for="title">Address:</label></td>
							<td><textarea name="ship_address1" id="ship_address1" style="width:100%;height:70px;"><?php echo $this->enduser_data['ship_address1']?></textarea></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">City</label></td>
							<td><input name="ship_city" id="ship_city" value="<?php echo $this->enduser_data['ship_city']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">ZIP/Postal Code</label></td>
							<td><input name="ship_zip" id="postal_code" value="<?php echo $this->enduser_data['ship_zip']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Country/Region</label></td>
							<td><input name="ship_country" id="country" value="<?php echo $this->enduser_data['ship_country']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Telephone:</label></td>
							<td><input id="telephone" name="ship_telephone" value="<?php echo $this->enduser_data['ship_telephone']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Fax:</label></td>
							<td><input id="fax" name="ship_fax" value="<?php echo $this->enduser_data['ship_fax']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">E-mail <span style="color:red;">*</span>:</label></td>
							<td>
								<input name="ship_email" id="email" class="required" value="<?php echo $this->enduser_data['ship_email'] ?>" type="text"><br>
								<!--Separate email addresses with a semicolon or semi-colon (;)<br>
								(e.g. 'username1@domain.com; username2@domain.com')-->
							</td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Contact Name:</label></td>
							<td><input name="contact_name" id="contact_name" value="<?php echo $this->enduser_data['contact_name']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Contact Telephone:</label></td>
							<td><input name="contact_telephone" id="contact_telephone" value="<?php echo $this->enduser_data['contact_telephone']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Contact Mobile:</label></td>
							<td><input name="contact_mobile" id="contact_mobile" value="<?php echo $this->enduser_data['contact_mobile']?>" type="text"></td>
						</tr>
						<tr>
							<td class="key" width="200px"><label for="title">Contact Fax:</label></td>
							<td><input name="contact_fax" id="contact_fax" value="<?php echo $this->enduser_data['contact_fax']?>" type="text"></td>
						</tr>
						<!--<tr>
							<td class="key" width="200px"><label for="title">Contact Email:</label></td>
							<td><input id="contact_email" readonly="readonly" name="contact_email" value="<?php //echo $this->enduser_data['email'] ?>" type="text"></td>
						</tr>-->
					</tbody></table>
			</fieldset>
			<fieldset class="adminform">
				<legend>Login ID</legend>
				<table class="admintable mc-first-table">
					<tbody>
						<tr>
							<td class="key" width="200px" valign="top"><label for="title">Email ID</label><span style="color:red;">*</span></td>
							<td><input name="username" id="username" class="required" value="" type="text" style="width:100%;"></td>
						</tr>
						<tr>
							<td class="key" width="200px" valign="top"><label for="title">Password</label><span style="color:red;">*</span></td>
							<td><input name="code" id="code" class="required" value="" type="password" style="width:100%;"></td>
						</tr>
						<tr>
							<td class="key" width="200px" valign="top"><label for="title">Confirm Password</label><span style="color:red;">*</span></td>
							<td><input name="code2" id="code2" class="required" value="" type="password" style="width:100%;"></td>
						</tr>
					</tbody>
				</table>
			</fieldset>	
			<fieldset class="adminform">
				<div style="margin-bottom:20px;"><input type="submit" value="Submit" /><input type="button" value="Cancel" onclick="javascript:logoutEndUser()" /></div>
				
				<!--<div>For assistance, please email to <a href="mailto:RMA@alliedtelesis.com.sg">RMA@alliedtelesis.com.sg</a></div>-->
			</fieldset>
		</div>
		<div class="clr"></div>
		<input name="task" id="task" value="saveEndUserForm" type="hidden">
		<input name="option" value="com_atelman" type="hidden">
		<?php echo JHTML::_( 'form.token' ); ?>
		</div>
			</form>			