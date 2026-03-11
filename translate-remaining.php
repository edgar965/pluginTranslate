<?php
require_once dirname(__FILE__) . "/wp-load.php";
header("Content-Type: text/plain; charset=utf-8");
set_time_limit(600);

$api_key = get_option("schwanenburg_deepl_api_key", "");
if (!$api_key) { die("No DeepL API key"); }

$slugs = ['1zimmer', '2_5zimmer', 'anfahrt', 'berlinmarzahn', 'geschichte', 'stellenangebote'];
$lang_map = ["en"=>"EN-GB","pl"=>"PL","ru"=>"RU","ro"=>"RO","fr"=>"FR","es"=>"ES"];

foreach ($slugs as $slug) {
    $page = get_page_by_path($slug);
    if (!$page) {
        echo "SKIP: $slug - page not found\n";
        continue;
    }

    echo "\n========== $slug (ID: {$page->ID}) ==========\n";

    $texts = [$page->post_title, $page->post_content];
    $meta_de = mb_substr(wp_strip_all_tags($page->post_content), 0, 160);
    if ($meta_de) $texts[] = $meta_de;

    $data = get_option("schwanenburg_i18n_" . $slug, []);
    $data["de_hash"] = md5($page->post_title . "||" . $page->post_content);

    foreach ($lang_map as $code => $target) {
        // Skip if already translated
        if (!empty($data[$code]["content"])) {
            echo "  $code: already exists, skipping\n";
            continue;
        }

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
            echo "  $code: WP Error - " . $response->get_error_message() . "\n";
            continue;
        }

        $http_code = wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);

        if ($http_code !== 200) {
            echo "  $code: HTTP $http_code - " . ($body["message"] ?? "unknown") . "\n";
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
        echo "  $code: OK - " . mb_substr($trans[0], 0, 50) . "\n";

        // Small delay to not overwhelm DeepL free API
        usleep(500000);
    }

    update_option("schwanenburg_i18n_" . $slug, $data, false);
    echo "  SAVED to schwanenburg_i18n_$slug\n";
}

echo "\n\nALL DONE.\n";
