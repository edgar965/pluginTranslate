<?php
/**
 * Translation Admin Panel for schwanenburg.de
 * Standalone script — browser-accessible, admin-only.
 *
 * URL: https://schwanenburg.de/wp-content/mu-plugins/translate-admin.php
 * Install: Upload to wp-content/mu-plugins/translate-admin.php
 */

// Skip when auto-included by WordPress as mu-plugin (only run when accessed directly)
if (defined('ABSPATH')) {
    return;
}

// Bootstrap WordPress
require_once dirname(dirname(__DIR__)) . '/wp-load.php';

if (!current_user_can('manage_options')) {
    wp_die('Zugriff verweigert. Bitte als Administrator einloggen.');
}

// ============================================================================
// Configuration
// ============================================================================

$LANGS = ['en', 'pl', 'ru', 'ro', 'fr', 'es'];
$LANG_NAMES = [
    'de' => 'Deutsch',
    'en' => 'English',
    'pl' => 'Polski',
    'ru' => 'Русский',
    'ro' => 'Română',
    'fr' => 'Français',
    'es' => 'Español',
];
$DEEPL_LANG_MAP = [
    'en' => 'EN', 'pl' => 'PL', 'ru' => 'RU', 'ro' => 'RO', 'fr' => 'FR', 'es' => 'ES',
];

// ============================================================================
// Helper: DeepL API call
// ============================================================================

function schwanenburg_deepl_translate($texts, $target_lang, $api_key) {
    $response = wp_remote_post('https://api-free.deepl.com/v2/translate', [
        'timeout' => 60,
        'headers' => [
            'Authorization' => 'DeepL-Auth-Key ' . $api_key,
            'Content-Type' => 'application/json',
        ],
        'body' => json_encode([
            'text' => $texts,
            'source_lang' => 'DE',
            'target_lang' => $target_lang,
            'tag_handling' => 'html',
        ]),
    ]);

    if (is_wp_error($response)) {
        return ['error' => $response->get_error_message()];
    }

    $code = wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);

    if ($code !== 200) {
        $msg = $body['message'] ?? "HTTP $code";
        return ['error' => $msg];
    }

    if (empty($body['translations'])) {
        return ['error' => 'No translations returned'];
    }

    $results = [];
    foreach ($body['translations'] as $t) {
        $results[] = $t['text'];
    }

    // Track character usage
    $chars = 0;
    foreach ($texts as $t) {
        $chars += mb_strlen(strip_tags($t));
    }
    $usage = get_option('schwanenburg_deepl_usage', []);
    $current_month = date('Y-m');
    if (($usage['month'] ?? '') !== $current_month) {
        $usage = ['month' => $current_month, 'characters' => 0];
    }
    $usage['characters'] += $chars;
    update_option('schwanenburg_deepl_usage', $usage, false);

    return ['translations' => $results, 'characters' => $chars];
}

// ============================================================================
// Helper: Get all translatable pages
// ============================================================================

function schwanenburg_get_all_pages() {
    $pages = get_pages(['post_status' => 'publish', 'sort_column' => 'post_name']);
    $result = [];
    foreach ($pages as $page) {
        $result[] = [
            'ID' => $page->ID,
            'slug' => $page->post_name,
            'title' => $page->post_title,
            'content' => $page->post_content,
            'hash' => md5($page->post_title . '||' . $page->post_content),
        ];
    }
    return $result;
}

// ============================================================================
// Handle POST actions
// ============================================================================

$message = '';
$message_type = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!wp_verify_nonce($_POST['_wpnonce'] ?? '', 'schwanenburg_translate')) {
        wp_die('Nonce verification failed.');
    }

    $api_key = get_option('schwanenburg_deepl_api_key', '');

    switch ($_POST['action']) {

        // --- Save DeepL API Key ---
        case 'save_settings':
            $new_key = sanitize_text_field($_POST['deepl_api_key'] ?? '');
            update_option('schwanenburg_deepl_api_key', $new_key, false);
            $message = 'API-Key gespeichert.';
            $message_type = 'success';
            break;

        // --- Translate single page ---
        case 'translate':
            $slug = sanitize_text_field($_POST['slug'] ?? '');
            $lang = sanitize_text_field($_POST['lang'] ?? '');

            if (!$slug || !$lang || !in_array($lang, $LANGS)) {
                $message = 'Ungültige Parameter.';
                $message_type = 'error';
                break;
            }

            if (!$api_key) {
                $message = 'Kein DeepL API-Key konfiguriert.';
                $message_type = 'error';
                break;
            }

            $page = get_page_by_path($slug);
            if (!$page) {
                $message = "Seite '$slug' nicht gefunden.";
                $message_type = 'error';
                break;
            }

            $target = $DEEPL_LANG_MAP[$lang] ?? strtoupper($lang);
            $texts = [$page->post_title, $page->post_content];

            // Build meta description
            $meta_desc_de = '';
            if (preg_match('/^ap\d/', $slug)) {
                // For apartments, the meta desc is template-based, skip DeepL
                $meta_desc_de = '';
            } else {
                // Use excerpt or first 160 chars of content
                if ($page->post_excerpt) {
                    $meta_desc_de = $page->post_excerpt;
                } else {
                    $clean = wp_strip_all_tags($page->post_content);
                    $meta_desc_de = mb_substr($clean, 0, 160);
                }
            }
            if ($meta_desc_de) {
                $texts[] = $meta_desc_de;
            }

            $result = schwanenburg_deepl_translate($texts, $target, $api_key);

            if (isset($result['error'])) {
                $message = "DeepL Fehler: " . esc_html($result['error']);
                $message_type = 'error';
                break;
            }

            $trans = $result['translations'];
            $option_key = 'schwanenburg_i18n_' . $slug;
            $data = get_option($option_key, []);
            $data['de_hash'] = md5($page->post_title . '||' . $page->post_content);
            $data[$lang] = [
                'title' => $trans[0],
                'content' => $trans[1],
                'meta_desc' => isset($trans[2]) ? $trans[2] : '',
                'translated_at' => gmdate('c'),
            ];
            update_option($option_key, $data, false);

            $message = "'{$page->post_title}' nach {$LANG_NAMES[$lang]} übersetzt ({$result['characters']} Zeichen).";
            $message_type = 'success';
            break;

        // --- Bulk translate ---
        case 'translate_bulk':
            $target_lang = sanitize_text_field($_POST['lang'] ?? '');
            $mode = sanitize_text_field($_POST['mode'] ?? 'missing'); // missing | outdated | all

            if (!$target_lang || !in_array($target_lang, $LANGS)) {
                $message = 'Ungültige Sprache.';
                $message_type = 'error';
                break;
            }

            if (!$api_key) {
                $message = 'Kein DeepL API-Key konfiguriert.';
                $message_type = 'error';
                break;
            }

            $pages = schwanenburg_get_all_pages();
            $target = $DEEPL_LANG_MAP[$target_lang] ?? strtoupper($target_lang);
            $translated = 0;
            $total_chars = 0;
            $errors = [];

            foreach ($pages as $pg) {
                $option_key = 'schwanenburg_i18n_' . $pg['slug'];
                $data = get_option($option_key, []);

                $needs_translation = false;
                if ($mode === 'all') {
                    $needs_translation = true;
                } elseif ($mode === 'missing' && empty($data[$target_lang])) {
                    $needs_translation = true;
                } elseif ($mode === 'outdated') {
                    if (empty($data[$target_lang])) {
                        $needs_translation = true;
                    } elseif (($data['de_hash'] ?? '') !== $pg['hash']) {
                        $needs_translation = true;
                    }
                }

                if (!$needs_translation) continue;

                $texts = [$pg['title'], $pg['content']];

                // Meta description for non-apartment pages
                $meta_desc_de = '';
                if (!preg_match('/^ap\d/', $pg['slug'])) {
                    $page_obj = get_post($pg['ID']);
                    if ($page_obj && $page_obj->post_excerpt) {
                        $meta_desc_de = $page_obj->post_excerpt;
                    } else {
                        $clean = wp_strip_all_tags($pg['content']);
                        $meta_desc_de = mb_substr($clean, 0, 160);
                    }
                }
                if ($meta_desc_de) {
                    $texts[] = $meta_desc_de;
                }

                $result = schwanenburg_deepl_translate($texts, $target, $api_key);

                if (isset($result['error'])) {
                    $errors[] = $pg['slug'] . ': ' . $result['error'];
                    continue;
                }

                $trans = $result['translations'];
                $data['de_hash'] = $pg['hash'];
                $data[$target_lang] = [
                    'title' => $trans[0],
                    'content' => $trans[1],
                    'meta_desc' => isset($trans[2]) ? $trans[2] : '',
                    'translated_at' => gmdate('c'),
                ];
                update_option($option_key, $data, false);

                $translated++;
                $total_chars += $result['characters'] ?? 0;

                // Brief pause to avoid rate limiting
                if ($translated % 5 === 0) {
                    usleep(200000); // 200ms
                }
            }

            $message = "{$translated} Seiten nach {$LANG_NAMES[$target_lang]} übersetzt ({$total_chars} Zeichen).";
            if (!empty($errors)) {
                $message .= ' Fehler: ' . implode('; ', array_slice($errors, 0, 5));
            }
            $message_type = empty($errors) ? 'success' : 'warning';
            break;

        // --- Save manual edit ---
        case 'save_edit':
            $slug = sanitize_text_field($_POST['slug'] ?? '');
            $lang = sanitize_text_field($_POST['lang'] ?? '');
            $title = wp_kses_post($_POST['trans_title'] ?? '');
            $content = wp_kses_post($_POST['trans_content'] ?? '');
            $meta_desc = sanitize_text_field($_POST['trans_meta_desc'] ?? '');

            if (!$slug || !$lang || !in_array($lang, $LANGS)) {
                $message = 'Ungültige Parameter.';
                $message_type = 'error';
                break;
            }

            $page = get_page_by_path($slug);
            if (!$page) {
                $message = "Seite '$slug' nicht gefunden.";
                $message_type = 'error';
                break;
            }

            $option_key = 'schwanenburg_i18n_' . $slug;
            $data = get_option($option_key, []);
            $data['de_hash'] = md5($page->post_title . '||' . $page->post_content);
            $data[$lang] = [
                'title' => $title,
                'content' => $content,
                'meta_desc' => $meta_desc,
                'translated_at' => gmdate('c'),
            ];
            update_option($option_key, $data, false);

            $message = "Übersetzung für '{$page->post_title}' ({$LANG_NAMES[$lang]}) gespeichert.";
            $message_type = 'success';
            break;
    }
}

// ============================================================================
// Determine current view
// ============================================================================

$view = sanitize_text_field($_GET['view'] ?? 'dashboard');
$api_key = get_option('schwanenburg_deepl_api_key', '');
$usage = get_option('schwanenburg_deepl_usage', ['month' => date('Y-m'), 'characters' => 0]);
if (($usage['month'] ?? '') !== date('Y-m')) {
    $usage = ['month' => date('Y-m'), 'characters' => 0];
}

?><!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Schwanenburg Übersetzungen</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f0f2f5; color: #1a1a1a; line-height: 1.5; }
.wrap { max-width: 1400px; margin: 0 auto; padding: 20px; }
h1 { font-size: 1.6em; margin-bottom: 16px; }
h2 { font-size: 1.2em; margin-bottom: 12px; color: #333; }
a { color: #0073aa; text-decoration: none; }
a:hover { text-decoration: underline; }

/* Navigation */
.nav { display: flex; gap: 12px; margin-bottom: 20px; padding: 12px 16px; background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1); align-items: center; flex-wrap: wrap; }
.nav a, .nav span { padding: 6px 14px; border-radius: 4px; font-size: .9em; }
.nav a:hover { background: #f0f2f5; text-decoration: none; }
.nav .active { background: #0073aa; color: #fff; font-weight: 600; }
.nav .usage { margin-left: auto; font-size: .85em; color: #666; }

/* Messages */
.msg { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: .95em; }
.msg.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
.msg.warning { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
.msg.info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }

/* Cards */
.card { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1); padding: 20px; margin-bottom: 20px; }

/* Table */
.tbl { width: 100%; border-collapse: collapse; font-size: .85em; }
.tbl th, .tbl td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #eee; }
.tbl th { background: #f8f9fa; font-weight: 600; position: sticky; top: 0; z-index: 1; }
.tbl tr:hover td { background: #f8f9fa; }
.tbl .slug { font-family: monospace; font-size: .85em; color: #666; }
.tbl .status { text-align: center; font-size: 1.1em; }

/* Status icons */
.st-ok { color: #28a745; }
.st-old { color: #ffc107; }
.st-miss { color: #dc3545; }

/* Buttons */
.btn { display: inline-block; padding: 6px 16px; border: none; border-radius: 4px; font-size: .9em; cursor: pointer; text-decoration: none; }
.btn:hover { opacity: .9; text-decoration: none; }
.btn-primary { background: #0073aa; color: #fff; }
.btn-success { background: #28a745; color: #fff; }
.btn-danger { background: #dc3545; color: #fff; }
.btn-sm { padding: 3px 8px; font-size: .8em; }

/* Forms */
input[type=text], textarea, select { width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: .95em; }
textarea { min-height: 200px; resize: vertical; }
label { display: block; font-weight: 600; margin-bottom: 4px; font-size: .9em; }
.form-row { margin-bottom: 16px; }
.form-actions { display: flex; gap: 8px; margin-top: 16px; }

/* Grid */
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
@media(max-width:800px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<div class="wrap">

<h1>Schwanenburg Übersetzungen</h1>

<div class="nav">
    <a href="?view=dashboard" class="<?= $view === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <a href="?view=bulk" class="<?= $view === 'bulk' ? 'active' : '' ?>">Bulk-Übersetzung</a>
    <a href="?view=settings" class="<?= $view === 'settings' ? 'active' : '' ?>">Einstellungen</a>
    <a href="<?= admin_url() ?>">&larr; WP-Admin</a>
    <span class="usage">DeepL: <?= number_format($usage['characters']) ?> / 500.000 Zeichen (<?= esc_html($usage['month']) ?>)</span>
</div>

<?php if ($message): ?>
    <div class="msg <?= esc_attr($message_type) ?>"><?= esc_html($message) ?></div>
<?php endif; ?>

<?php
// ============================================================================
// VIEW: Settings
// ============================================================================
if ($view === 'settings'): ?>

<div class="card">
    <h2>DeepL API-Key</h2>
    <p style="margin-bottom:12px;color:#666;font-size:.9em;">
        Kostenloser API-Key von <a href="https://www.deepl.com/pro-api" target="_blank">deepl.com/pro-api</a> (500.000 Zeichen/Monat).
    </p>
    <form method="post">
        <?php wp_nonce_field('schwanenburg_translate'); ?>
        <input type="hidden" name="action" value="save_settings">
        <div class="form-row">
            <label for="deepl_api_key">API-Key</label>
            <input type="text" id="deepl_api_key" name="deepl_api_key" value="<?= esc_attr($api_key) ?>" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx:fx">
        </div>
        <button type="submit" class="btn btn-primary">Speichern</button>
    </form>
</div>

<div class="card">
    <h2>Zeichenverbrauch</h2>
    <p>Monat: <strong><?= esc_html($usage['month']) ?></strong></p>
    <p>Verbraucht: <strong><?= number_format($usage['characters']) ?></strong> / 500.000 Zeichen</p>
    <div style="background:#e9ecef;border-radius:4px;height:20px;margin-top:8px;overflow:hidden;">
        <div style="background:<?= $usage['characters'] > 400000 ? '#dc3545' : ($usage['characters'] > 250000 ? '#ffc107' : '#28a745') ?>;height:100%;width:<?= min(100, $usage['characters'] / 5000) ?>%;transition:width .3s;"></div>
    </div>
</div>

<?php
// ============================================================================
// VIEW: Edit single translation
// ============================================================================
elseif ($view === 'edit'):
    $edit_slug = sanitize_text_field($_GET['slug'] ?? '');
    $edit_lang = sanitize_text_field($_GET['lang'] ?? '');
    $page = $edit_slug ? get_page_by_path($edit_slug) : null;

    if (!$page || !$edit_lang || !in_array($edit_lang, $LANGS)):
        echo '<div class="msg error">Ungültige Parameter.</div>';
    else:
        $option_key = 'schwanenburg_i18n_' . $edit_slug;
        $data = get_option($option_key, []);
        $trans = $data[$edit_lang] ?? [];
?>

<div class="card">
    <h2>Bearbeiten: <?= esc_html($page->post_title) ?> &rarr; <?= esc_html($LANG_NAMES[$edit_lang]) ?></h2>
    <p style="margin-bottom:16px;color:#666;font-size:.9em;">
        Slug: <code><?= esc_html($edit_slug) ?></code>
        <?php if (!empty($trans['translated_at'])): ?>
            | Übersetzt: <?= esc_html($trans['translated_at']) ?>
        <?php endif; ?>
    </p>

    <div class="grid-2">
        <div>
            <h3 style="margin-bottom:8px;color:#666;font-size:.9em;">Original (Deutsch)</h3>
            <div class="form-row">
                <label>Titel</label>
                <input type="text" value="<?= esc_attr($page->post_title) ?>" readonly style="background:#f8f9fa;">
            </div>
            <div class="form-row">
                <label>Inhalt</label>
                <textarea readonly style="background:#f8f9fa;min-height:300px;"><?= esc_textarea($page->post_content) ?></textarea>
            </div>
        </div>
        <div>
            <h3 style="margin-bottom:8px;color:#0073aa;font-size:.9em;">Übersetzung (<?= esc_html($LANG_NAMES[$edit_lang]) ?>)</h3>
            <form method="post">
                <?php wp_nonce_field('schwanenburg_translate'); ?>
                <input type="hidden" name="action" value="save_edit">
                <input type="hidden" name="slug" value="<?= esc_attr($edit_slug) ?>">
                <input type="hidden" name="lang" value="<?= esc_attr($edit_lang) ?>">
                <div class="form-row">
                    <label>Titel</label>
                    <input type="text" name="trans_title" value="<?= esc_attr($trans['title'] ?? '') ?>">
                </div>
                <div class="form-row">
                    <label>Inhalt</label>
                    <textarea name="trans_content" style="min-height:300px;"><?= esc_textarea($trans['content'] ?? '') ?></textarea>
                </div>
                <div class="form-row">
                    <label>Meta-Description</label>
                    <input type="text" name="trans_meta_desc" value="<?= esc_attr($trans['meta_desc'] ?? '') ?>">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Speichern</button>
                    <a href="?view=dashboard" class="btn">Abbrechen</a>
                    <?php if ($api_key): ?>
                    <form method="post" style="display:inline;">
                        <?php wp_nonce_field('schwanenburg_translate'); ?>
                        <input type="hidden" name="action" value="translate">
                        <input type="hidden" name="slug" value="<?= esc_attr($edit_slug) ?>">
                        <input type="hidden" name="lang" value="<?= esc_attr($edit_lang) ?>">
                        <button type="submit" class="btn btn-success" onclick="return confirm('Mit DeepL übersetzen?')">DeepL übersetzen</button>
                    </form>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php endif; ?>

<?php
// ============================================================================
// VIEW: Bulk Translation
// ============================================================================
elseif ($view === 'bulk'): ?>

<div class="card">
    <h2>Bulk-Übersetzung via DeepL</h2>
    <?php if (!$api_key): ?>
        <div class="msg warning">Kein DeepL API-Key konfiguriert. <a href="?view=settings">Einstellungen &rarr;</a></div>
    <?php else: ?>
    <p style="margin-bottom:16px;color:#666;font-size:.9em;">
        Übersetze alle Seiten auf einmal in eine Zielsprache. Achtung: Dies kann viele DeepL-Zeichen verbrauchen!
    </p>
    <form method="post">
        <?php wp_nonce_field('schwanenburg_translate'); ?>
        <input type="hidden" name="action" value="translate_bulk">
        <div class="form-row" style="max-width:400px;">
            <label>Zielsprache</label>
            <select name="lang">
                <?php foreach ($LANGS as $l): ?>
                    <option value="<?= $l ?>"><?= esc_html($LANG_NAMES[$l]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-row" style="max-width:400px;">
            <label>Modus</label>
            <select name="mode">
                <option value="missing">Nur fehlende Übersetzungen</option>
                <option value="outdated">Fehlende + veraltete (Quelltext geändert)</option>
                <option value="all">Alle neu übersetzen</option>
            </select>
        </div>
        <?php
        // Estimate character count
        $pages = schwanenburg_get_all_pages();
        $total_chars_est = 0;
        foreach ($pages as $pg) {
            $total_chars_est += mb_strlen($pg['title']) + mb_strlen(strip_tags($pg['content'])) + 160;
        }
        ?>
        <p style="color:#666;font-size:.9em;margin-bottom:12px;">
            Geschätzt: ~<?= number_format($total_chars_est) ?> Zeichen für alle <?= count($pages) ?> Seiten (bei "Alle neu übersetzen").
        </p>
        <button type="submit" class="btn btn-success" onclick="return confirm('Bulk-Übersetzung starten? Dies kann einige Minuten dauern.')">Übersetzung starten</button>
    </form>
    <?php endif; ?>
</div>

<?php
// ============================================================================
// VIEW: Dashboard (default)
// ============================================================================
else:
    $pages = schwanenburg_get_all_pages();
?>

<div class="card" style="overflow-x:auto;">
    <h2>Übersetzungs-Status (<?= count($pages) ?> Seiten &times; <?= count($LANGS) ?> Sprachen)</h2>
    <table class="tbl">
        <thead>
            <tr>
                <th>Seite</th>
                <th>Slug</th>
                <?php foreach ($LANGS as $l): ?>
                    <th style="text-align:center;"><?= strtoupper($l) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
        <?php
        $stats = ['ok' => 0, 'old' => 0, 'miss' => 0];
        foreach ($pages as $pg):
            $option_key = 'schwanenburg_i18n_' . $pg['slug'];
            $data = get_option($option_key, []);
            $stored_hash = $data['de_hash'] ?? '';
        ?>
            <tr>
                <td><?= esc_html(mb_strimwidth($pg['title'], 0, 40, '...')) ?></td>
                <td class="slug"><?= esc_html($pg['slug']) ?></td>
                <?php foreach ($LANGS as $l):
                    $has_trans = !empty($data[$l]['title']);
                    $hash_match = ($stored_hash === $pg['hash']);

                    if ($has_trans && $hash_match) {
                        $icon = '<span class="st-ok" title="Aktuell">&#10003;</span>';
                        $stats['ok']++;
                    } elseif ($has_trans && !$hash_match) {
                        $icon = '<span class="st-old" title="Veraltet (Quelltext geändert)">&#9888;</span>';
                        $stats['old']++;
                    } else {
                        $icon = '<span class="st-miss" title="Fehlt">&#10007;</span>';
                        $stats['miss']++;
                    }
                ?>
                    <td class="status">
                        <a href="?view=edit&slug=<?= urlencode($pg['slug']) ?>&lang=<?= $l ?>" title="Bearbeiten"><?= $icon ?></a>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Zusammenfassung</h2>
    <p>
        <span class="st-ok">&#10003;</span> Aktuell: <strong><?= $stats['ok'] ?></strong> |
        <span class="st-old">&#9888;</span> Veraltet: <strong><?= $stats['old'] ?></strong> |
        <span class="st-miss">&#10007;</span> Fehlt: <strong><?= $stats['miss'] ?></strong> |
        Gesamt: <strong><?= $stats['ok'] + $stats['old'] + $stats['miss'] ?></strong>
    </p>
</div>

<?php endif; ?>

</div><!-- .wrap -->
</body>
</html>
