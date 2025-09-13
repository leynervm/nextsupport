<?php

if (isset($_POST["datos"])) {

    $email = 'soporte.next@hotmail.com';
    $token = '8jAXsH5BbAfpw6fxTP3YZBbnQVP02S7PB4nUxNjV';
    $records = json_decode($_POST["datos"]);
    $error = false;
    $arrayError = array();
    $result = array();

    if (count($records) > 0) {
        foreach ($records as $record) {

            $data = array(
                'type' => $record->type,
                'name' => $record->name,
                'content' => $record->content,
                'proxied' => true,
            );

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.cloudflare.com/client/v4/zones/' . $record->zone_id . '/dns_records/' . $record->record_id,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'PUT',
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Bearer ' . $token
                ),
                CURLOPT_POSTFIELDS => json_encode($data),
            ));

            $response = curl_exec($curl);
            curl_close($curl);

            $result = $response;

            if (!(json_decode($response)->success)) {
                $arrayError = $response;
                $error = true;
                echo $response;
            }

            // echo $response;
        }

        echo $result;
    } else {
        $json = array(
            "success" => false,
            "mensaje" => "No existen records a actualizar"
        );
    }
}
