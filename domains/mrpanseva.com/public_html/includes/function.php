<?php 


function generateNumericOTP($n) { 
    $generator = "1357902468"; 
    $result = ""; 
  
    for ($i = 1; $i <= $n; $i++) { 
        $result .= substr($generator, (rand()%(strlen($generator))), 1); 
    } 
  
    // Return result 
    return $result; 
}

function order_txn_id(){
    return date("ymdHis").generateNumericOTP(8);   
}

function http_post($url, $post_data, $header = array()){
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => $post_data,
      CURLOPT_HTTPHEADER => $header
    ));
    $response = curl_exec($curl);
    if($response === false) {
    $error_message = curl_error($curl);
    }
    curl_close($curl);
    return $response;
}

function nsdl_decode($encData) {
    $url = "https://onlineservices.upbgroup.in/server/nsdl_decode.php?encData=" . urlencode($encData);
    $response = file_get_contents($url);
    return $response;
}


function nsdl_request($post_data){
    $resJson = http_post("https://server.webtechly.co.in/pancard", $post_data, ["Content-Type: application/json"]);
    $response = json_decode($resJson, true);
    if(isset($response['status']) && $response['status'] == "Success"){
        $output = array(
            "status" => true,
            "message" => "Form Generated Successfully",
            "txnid" => $response['txnid'],
            "enc_data" => $response['enc_data'],
            "url" => $response['url']
        );
    } else {
        $output = array(
            "status" => false,
            "message" => isset($response['message']) ? $response['message'] : "Unknown error"
        );
    }
    return $output;
}
