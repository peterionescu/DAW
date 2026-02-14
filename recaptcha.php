<?php
$recaptcha_site_key = "6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI";
$recaptcha_secret_key = "6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe";

function verify_recaptcha($secret_key, $response_token) {
    if ($response_token == "") {
        return false;
    }

    $url = "https://www.google.com/recaptcha/api/siteverify";
    $query = http_build_query([
        "secret" => $secret_key,
        "response" => $response_token,
        "remoteip" => $_SERVER["REMOTE_ADDR"]
    ]);

    $result = @file_get_contents($url . "?" . $query);
    if ($result === false) {
        return false;
    }

    $data = json_decode($result, true);
    return isset($data["success"]) && $data["success"] == true;
}
?>
