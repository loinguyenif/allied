<?php
/**
* @version		$Id: poll.php 10752 2008-08-23 01:53:31Z eddieajau $
* @package		Joomla
* @subpackage	Polls
* @copyright	Copyright (C) 2005 - 2008 Open Source Matters. All rights reserved.
* @license		GNU/GPL, see LICENSE.php
* Joomla! is free software. This version may have been modified pursuant
* to the GNU General Public License, and as distributed it includes or
* is derivative of works licensed under the GNU General Public License or
* other free or open source software licenses.
* See COPYRIGHT.php for copyright notices and details.
*/

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die( 'Restricted access' );

jimport( 'joomla.application.component.model' );


class ATelmanModelAtelmails extends JModel
{
	function __construct()
	{
		global $mainframe;

		parent::__construct();

		
	}
	
	function sendmail($section,  $id, $whois = 'admin') {
		
		global $mainframe;
		
		$post		=	JRequest::get( 'post' );

		$mail 			=&	JFactory::getMailer();
		$db 			= 	JFactory::getDBO();	
		
		$recipients = array();
		$bcc_recipients = array();
		
		switch($whois) {
			case 'admin' : 
				//get all super administrator
				$query = 'SELECT name, email, sendEmail' .
						' FROM #__users' .
						' WHERE LOWER( usertype ) = "super administrator"';
					$db->setQuery( $query );
					$super_administrator = $db->loadObjectList();

				// get superadministrators id
				foreach ( $super_administrator as $r )
				{
					if ($r->sendEmail)
					{
						array_push($recipients, $r->email);
					}
				}
				
				if($section == 'rma_request') {
					array_push($bcc_recipients, 'RMA-AsiaPacific@alliedtelesis.com.sg');
				}
				
				break;
			case 'submitter':	
				// email to submitted user
				array_push($recipients, $post['email']);
				break;
			case 'distributor': // must by customer_id , see below on rma request
			
				if($section == 'rma_request') {
					
					$query = " SELECT u.email FROM #__at_rma_items AS r "
						.	" LEFT JOIN #__at_warranty_items AS w ON w.id = r.warranty_item_id "
						.	" LEFT JOIN #__users AS u ON w.customer_id = u.customer_id "
						.	" WHERE r.rma_request_id = '$id' ";
						
						$db->setQuery( $query );
						$distemails = $db->loadObjectList();
					
					foreach($distemails as $em ) :
						array_push($recipients, $em->email);
					endforeach;
				}
				break;
			default:
				return;
				break;
		}
		
		// helper
		$helper	= new ATelmanHelper();
		
		$body			=	'<img src="cid:logo_id" alt="logo" /><br />';
		
		switch($section) {
			case 'warranty_reg':
			
				$query = " SELECT country_name FROM #__at_world_countries WHERE country_code = '".$post['country']."' ";
					$db->setQuery( $query );
					$country_nm = $db->loadResult();
					
				$subject 		=	$mainframe->getCfg('sitename').' - Your Submission Warranty has been submitted';
				
				$body	.= '<div style="margin:10px 0;">Your Warranty Register as :</div>';
				$body	.= '<table cellpadding=1 cellspacing=1 border=1 style="padding:10px 0;">';
				$body	.= '<tr><td>First Name</td><td>'.$post['first_name'].'</td></tr>';
				$body	.= '<tr><td>Last Name</td><td>'.$post['last_name'].'</td></tr>';
				$body	.= '<tr><td>Address</td><td>'.$post['address'].'</td></tr>';
				$body	.= '<tr><td>City</td><td>'.$post['city'].'</td></tr>';
				$body	.= '<tr><td>Postal Code</td><td>'.$post['postal_code'].'</td></tr>';
				$body	.= '<tr><td>Country</td><td>'.$country_nm.'</td></tr>';
				$body	.= '<tr><td>Telephone</td><td>'.$post['telephone'].'</td></tr>';
				$body	.= '<tr><td>Fax</td><td>'.$post['fax'].'</td></tr>';
				$body	.= '<tr><td>Email</td><td>'.$post['email'].'</td></tr>';
				$body	.= '<tr><td>Company Name</td><td>'.$post['company_name'].'</td></tr>';
				$body	.= '<tr><td>Job Title</td><td>'.$post['job_title'].'</td></tr>';
				$body	.= '</table>';
				$body	.= '<div style="margin:10px 0;">Your Warranty Items are</div>';
				
				$products_total = count($post['product_id']);
				
				$query = " SELECT COUNT(id) FROM #__at_warranty_items WHERE warranty_id = '$id' ";
					$db->setQuery( $query );
					$products_total = $db->loadResult();
				
				for($i = 0;$i < $products_total;$i++) {
					
					$body	.= '<table cellpadding=1 cellspacing=1 border=1 style="padding:10px 0;">';
					$body 	.= '<tr><td>Part Number</td><td>'.$helper->getItemById('products',$post['product_id'][$i])->product_no.'</td></tr>';
					$body 	.= '<tr><td>Serial Number</td><td>'.$post['serial_no'][$i].'</td></tr>';
					$body 	.= '<tr><td>Purchase Date</td><td>'.$post['purchase_date'][$i].'</td></tr>';
					$body 	.= '<tr><td>Purchase From</td><td>'.$helper->getItemById('companies',$post['purchase_from'][$i])->company_name.'</td></tr>';
					$body 	.= '<tr><td>Purchase Country</td><td>'.$helper->getItemById('countries',$post['purchase_country'][$i])->country.'</td></tr>';
					$body 	.= '<tr><td>Comments</td><td>'.$post['comments'][$i].'</td></tr>';
					$body	.= '</table>';
					
				}
				
			break;
			case 'rma_request':
			
				if($whois == 'submitter') {
					$subject =	$mainframe->getCfg('sitename').' - Your RMA Request has been submitted';
					$body .= '<div style="margin:10px 0;">Thank you for your submission. Our Partner / Distributor will get you back as soon as possible.</div>';
				} else if($whois == 'admin') {
					$subject =	$mainframe->getCfg('sitename').' Administrator - '.$post['fullname'].'('.$post['email'].') sends RMA requests';	
					$body .= '<div style="margin:10px 0">Dear Admin,</div>';
					$body .= '<div style="margin-bottom:10px">'.$post['fullname'].'('.$post['email'].') sends RMA Request.</div>';
				} else { // distributor
					$subject =	$mainframe->getCfg('sitename').' Partners - '.$post['fullname'].'('.$post['email'].') sends RMA requests';	
					$body .= '<div style="margin:10px 0">Dear Partner / Distributor,</div>';
					$body .= '<div style="margin-bottom:10px">'.$post['fullname'].'('.$post['email'].') sends RMA Request.</div>';
				}
				
				$body	.= '<div style="margin-bottom:10px;">Requestor\'s Details:</div>';
				$body	.= '<table cellpadding=1 cellspacing=1 border=1 style="padding:10px 0;">';
				$body	.= '<tr><td>Full Name</td><td>'.$post['fullname'].'&nbsp;</td></tr>';
				$body	.= '<tr><td>Address</td><td>'.$post['address'].'&nbsp;</td></tr>';
				$body	.= '<tr><td>Telephone</td><td>'.$post['telephone'].'&nbsp;</td></tr>';
				$body	.= '<tr><td>Fax</td><td>'.$post['fax'].'&nbsp;</td></tr>';
				$body	.= '<tr><td>Email</td><td>'.$post['email'].'&nbsp;</td></tr>';
				$body	.= '</table>';
				$body	.= '<div style="margin:10px 0;">Requested Items:</div>';
				
				$query = " SELECT r.*, w.product_id, w.serial_no FROM #__at_rma_items AS r "
						.	" LEFT JOIN #__at_warranty_items AS w ON w.id = r.warranty_item_id "
						.	" LEFT JOIN #__users AS u ON u.customer_id = w.customer_id "
						.	" WHERE r.rma_request_id = '$id' ";
						
					$db->setQuery( $query );
					$rows = $db->loadObjectList();
					
				foreach($rows as $r) :
				
					$body	.= '<table cellpadding=1 cellspacing=1 border=1 style="padding:10px 0;">';
					$body 	.= '<tr><td>RMA Number</td><td>'.$r->rmacode.'&nbsp;</td></tr>';
					$body 	.= '<tr><td>Part Number</td><td>'.$helper->getItemById('products',$r->product_id)->product_no.'&nbsp;</td></tr>';
					$body 	.= '<tr><td>Model Number</td><td>'.$helper->getItemById('products',$r->product_id)->model_no.'&nbsp;</td></tr>';
					$body 	.= '<tr><td>Serial Number</td><td>'.$r->serial_no.'&nbsp;</td></tr>';
					$body 	.= '<tr><td>Fault Description</td><td>'.$r->description.'&nbsp;</td></tr>';
					$body 	.= '<tr><td>Status</td><td>'.$r->status.'&nbsp;</td></tr>';
					$body 	.= '<tr><td>Invoice Number</td><td>'.$r->invoice_no.'&nbsp;</td></tr>';
					$body 	.= '<tr><td>Remarks</td><td>'.$r->remarks.'&nbsp;</td></tr>';
					$body	.= '</table>';
					
				endforeach;
				
			break;
		}
		
		$body	.= '<div style="margin:10px 0;">Regards,</div>';
		$body	.= '<div style="margin:10px 0;">Allied Telesis Asia Pacific</div>';
		
		$mail->IsHTML(true);
		$mail->setSender( array( $mainframe->getCfg('mailfrom'), $mainframe->getCfg('fromname') ) );
		
		if($section == 'rma_request' && $whois == 'admin') {
			$mail->setSender( array( 'RMA-AsiaPacific@alliedtelesis.com.sg', 'RMA Admin' ));
		}
		
		$mail->setSubject($subject);
	  $mail->setBody($body);
		$mail->AddEmbeddedImage( JPATH_SITE.DS.'templates'.DS.'rhuk_milkyway'.DS.'images'.DS.'ATelesis_2color_web.png', 'logo_id', 'ATelesis_2color_web.png', 'base64', 'image/png' );
		//$mail->addCC($cc);
    $mail->addRecipient($recipients);
		if(!empty($bcc_recipients)) {
			$mail->addBCC($bcc_recipients);
		}
    return $mail->Send();

	}
}