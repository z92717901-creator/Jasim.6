<?php

ob_start();

$token = "8842419581:AAG8Ie_-ZpeiLsWmdnzJvkndZ1SkibYo8_o";
define("API_KEY", $token);

$admin = "8648057277";
$domin = $_SERVER['HTTP_HOST'];

$bot = file_exists('bot.json')
    ? json_decode(file_get_contents('bot.json'), true)
    : [];

$admins = $bot['admins'] ?? [];

function bot($method, $datas = [])
{
    $url = "https://api.telegram.org/bot" . API_KEY . "/" . $method;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);

    $res = curl_exec($ch);

    if (curl_error($ch)) {
        var_dump(curl_error($ch));
    } else {
        return json_decode($res);
    }
}

function s()
{
    global $bot, $abdo, $eshterak;

    file_put_contents('bot.json', json_encode($bot));
    file_put_contents('abdo.json', json_encode($abdo));
    file_put_contents('eshterak.json', json_encode($eshterak));
}

$abdo = file_exists('abdo.json')
    ? json_decode(file_get_contents('abdo.json'), true)
    : [];

$eshterak = file_exists('eshterak.json')
    ? json_decode(file_get_contents('eshterak.json'), true)
    : [];

$update = json_decode(file_get_contents('php://input'));

$message = $update->message ?? null;
$callback_query = $update->callback_query ?? null;

$chat_id = $message->chat->id
    ?? $callback_query->message->chat->id
    ?? null;

$from_id = $message->from->id
    ?? $callback_query->from->id
    ?? null;

$text = $message->text
    ?? $callback_query->message->text
    ?? null;

$data = $callback_query->data ?? null;

$message_id = $message->message_id
    ?? $callback_query->message->message_id
    ?? null;

$name = $message->from->first_name
    ?? $callback_query->from->first_name
    ?? null;

$type = $message->chat->type ?? null;

if (!isset($bot['tak'])) {
    $bot['tak'] = "on";
}

if (!isset($bot['tawgeh'])) {
    $bot['tawgeh'] = "on";
}

if (!isset($bot['bott'])) {
    $bot['bott'] = "on";
}

if (!isset($bot['premium'])) {
    $bot['premium'] = "off";
}

if (!isset($bot['VIP_button'])) {
    $bot['VIP_button'] = "on";
}

s();

function abdo()
{
    global $bot;

    $premium = $bot['premium'] == "on" ? "✅" : "❌";
    $bott = $bot['bott'] == "on" ? "✅" : "❌";
    $tawgeh = $bot['tawgeh'] == "on" ? "✅" : "❌";
    $tak = $bot['tak'] == "on" ? "✅" : "❌";

    return json_encode([
        'inline_keyboard' => [

            [
                [
                    'text' => 'تنبيه دخول الاعضاء ' . $tak,
                    'callback_data' => "tak"
                ]
            ],

            [
                [
                    'text' => 'توجيه الرسائل ' . $tawgeh,
                    'callback_data' => "tawgeh"
                ]
            ],

            [
                [
                    'text' => 'وضع البوت ' . $bott,
                    'callback_data' => "bott"
                ]
            ],

            [
                [
                    'text' => 'الوضع المدفوع ' . $premium,
                    'callback_data' => "premium"
                ]
            ],

            [
                [
                    'text' => '• قسم الحظر •',
                    'callback_data' => "ksmblock"
                ],
                [
                    'text' => '• قسم الادمنيه •',
                    'callback_data' => "ksmadmin"
                ]
            ],

            [
                [
                    'text' => '• قسم الاذاعه •',
                    'callback_data' => "msg"
                ]
            ],

            [
                [
                    'text' => '• قسم الاشتراك الاجباري •',
                    'callback_data' => "eshterak"
                ]
            ],

            [
                [
                    'text' => '• قسم الاشتراك VIP •',
                    'callback_data' => "ksmvip"
                ]
            ],

            [
                [
                    'text' => '• احصائيات البوت •',
                    'callback_data' => "statistics"
                ]
            ],

            [
                [
                    'text' => '• اعدادات بوت الرفع •',
                    'callback_data' => "abdo"
                ]
            ]
        ]
    ]);
}

if (($text == "/start" || $data == "bot") && ($from_id == $admin || in_array($from_id, $admins))) {

    $method = $data ? "EditMessageText" : "sendMessage";

    bot($method, [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => "اهلا بك عزيزي المطور

اليك لوحة التحكم الخاصة بالبوت",
        'parse_mode' => "markdown",
        'reply_markup' => abdo()
    ]);
}

if ($data == "eshterak") {

    bot("EditMessageText", [
        "chat_id" => $chat_id,
        "message_id" => $message_id,
        "text" => "[Ahmed](tg://user?id=5564378935)

مرحبا بك في قسم الاشتراك الاجباري",
        "parse_mode" => "markdown",

        "reply_markup" => json_encode([
            "inline_keyboard" => [

                [
                    [
                        "text" => "➕ إضافة قناة",
                        "callback_data" => "add_channel"
                    ]
                ],

                [
                    [
                        "text" => "🗑 حذف قناة",
                        "callback_data" => "del_channel"
                    ]
                ],

                [
                    [
                        "text" => "📋 عرض القنوات",
                        "callback_data" => "show_channels"
                    ]
                ],

                [
                    [
                        "text" => "• رجوع •",
                        "callback_data" => "bot"
                    ]
                ]

            ]
        ])
    ]);
}