<?php

function fetchBinAndIpInfo($bin, $ip) {
    $url = "https://bin-ip-checker.p.rapidapi.com/?bin=$bin&ip=$ip";

    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode([
            'bin' => $bin,
            'ip' => $ip
        ]),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "x-rapidapi-host: bin-ip-checker.p.rapidapi.com",
            "x-rapidapi-key: b642e1028dmsh85f5730cba98182p196997jsna9d36dd7af11"
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    // Optional: log for debugging
    //file_put_contents("final_response.log", $response);

    return json_decode($response, true);
}