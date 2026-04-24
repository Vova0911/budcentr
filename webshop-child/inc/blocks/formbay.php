<?php

function formbay()
{
    $phone = $_GET['phone'];
    $url = $_GET['url'];
    $name = $_GET['name'];
    $title = $_GET['title'];

    $phone_format = preg_replace("/[^x\d|*\.]/","",$phone);


    $token = esc_html(get_field( 'token_1', 'options' ));
    $chat_id = esc_html(get_field( 'token_2', 'options' ));

    $arr = array(
        'Джерело -' => 'Замовлення',
        "Ім'я: " => $name,
        'Телефон: ' => $phone_format,
        "Назва: " => $title,
        "Посилання: " => $url,
        //'Перейти к деталям заказа: ' => $url_go_order,
        //'tagret man:' => $order_target_man,
    );

    foreach($arr as $key => $value) {
        $txt .= "<b>".$key."</b> ".$value."%0A";
    };

    $sendToTelegram = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text={$txt}","r");

    // $keyboard = json_encode([
    //     "inline_keyboard" => [
    //         [
    //             [
    //                 "text" => "go to order",
    //                 "url" => "https://ramzes-collection.com?order=",
    //             ],
    //         ]
    //     ]
    // ]);
    //$sendToTelegram = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text={$txt}&reply_markup={$keyboard}","r");


    wp_send_json_success($id);
    wp_die();
}
add_action('wp_ajax_formbay', 'formbay');
add_action('wp_ajax_nopriv_formbay', 'formbay');
