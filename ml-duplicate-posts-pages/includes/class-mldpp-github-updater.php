<?php
namespace MLDPP;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Links e notas do plugin na tela Plugins. A atualização em si é do ML Comum
 * (includes/ml-comum/atualizador.php).
 */
class GitHub_Updater {
    public static function init() {
        add_action('in_plugin_update_message-' . MLDPP_BASENAME, array(__CLASS__, 'render_update_message'), 10, 2);
        add_filter('plugin_row_meta', array(__CLASS__, 'plugin_row_meta'), 10, 2);
    }

    /** Nomes do cache do atualizador. */
    public static function cache_keys() {
        return \ML_Comum_Atualizador::chaves(dirname(MLDPP_BASENAME));
    }

    /** Apaga o cache para consultar o GitHub de novo. */
    public static function clear_cache() {
        $keys = self::cache_keys();
        delete_site_transient($keys['transient']);
        delete_site_transient($keys['falha']);
        delete_site_transient(\ML_Comum_Atualizador::SEM_REDE);
    }

    public static function render_update_message($plugin_data, $response) {
        if (empty($response) || empty($response->new_version)) {
            return;
        }

        $saved = get_site_option(self::cache_keys()['option']);
        if (empty($saved['notas'])) {
            return;
        }

        echo '<br><strong>' . esc_html__('Notas da versão', 'ml-duplicate-posts-pages') . ' ' . esc_html($response->new_version) . ':</strong> ';
        echo esc_html(wp_trim_words(wp_strip_all_tags($saved['notas']), 40)) . ' ';
        echo '<a href="' . esc_url(MLDPP_GITHUB_REPO_URL . '/releases/tag/v' . $response->new_version) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Ver changelog completo no GitHub', 'ml-duplicate-posts-pages') . '</a>';
    }

    public static function plugin_row_meta($meta, $plugin_file) {
        if ($plugin_file !== MLDPP_BASENAME) {
            return $meta;
        }

        $meta[] = '<a href="' . esc_url(MLDPP_GITHUB_REPO_URL . '/releases') . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Changelog', 'ml-duplicate-posts-pages') . '</a>';
        $meta[] = '<a href="' . esc_url(MLDPP_GITHUB_REPO_URL) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Repositório', 'ml-duplicate-posts-pages') . '</a>';

        return $meta;
    }
}
