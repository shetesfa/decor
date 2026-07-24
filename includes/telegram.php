<?php
/**
 * Shared Telegram notification helper. Reads the bot token / admin chat id
 * from `site_settings` (set on the site already) so there's one source of
 * truth, with the previously-hardcoded values kept as a fallback so nothing
 * breaks if that row is ever edited to blank.
 */
function sendTelegramNotification($conn, string $message): bool {
    $token = null; $chatId = null;
    $res = $conn->query("SELECT telegram_bot_token, telegram_admin_id FROM site_settings WHERE id=1");
    if ($res && $row = $res->fetch_assoc()) {
        $token = $row['telegram_bot_token'] ?: null;
        $chatId = $row['telegram_admin_id'] ?: null;
    }
    // Fallback to the values already in use on this site
    $token = $token ?: '8366166284:AAHy0WdmmrwWtBpiX4x8xaRQDxAVpdIfsFw';
    $chatId = $chatId ?: '6823964923';

    $url = "https://api.telegram.org/bot{$token}/sendMessage";
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => ['chat_id' => $chatId, 'text' => $message, 'parse_mode' => 'Markdown'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 10,
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response !== false;
}
