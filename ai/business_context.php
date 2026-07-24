<?php
/**
 * Builds a fresh, plain-text knowledge base straight from the database
 * every time the AI is asked something, so whatever the admin edits in the
 * dashboard (events, packages, prices) is what the AI knows — nothing
 * hardcoded, nothing goes stale.
 */
function build_ai_context(mysqli $conn): string {
    $out = [];

    $out[] = "=== ABOUT DAN DECOR ===";
    $out[] = "Dan Decor is an event decoration company in Ethiopia covering engagements, weddings, birthdays, apology/'sorry' surprise setups, baptisms/christenings, and graduations. Prices are in Ethiopian Birr.";

    $settings = $conn->query("SELECT * FROM site_settings WHERE id=1")->fetch_assoc();
    if ($settings) {
        if (!empty($settings['contact_phone'])) $out[] = "Contact phone: " . $settings['contact_phone'];
        if (!empty($settings['contact_email'])) $out[] = "Contact email: " . $settings['contact_email'];
        if (!empty($settings['address'])) $out[] = "Address: " . $settings['address'];
    }

    $out[] = "\n=== EVENT TYPES WE DECORATE ===";
    $events = $conn->query("SELECT * FROM events WHERE status='active' ORDER BY display_order");
    if ($events) {
        while ($e = $events->fetch_assoc()) {
            $out[] = "- {$e['name_en']} ({$e['name_am']}): {$e['description']} {$e['long_description']}";
        }
    }

    $out[] = "\n=== PACKAGES & PRICING ===";
    $pkgs = $conn->query("SELECT ep.*, e.name_en FROM event_packages ep LEFT JOIN events e ON ep.event_type = e.event_type WHERE ep.status='active' ORDER BY ep.event_type, ep.display_order");
    if ($pkgs) {
        while ($p = $pkgs->fetch_assoc()) {
            $features = str_replace(',', ', ', $p['features']);
            $out[] = "- {$p['name_en']} — \"{$p['package_name']}\" package: {$p['price']} Birr. Includes: {$features}.";
        }
    }

    $out[] = "\n=== HOW BOOKING WORKS ===";
    $out[] = "- The client picks an event type and package (or asks you, the assistant, and you collect their name, phone, and Telegram username plus what they need).";
    $out[] = "- Once submitted, the Dan Decor team confirms availability and final details directly on Telegram or by phone within 24 hours.";
    $out[] = "- Prices listed are starting/package prices; exact quotes can depend on guest count, venue, and date, which the team confirms directly.";
    $out[] = "- Most clients write in English or Amharic — always reply in the same language the visitor used.";

    return implode("\n", $out);
}
