<?php
require_once dirname(__FILE__) . "/wp-load.php";
header("Content-Type: text/plain; charset=utf-8");

$api_key = get_option("schwanenburg_deepl_api_key", "");
if (!$api_key) { die("No DeepL API key"); }

$fp_id = get_option("page_on_front");
$fp = get_post($fp_id);
if (!$fp) { die("No front page"); }

$slug = $fp->post_name;
echo "Translating: $slug (ID: $fp_id)\n";

$lang_map = ["en"=>"EN-GB","pl"=>"PL","ru"=>"RU","ro"=>"RO","fr"=>"FR","es"=>"ES"];
$texts = [$fp->post_title, $fp->post_content];

// Build meta desc
$meta_de = wp_strip_all_tags($fp->post_content);
$meta_de = mb_substr($meta_de, 0, 160);
$texts[] = $meta_de;

$data = get_option("schwanenburg_i18n_" . $slug, []);
$data["de_hash"] = md5($fp->post_title . "||" . $fp->post_content);

foreach ($lang_map as $code => $target) {
    echo "\n--- $code ($target) ---\n";

    // Skip tag_handling=html for this page (DeepL can't parse its HTML)
    $response = wp_remote_post("https://api-free.deepl.com/v2/translate", [
        "timeout" => 120,
        "headers" => [
            "Authorization" => "DeepL-Auth-Key " . $api_key,
            "Content-Type" => "application/json",
        ],
        "body" => json_encode([
            "text" => $texts,
            "source_lang" => "DE",
            "target_lang" => $target,
        ]),
    ]);

    if (is_wp_error($response)) {
        echo "WP Error: " . $response->get_error_message() . "\n";
        continue;
    }

    $http_code = wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);

    if ($http_code !== 200) {
        echo "HTTP $http_code: " . ($body["message"] ?? "unknown") . "\n";
        continue;
    }

    $trans = [];
    foreach ($body["translations"] as $t) {
        $trans[] = $t["text"];
    }

    $data[$code] = [
        "title" => $trans[0],
        "content" => $trans[1],
        "meta_desc" => isset($trans[2]) ? $trans[2] : "",
        "translated_at" => gmdate("c"),
    ];
    echo "OK: title=" . mb_substr($trans[0], 0, 60) . "\n";
}

update_option("schwanenburg_i18n_" . $slug, $data, false);
echo "\nDone. Saved to schwanenburg_i18n_" . $slug . "\n";
