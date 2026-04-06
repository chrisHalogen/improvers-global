<?php
/**
 * Utility Script: build-templates.php
 * Run via CLI: php build-templates.php
 * Combines building, cleaning up, and replacing links.
 */

$base_dir = __DIR__;
$html_dir = $base_dir . '/html-templates';
$templates_dir = $base_dir . '/templates';

if (!is_dir($templates_dir)) {
    mkdir($templates_dir, 0755, true);
}

$files = array(
    'index.html' => 'template-home.php',
    'about.html' => 'template-about.php',
    'services.html' => 'template-services.php',
    'qhse.html' => 'template-qhse.php',
    'contact.html' => 'template-contact.php',
    'privacy-policy.html' => 'template-privacy.php',
);

$link_replacements = array(
    '"index.html"' => '"<?php echo esc_url( home_url( \'/\' ) ); ?>"',
    '"about.html"' => '"<?php echo esc_url( site_url( \'/about\' ) ); ?>"',
    '"services.html"' => '"<?php echo esc_url( site_url( \'/services\' ) ); ?>"',
    '"qhse.html"' => '"<?php echo esc_url( site_url( \'/qhse\' ) ); ?>"',
    '"contact.html"' => '"<?php echo esc_url( site_url( \'/contact\' ) ); ?>"',
    '"privacy-policy.html"' => '"<?php echo esc_url( site_url( \'/privacy-policy\' ) ); ?>"'
);

foreach ($files as $html_file => $php_file) {
    $html_path = $html_dir . '/' . $html_file;
    $php_path = $templates_dir . '/' . $php_file;

    if (file_exists($html_path)) {
        $content = file_get_contents($html_path);
        
        $start_tag = '</header>';
        $end_tag = '<footer class="site-footer">';

        $start_pos = strpos($content, $start_tag);
        $end_pos = strpos($content, $end_tag);

        if ($start_pos !== false && $end_pos !== false) {
            $start_pos += strlen($start_tag); 
            $inner_content = substr($content, $start_pos, $end_pos - $start_pos);
            
            // Clean up: trimming whitespace
            $inner_content = trim($inner_content);

            // Replace Links
            foreach ($link_replacements as $old => $new) {
                $inner_content = str_replace($old, $new, $inner_content);
            }

            // Construct Template
            $template_name = str_replace(array('template-', '.php'), array('', ''), $php_file);
            $template_name = ucwords(str_replace('-', ' ', $template_name));

            $final_content = "<?php\n/**\n * Template Name: " . $template_name . " Template\n */\n";
            $final_content .= "get_header();\n?>\n\n";
            $final_content .= $inner_content . "\n\n";
            $final_content .= "<?php\nget_footer();\n";

            file_put_contents($php_path, $final_content);
            echo "Built -> " . $php_file . " (with links replaced and cleaned up)\n";
        } else {
            echo "Failed to find boundaries in " . $html_file . "\n";
        }
    } else {
        echo "Missing " . $html_file . "\n";
    }
}
echo "All templates processing complete.\n";
