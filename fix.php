<?php
$content = file_get_contents('database/seeders/PortalSettingsSeeder.php');
$content = preg_replace_callback("/'group' => '([^']+)'/", function($matches) {
    return "'portal_section_id' => \App\Models\PortalSection::where('slug', '" . $matches[1] . "')->first()?->id";
}, $content);
file_put_contents('database/seeders/PortalSettingsSeeder.php', $content);
