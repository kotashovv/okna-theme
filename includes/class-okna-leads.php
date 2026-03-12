<?php
/**
 * Класс для регистрации заявок и настроек в админке
 */
class Okna_Leads {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('init', array($this, 'register_lead_post_type'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_ajax_okna_submit_lead', array($this, 'handle_lead_submission'));
        add_action('wp_ajax_nopriv_okna_submit_lead', array($this, 'handle_lead_submission'));
        add_action('wp_ajax_okna_submit_calc_lead', array($this, 'handle_calc_lead_submission'));
        add_action('wp_ajax_nopriv_okna_submit_calc_lead', array($this, 'handle_calc_lead_submission'));
        add_filter('manage_okna_lead_posts_columns', array($this, 'custom_columns'));
        add_action('manage_okna_lead_posts_custom_column', array($this, 'custom_column_content'), 10, 2);
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
    }

    /**
     * Регистрация типа записи для заявок
     */
    public function register_lead_post_type() {
        register_post_type('okna_lead', array(
            'labels' => array(
                'name' => 'Заявки',
                'singular_name' => 'Заявка',
                'add_new' => 'Добавить заявку',
                'add_new_item' => 'Добавить новую заявку',
                'edit_item' => 'Редактировать заявку',
                'new_item' => 'Новая заявка',
                'view_item' => 'Просмотр заявки',
                'search_items' => 'Поиск заявок',
                'not_found' => 'Заявок не найдено',
                'not_found_in_trash' => 'В корзине заявок не найдено',
                'menu_name' => 'Заявки',
            ),
            'public' => false,
            'show_ui' => true,
            'show_in_menu' => true,
            'menu_icon' => 'dashicons-feedback',
            'capability_type' => 'post',
            'hierarchical' => false,
            'supports' => array('title', 'custom-fields'),
            'has_archive' => false,
            'can_export' => true,
            'exclude_from_search' => true,
            'publicly_queryable' => false,
            'show_in_rest' => true,
        ));
    }

    /**
     * Добавление страницы настроек в админке
     */
    public function add_admin_menu() {
        add_submenu_page(
            'edit.php?post_type=okna_lead',
            'Настройки заявок',
            'Настройки',
            'manage_options',
            'okna-leads-settings',
            array($this, 'settings_page_html')
        );
    }

    /**
     * Регистрация настроек
     */
    public function register_settings() {
        register_setting('okna_leads_settings_group', 'okna_leads_email_enabled');
        register_setting('okna_leads_settings_group', 'okna_leads_email_to');
        register_setting('okna_leads_settings_group', 'okna_leads_email_subject');
        register_setting('okna_leads_settings_group', 'okna_leads_telegram_enabled');
        register_setting('okna_leads_settings_group', 'okna_leads_telegram_bot_token');
        register_setting('okna_leads_settings_group', 'okna_leads_telegram_chat_id');
    }

    /**
     * HTML страницы настроек
     */
    public function settings_page_html() {
        ?>
        <div class="wrap">
            <h1>Настройки заявок</h1>
            <form method="post" action="options.php">
                <?php settings_fields('okna_leads_settings_group'); ?>
                <?php do_settings_sections('okna_leads_settings_group'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">Отправка на Email</th>
                        <td>
                            <label>
                                <input type="checkbox" name="okna_leads_email_enabled" value="1" <?php checked(get_option('okna_leads_email_enabled'), '1'); ?>>
                                Включить отправку на email
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Email для получения заявок</th>
                        <td>
                            <input type="email" name="okna_leads_email_to" value="<?php echo esc_attr(get_option('okna_leads_email_to')); ?>" class="regular-text" placeholder="example@mail.ru">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Тема письма</th>
                        <td>
                            <input type="text" name="okna_leads_email_subject" value="<?php echo esc_attr(get_option('okna_leads_email_subject', 'Новая заявка с сайта')); ?>" class="regular-text">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Отправка в Telegram</th>
                        <td>
                            <label>
                                <input type="checkbox" name="okna_leads_telegram_enabled" value="1" <?php checked(get_option('okna_leads_telegram_enabled'), '1'); ?>>
                                Включить отправку в Telegram
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Telegram Bot Token</th>
                        <td>
                            <input type="text" name="okna_leads_telegram_bot_token" value="<?php echo esc_attr(get_option('okna_leads_telegram_bot_token')); ?>" class="regular-text" placeholder="123456789:ABCdefGHIjklMNOpqrsTUVwxyz">
                            <p class="description">Токен бота от @BotFather</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Telegram Chat ID</th>
                        <td>
                            <input type="text" name="okna_leads_telegram_chat_id" value="<?php echo esc_attr(get_option('okna_leads_telegram_chat_id')); ?>" class="regular-text" placeholder="-1001234567890">
                            <p class="description">ID чата или канала (можно узнать через @userinfobot)</p>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button('Сохранить настройки'); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Кастомные колонки в списке заявок
     */
    public function custom_columns($columns) {
        $new_columns = array();
        foreach ($columns as $key => $value) {
            if ($key === 'title') {
                $new_columns[$key] = $value;
                $new_columns['source'] = 'Источник';
                $new_columns['phone'] = 'Телефон';
                $new_columns['name'] = 'Имя';
                $new_columns['total'] = 'Итоговая цена';
                $new_columns['date'] = 'Дата';
            } else {
                $new_columns[$key] = $value;
            }
        }
        return $new_columns;
    }

    /**
     * Содержимое кастомных колонок
     */
    public function custom_column_content($column, $post_id) {
        switch ($column) {
            case 'source':
                $source = get_post_meta($post_id, '_lead_source', true);
                echo esc_html($source ?: '—');
                break;
            case 'name':
                echo esc_html(get_post_meta($post_id, '_lead_name', true));
                break;
            case 'phone':
                echo esc_html(get_post_meta($post_id, '_lead_phone', true));
                break;
            case 'total':
                $total = get_post_meta($post_id, '_lead_total_price', true);
                if ($total) {
                    echo number_format($total, 0, '', ' ') . ' ₽';
                } else {
                    echo '—';
                }
                break;
        }
    }

    /**
     * Добавление мета-боксов для деталей заявки
     */
    public function add_meta_boxes() {
        add_meta_box(
            'okna_lead_details',
            'Детали заявки',
            array($this, 'render_lead_details_meta_box'),
            'okna_lead',
            'normal',
            'high'
        );
    }

    /**
     * Рендер мета-бокса с деталями заявки
     */
    public function render_lead_details_meta_box($post) {
        wp_nonce_field('okna_lead_details_nonce', 'okna_lead_details_nonce');
        
        $source = get_post_meta($post->ID, '_lead_source', true);
        $name = get_post_meta($post->ID, '_lead_name', true);
        $phone = get_post_meta($post->ID, '_lead_phone', true);
        $comment = get_post_meta($post->ID, '_lead_comment', true);
        $need_measure = get_post_meta($post->ID, '_lead_need_measure', true);
        $telegram_pref = get_post_meta($post->ID, '_lead_telegram_pref', true);
        $total_price = get_post_meta($post->ID, '_lead_total_price', true);
        $old_price = get_post_meta($post->ID, '_lead_old_price', true);
        $width = get_post_meta($post->ID, '_lead_width', true);
        $height = get_post_meta($post->ID, '_lead_height', true);
        $quantity = get_post_meta($post->ID, '_lead_quantity', true);
        $category = get_post_meta($post->ID, '_lead_category', true);
        $object = get_post_meta($post->ID, '_lead_object', true);
        $object_price = get_post_meta($post->ID, '_lead_object_price', true);
        $film = get_post_meta($post->ID, '_lead_film', true);
        $film_price = get_post_meta($post->ID, '_lead_film_price', true);
        $services = maybe_unserialize(get_post_meta($post->ID, '_lead_services', true));
        $ip = get_post_meta($post->ID, '_lead_ip', true);
        $user_agent = get_post_meta($post->ID, '_lead_user_agent', true);
        ?>
        <style>
            .okna-lead-details { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
            .okna-lead-detail-row { margin-bottom: 12px; }
            .okna-lead-detail-label { font-weight: 600; color: #666; font-size: 12px; text-transform: uppercase; margin-bottom: 4px; }
            .okna-lead-detail-value { font-size: 14px; color: #23282d; padding: 8px; background: #f9f9f9; border-radius: 4px; }
            .okna-lead-section { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
            .okna-lead-section-title { font-size: 16px; font-weight: 600; margin-bottom: 12px; color: #23282d; }
            .okna-lead-services-list { list-style: none; padding: 0; margin: 0; }
            .okna-lead-services-list li { padding: 4px 0; border-bottom: 1px solid #eee; }
        </style>
        
        <div class="okna-lead-details">
            <div class="okna-lead-detail-row">
                <div class="okna-lead-detail-label">Источник</div>
                <div class="okna-lead-detail-value"><?php echo esc_html($source ?: '—'); ?></div>
            </div>
            <div class="okna-lead-detail-row">
                <div class="okna-lead-detail-label">Имя</div>
                <div class="okna-lead-detail-value"><?php echo esc_html($name ?: '—'); ?></div>
            </div>
            <div class="okna-lead-detail-row">
                <div class="okna-lead-detail-label">Телефон</div>
                <div class="okna-lead-detail-value"><?php echo esc_html($phone ?: '—'); ?></div>
            </div>
            <?php if ($total_price): ?>
            <div class="okna-lead-detail-row">
                <div class="okna-lead-detail-label">Итоговая цена</div>
                <div class="okna-lead-detail-value"><?php echo number_format($total_price, 0, '', ' ') . ' ₽'; ?></div>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if ($width || $height): ?>
        <div class="okna-lead-section">
            <div class="okna-lead-section-title">📐 Параметры из калькулятора</div>
            <div class="okna-lead-details">
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">Размер</div>
                    <div class="okna-lead-detail-value"><?php echo esc_html($width ?: '—') . ' × ' . esc_html($height ?: '—') . ' мм'; ?></div>
                </div>
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">Количество</div>
                    <div class="okna-lead-detail-value"><?php echo esc_html($quantity ?: '1'); ?></div>
                </div>
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">Категория</div>
                    <div class="okna-lead-detail-value"><?php echo esc_html($category ?: '—'); ?></div>
                </div>
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">Объект</div>
                    <div class="okna-lead-detail-value"><?php echo esc_html($object ?: '—'); ?> <?php echo $object_price ? '(+ ' . $object_price . ' ₽)' : ''; ?></div>
                </div>
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">Плёнка</div>
                    <div class="okna-lead-detail-value"><?php echo esc_html($film ?: '—'); ?> <?php echo $film_price ? '(+ ' . $film_price . ' ₽)' : ''; ?></div>
                </div>
                <?php if ($old_price): ?>
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">Старая цена</div>
                    <div class="okna-lead-detail-value"><?php echo number_format($old_price, 0, '', ' ') . ' ₽'; ?></div>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($services) && is_array($services)): ?>
            <div class="okna-lead-detail-row" style="margin-top: 12px;">
                <div class="okna-lead-detail-label">Услуги</div>
                <ul class="okna-lead-services-list">
                    <?php foreach ($services as $service): ?>
                    <li><?php echo esc_html($service); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($comment): ?>
        <div class="okna-lead-section">
            <div class="okna-lead-section-title">📝 Комментарий</div>
            <div class="okna-lead-detail-value" style="white-space: pre-wrap;"><?php echo esc_textarea($comment); ?></div>
        </div>
        <?php endif; ?>
        
        <div class="okna-lead-section">
            <div class="okna-lead-section-title">⚙️ Дополнительно</div>
            <div class="okna-lead-details">
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">Нужен замер</div>
                    <div class="okna-lead-detail-value"><?php echo $need_measure ? '✓ Да' : '— Нет'; ?></div>
                </div>
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">Удобно в Telegram</div>
                    <div class="okna-lead-detail-value"><?php echo $telegram_pref ? '✓ Да' : '— Нет'; ?></div>
                </div>
                <div class="okna-lead-detail-row">
                    <div class="okna-lead-detail-label">IP адрес</div>
                    <div class="okna-lead-detail-value"><?php echo esc_html($ip ?: '—'); ?></div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Обработка отправки заявки CTA
     */
    public function handle_lead_submission() {
        // Проверка nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'okna_lead_nonce')) {
            wp_send_json_error(array('message' => 'Ошибка безопасности'));
        }

        // Санитизация данных
        $name = sanitize_text_field($_POST['name'] ?? '');
        $phone = sanitize_text_field($_POST['phone'] ?? '');
        $comment = sanitize_textarea_field($_POST['comment'] ?? '');
        $need_measure = isset($_POST['need_measure']) ? 1 : 0;
        $telegram_pref = isset($_POST['telegram_pref']) ? 1 : 0;
        $privacy = isset($_POST['privacy']) ? 1 : 0;

        // Валидация
        if (empty($name) || empty($phone)) {
            wp_send_json_error(array('message' => 'Заполните имя и телефон'));
        }

        if (!$privacy) {
            wp_send_json_error(array('message' => 'Необходимо согласие с политикой конфиденциальности'));
        }

        // Создание записи заявки
        $post_id = wp_insert_post(array(
            'post_type' => 'okna_lead',
            'post_title' => 'Заявка от ' . $name . ' - ' . current_time('mysql'),
            'post_status' => 'publish',
        ));

        if (is_wp_error($post_id)) {
            wp_send_json_error(array('message' => 'Ошибка сохранения заявки'));
        }

        // Сохранение мета-данных
        update_post_meta($post_id, '_lead_source', 'CTA форма');
        update_post_meta($post_id, '_lead_name', $name);
        update_post_meta($post_id, '_lead_phone', $phone);
        update_post_meta($post_id, '_lead_comment', $comment);
        update_post_meta($post_id, '_lead_need_measure', $need_measure);
        update_post_meta($post_id, '_lead_telegram_pref', $telegram_pref);
        update_post_meta($post_id, '_lead_ip', $_SERVER['REMOTE_ADDR'] ?? '');
        update_post_meta($post_id, '_lead_user_agent', $_SERVER['HTTP_USER_AGENT'] ?? '');

        // Отправка уведомлений
        $this->send_email_notification($post_id, array(
            'name' => $name,
            'phone' => $phone,
            'comment' => $comment,
            'need_measure' => $need_measure,
            'telegram_pref' => $telegram_pref,
            'source' => 'CTA форма',
        ));
        $this->send_telegram_notification($post_id, array(
            'name' => $name,
            'phone' => $phone,
            'comment' => $comment,
            'need_measure' => $need_measure,
            'telegram_pref' => $telegram_pref,
            'source' => 'CTA форма',
        ));

        wp_send_json_success(array('message' => 'Заявка успешно отправлена'));
    }

    /**
     * Обработка отправки заявки из калькулятора
     */
    public function handle_calc_lead_submission() {
        try {
            // Проверка nonce
            if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'okna_lead_nonce')) {
                wp_send_json_error(array('message' => 'Ошибка безопасности'));
                return;
            }

            // Санитизация данных
            $phone = sanitize_text_field($_POST['phone'] ?? '');
            $privacy = isset($_POST['privacy']) ? 1 : 0;

            // Данные из калькулятора
            $width = absint($_POST['width'] ?? 0);
            $height = absint($_POST['height'] ?? 0);
            $quantity = absint($_POST['quantity'] ?? 1);
            $category = sanitize_text_field($_POST['category'] ?? '');
            $object = sanitize_text_field($_POST['object'] ?? '');
            $object_price = absint($_POST['object_price'] ?? 0);
            $film = sanitize_text_field($_POST['film'] ?? '');
            $film_price = absint($_POST['film_price'] ?? 0);
            
            // Парсим services из JSON
            $services_raw = $_POST['services'] ?? '[]';
            $services = is_array($services_raw) ? $services_raw : json_decode($services_raw, true);
            if (!is_array($services)) {
                $services = array();
            }
            $services = array_map('sanitize_text_field', $services);
            
            $total_price = absint($_POST['total_price'] ?? 0);
            $old_price = absint($_POST['old_price'] ?? 0);

            // Валидация
            if (empty($phone)) {
                wp_send_json_error(array('message' => 'Заполните телефон'));
                return;
            }

            if (!$privacy) {
                wp_send_json_error(array('message' => 'Необходимо согласие с политикой конфиденциальности'));
                return;
            }

            $name = 'Клиент калькулятора';

            // Создание записи заявки
            $post_id = wp_insert_post(array(
                'post_type' => 'okna_lead',
                'post_title' => 'Заявка из калькулятора - ' . $phone . ' - ' . current_time('mysql'),
                'post_status' => 'publish',
            ));

            if (is_wp_error($post_id)) {
                wp_send_json_error(array('message' => 'Ошибка сохранения заявки'));
                return;
            }

            // Сохранение мета-данных
            update_post_meta($post_id, '_lead_source', 'Калькулятор');
            update_post_meta($post_id, '_lead_name', $name);
            update_post_meta($post_id, '_lead_phone', $phone);
            update_post_meta($post_id, '_lead_total_price', $total_price);
            update_post_meta($post_id, '_lead_old_price', $old_price);
            update_post_meta($post_id, '_lead_width', $width);
            update_post_meta($post_id, '_lead_height', $height);
            update_post_meta($post_id, '_lead_quantity', $quantity);
            update_post_meta($post_id, '_lead_category', $category);
            update_post_meta($post_id, '_lead_object', $object);
            update_post_meta($post_id, '_lead_object_price', $object_price);
            update_post_meta($post_id, '_lead_film', $film);
            update_post_meta($post_id, '_lead_film_price', $film_price);
            update_post_meta($post_id, '_lead_services', serialize($services));
            update_post_meta($post_id, '_lead_ip', $_SERVER['REMOTE_ADDR'] ?? '');
            update_post_meta($post_id, '_lead_user_agent', $_SERVER['HTTP_USER_AGENT'] ?? '');

            // Отправка уведомлений (в try-catch внутри функций)
            $this->send_email_notification($post_id, array(
                'name' => $name,
                'phone' => $phone,
                'source' => 'Калькулятор',
                'width' => $width,
                'height' => $height,
                'quantity' => $quantity,
                'category' => $category,
                'object' => $object,
                'object_price' => $object_price,
                'film' => $film,
                'film_price' => $film_price,
                'services' => $services,
                'total_price' => $total_price,
                'old_price' => $old_price,
            ));
            $this->send_telegram_notification($post_id, array(
                'name' => $name,
                'phone' => $phone,
                'source' => 'Калькулятор',
                'width' => $width,
                'height' => $height,
                'quantity' => $quantity,
                'category' => $category,
                'object' => $object,
                'object_price' => $object_price,
                'film' => $film,
                'film_price' => $film_price,
                'services' => $services,
                'total_price' => $total_price,
                'old_price' => $old_price,
            ));

            wp_send_json_success(array('message' => 'Заявка успешно отправлена'));
            
        } catch (Exception $e) {
            error_log('Okna Leads Error: ' . $e->getMessage());
            wp_send_json_error(array('message' => 'Внутренняя ошибка: ' . $e->getMessage()));
        }
    }

    /**
     * Отправка уведомления на email
     */
    private function send_email_notification($post_id, $data) {
        if (!get_option('okna_leads_email_enabled')) {
            return;
        }

        $email_to = get_option('okna_leads_email_to');
        if (empty($email_to)) {
            return;
        }

        $subject = get_option('okna_leads_email_subject', 'Новая заявка с сайта');
        
        $message = "Новая заявка с сайта\n";
        $message .= "Источник: " . ($data['source'] ?? '—') . "\n\n";
        $message .= "Имя: " . ($data['name'] ?? '—') . "\n";
        $message .= "Телефон: " . ($data['phone'] ?? '—') . "\n";

        // Данные для CTA формы
        if (isset($data['comment'])) {
            $message .= "Комментарий: " . ($data['comment'] ?: '—') . "\n";
            $message .= "Нужен замер: " . (isset($data['need_measure']) && $data['need_measure'] ? 'Да' : 'Нет') . "\n";
            $message .= "Удобно в Telegram: " . (isset($data['telegram_pref']) && $data['telegram_pref'] ? 'Да' : 'Нет') . "\n";
        }

        // Данные для калькулятора
        if (isset($data['width'])) {
            $message .= "\n--- Данные калькулятора ---\n";
            $message .= "Размер: " . ($data['width'] ?? 0) . ' × ' . ($data['height'] ?? 0) . " мм\n";
            $message .= "Количество: " . ($data['quantity'] ?? 1) . "\n";
            $message .= "Категория: " . ($data['category'] ?? '—') . "\n";
            $message .= "Объект: " . ($data['object'] ?? '—') . " (+ " . ($data['object_price'] ?? 0) . " ₽)\n";
            $message .= "Плёнка: " . ($data['film'] ?? '—') . " (+ " . ($data['film_price'] ?? 0) . " ₽)\n";
            
            if (!empty($data['services'])) {
                $message .= "Услуги: " . implode(', ', $data['services']) . "\n";
            }
            
            $message .= "\nСтарая цена: " . number_format($data['old_price'] ?? 0, 0, '', ' ') . " ₽\n";
            $message .= "Итоговая цена: " . number_format($data['total_price'] ?? 0, 0, '', ' ') . " ₽\n";
        }

        $message .= "\nСсылка на заявку: " . admin_url('post.php?post=' . $post_id . '&action=edit');

        $headers = array('Content-Type: text/plain; charset=UTF-8');

        wp_mail($email_to, $subject, $message, $headers);
    }

    /**
     * Отправка уведомления в Telegram
     */
    private function send_telegram_notification($post_id, $data) {
        if (!get_option('okna_leads_telegram_enabled')) {
            return;
        }

        $bot_token = get_option('okna_leads_telegram_bot_token');
        $chat_id = get_option('okna_leads_telegram_chat_id');

        if (empty($bot_token) || empty($chat_id)) {
            return;
        }

        $source = $data['source'] ?? '—';
        $source_icon = $source === 'Калькулятор' ? '🧮' : '📝';
        
        $message = "🔔 <b>Новая заявка с сайта</b>\n\n";
        $message .= "{$source_icon} <b>Источник:</b> {$source}\n";
        $message .= "👤 <b>Имя:</b> " . ($data['name'] ?? '—') . "\n";
        $message .= "📞 <b>Телефон:</b> " . ($data['phone'] ?? '—') . "\n";

        // Данные для CTA формы
        if (isset($data['comment'])) {
            $message .= "📝 <b>Комментарий:</b> " . ($data['comment'] ?: '—') . "\n";
            $message .= "📏 <b>Нужен замер:</b> " . (isset($data['need_measure']) && $data['need_measure'] ? 'Да' : 'Нет') . "\n";
            $message .= "✈️ <b>Удобно в Telegram:</b> " . (isset($data['telegram_pref']) && $data['telegram_pref'] ? 'Да' : 'Нет') . "\n";
        }

        // Данные для калькулятора
        if (isset($data['width'])) {
            $message .= "\n<b>--- Данные калькулятора ---</b>\n";
            $message .= "📐 <b>Размер:</b> " . ($data['width'] ?? 0) . ' × ' . ($data['height'] ?? 0) . " мм\n";
            $message .= "🔢 <b>Количество:</b> " . ($data['quantity'] ?? 1) . "\n";
            $message .= "📁 <b>Категория:</b> " . ($data['category'] ?? '—') . "\n";
            $message .= "🏢 <b>Объект:</b> " . ($data['object'] ?? '—') . "\n";
            $message .= "🎬 <b>Плёнка:</b> " . ($data['film'] ?? '—') . "\n";
            
            if (!empty($data['services'])) {
                $message .= "🛠 <b>Услуги:</b> " . implode(', ', $data['services']) . "\n";
            }
            
            $message .= "\n💰 <b>Итоговая цена:</b> " . number_format($data['total_price'] ?? 0, 0, '', ' ') . " ₽\n";
        }

        $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
        
        wp_remote_post($url, array(
            'body' => array(
                'chat_id' => $chat_id,
                'text' => $message,
                'parse_mode' => 'HTML',
            ),
        ));
    }
}

// Инициализация класса
Okna_Leads::get_instance();
