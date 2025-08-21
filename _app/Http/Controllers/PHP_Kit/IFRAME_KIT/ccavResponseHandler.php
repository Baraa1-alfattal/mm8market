<?php include('Crypto.php')?>
<?php

	error_reporting(0);
	
	$workingKey='10A722EFE8B0D0199C4C005D9D42CBF0';		//Working Key should be provided here.
	$encResponse=$_POST["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);
	echo "<center>";
	
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
		//echo  $information[0] . '<br>';
		if($information[0] == 'billing_email') $email = $information[1];
		if($information[0] == 'order_status') $orderStatus = $information[1];
		if($information[0] == 'amount') $amount = $information[1];
		
		
		/*
		if($information[0] == 'amount') $amount = $information[1];
		if($information[0] == 'address') $address = $information[1];
		if($information[0] == 'city') $city = $information[1];
		if($information[0] == 'postal_code') $postal_code = $information[1];*/
	}
	
	$ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, 'https://marhabauae.com/order/store/payment/' . $email .'/'. $orderStatus . '/' . $amount);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $data = curl_exec($ch);
	
	
	echo $data;
    /*
	 
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
		if($i==3)	$order_status=$information[1];
	}

	if($order_status==="Success")
	{
		echo "<br>Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";
		
	}
	else if($order_status==="Aborted")
	{
		echo "<br>Thank you for shopping with us.We will keep you posted regarding the status of your order through e-mail";
	
	}
	else if($order_status==="Failure")
	{
		echo "<br>Thank you for shopping with us.However,the transaction has been declined.";
	}
	else
	{
		echo "<br>Security Error. Illegal access detected";
	
	}

	echo "<br><br>";

	echo "<table cellspacing=4 cellpadding=4>";
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	    	echo '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
	}

	echo "</table><br>";
	echo "</center>";*/
	
?>

