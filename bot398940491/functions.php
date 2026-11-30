<?php
	
	function sendRequest($request)
	{
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, API_URL.$request);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        return $httpcode;
	}
	
	function sendMessage($chat_id, $message)
	{
		$url = "/sendMessage?chat_id=".$chat_id."&text=".urlencode($message);
		sendRequest($url);
	}
	
	function sendKeyboard($chat_id,$message,$keyboard)
	{
		 $keyboard[] = array("Annulla");
         $resp = array("keyboard" => $keyboard, "one_time_keyboard"=>true, "resize_keyboard"=>true);
         $reply = json_encode($resp);
         sendRequest("/sendMessage?chat_id=".$chat_id."&text=" . urlencode($message) . "&reply_markup=" . urlencode($reply) . "&parse_mode=HTML");
	}
	
	function updateLastCommand
	
	function sendInlineKeyboard($chat_id,$message,$keyboard)
	{
		
	}