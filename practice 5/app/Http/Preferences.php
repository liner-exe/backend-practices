<?php

namespace App\Http;

final class Preferences
{
    public function save(string $page): never
    {
        $login = trim($_POST['user_login'] ?? '');
        $theme = $_POST['theme'] ?? 'light';
        $lang = $_POST['lang'] ?? 'ru';

        if (!in_array($theme, ['light', 'dark', 'colorblind'], true)) {
            $theme = 'light';
        }
        if (!in_array($lang, ['ru', 'en'], true)) {
            $lang = 'ru';
        }

        $cookieOptions = [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'samesite' => 'Lax',
        ];
        setcookie('pref_login', $login, $cookieOptions);
        setcookie('pref_theme', $theme, $cookieOptions);
        setcookie('pref_lang', $lang, $cookieOptions);

        $_SESSION['user_login'] = $login;

        session_write_close();

        header('Location: ' . $page);
        exit;
    }

    public function getUserPreferences(): array
    {
        $login = $_COOKIE['pref_login'] ?? ($_SESSION['user_login'] ?? '');
        $theme = $_COOKIE['pref_theme'] ?? 'light';
        $lang = ($_COOKIE['pref_lang'] ?? '') === 'en' ? 'en' : 'ru';

        $i18n = [
            'ru' => [
                'nav' => [
                    'users' => 'Пользователи',
                    'reviews' => 'Отзывы',
                    'documents' => 'PDF-Документы',
                    'delivery' => 'Доставка',
                    'contacts' => 'Контакты',
                    'statistics' => 'Статистика',
                ],
                'settings' => [
                    'greeting' => $login !== '' ? "Привет, {$login}!" : 'Вы вошли как Гость',
                    'login_placeholder' => 'Ваш логин',
                    'theme_light' => 'Светлая тема',
                    'theme_dark' => 'Тёмная тема',
                    'theme_colorblind' => 'Для цветовой слепоты',
                    'apply' => 'Применить',
                ],
                'dialogs' => [
                    'cancel_edit' => 'Отменить редактирование?',
                    'save_changes' => 'Сохранить изменения?',
                    'create_user' => 'Создать пользователя?',
                    'delete_user' => 'Удалить пользователя?',
                    'create_review' => 'Создать отзыв?',
                    'delete_review' => 'Удалить отзыв?',
                ],
                'documents' => [
                    'title' => 'Хранилище PDF-документов',
                    'upload_label' => 'Выберите PDF-файл для загрузки на сервер:',
                    'upload_button' => 'Загрузить PDF',
                    'table_id' => 'ID',
                    'table_name' => 'Имя файла',
                    'table_author' => 'Загрузил',
                    'table_date' => 'Дата загрузки',
                    'table_action' => 'Действие',
                    'download_button' => 'Открыть / Скачать PDF',
                    'no_files' => 'Загруженных PDF-документов пока нет.',
                ],
                'users' => [
                    'management' => 'Управление пользователями',
                    'table_name' => 'Имя',
                    'table_management' => 'Управление',
                    'create' => 'Создать пользователя',
                    'update' => 'Обновить пользователя',
                    'create_button' => 'Создать',
                    'save_button' => 'Сохранить',
                    'cancel_button' => 'Отмена',
                ],
                'reviews' => [
                    'management' => 'Управление отзывами',
                    'table_user_id' => 'ID пользователя',
                    'table_name' => 'Имя',
                    'table_rating' => 'Оценка',
                    'table_review' => 'Отзыв',
                    'table_management' => 'Управление',
                    'create' => 'Создать отзыв',
                    'update' => 'Обновить отзыв',
                    'form_user_id' => 'ID пользователя',
                    'form_review_id' => 'ID отзыва',
                    'form_rating' => 'Оценка',
                    'form_text' => 'Текст отзыва',
                    'create_button' => 'Создать',
                    'save_button' => 'Сохранить',
                    'cancel_button' => 'Отмена',
                ],
                'delivery' => [
                    'title' => 'Доставка | Маркетплейс',
                    'heading' => 'Условия доставки маркетплейса',
                    'intro' => 'Мы доставляем заказы по всей стране через свою курьерскую службу и партнёров.',
                    'methods_heading' => 'Способы получения заказа',
                    'methods' => [
                        [
                            'Курьерская доставка до двери',
                            'Ежедневно с 09:00 до 21:00. Перед оплатой заказ можно примерить.',
                        ],
                        [
                            'Пункты выдачи заказов (ПВЗ)',
                            'Более 500 пунктов. Заказ хранится бесплатно до 7 календарных дней.',
                        ],
                        ['Постаматы', 'Заказ можно забрать круглосуточно по коду из СМС.'],
                    ],
                    'rates_heading' => 'Сроки и стоимость',
                    'rates' => [
                        'По городу от 1 до 2 рабочих дней. Бесплатно при заказе от 2 000 ₽.',
                        'В регионы от 3 до 7 рабочих дней в зависимости от удалённости.',
                    ],
                    'returns_heading' => 'Правила возврата',
                    'returns' => 'Товар надлежащего качества можно вернуть '
                        . 'в любой пункт выдачи в течение 14 дней после получения.',
                ],
                'contacts' => [
                    'title' => 'Контакты и реквизиты | Маркетплейс',
                    'heading' => 'Контакты службы поддержки',
                    'phone' => 'Горячая линия (бесплатно по РФ)',
                    'email' => 'Электронная почта',
                    'hours' => 'Режим работы поддержки',
                    'hours_value' => 'Круглосуточно, 24/7',
                    'office' => 'Центральный офис',
                    'address' => 'г. Москва, ул. Примерная, д. 10',
                    'details_heading' => 'Юридические реквизиты',
                    'company' => 'Полное наименование',
                    'company_name' => 'ООО «Маркетплейс Онлайн»',
                    'registration' => 'ОГРН',
                    'tax' => 'ИНН / КПП',
                    'bank' => 'Банк',
                    'bank_name' => 'ПАО «Сбербанк»',
                    'account' => 'Расчётный счёт',
                    'correspondent' => 'Корреспондентский счёт',
                    'bank_code' => 'БИК',
                ],
            ],
            'en' => [
                'nav' => [
                    'users' => 'Users',
                    'reviews' => 'Reviews',
                    'documents' => 'PDF Documents',
                    'delivery' => 'Delivery',
                    'contacts' => 'Contacts',
                    'statistics' => 'Statistics',
                ],
                'settings' => [
                    'greeting' => $login !== '' ? "Hello, {$login}!" : 'Logged in as Guest',
                    'login_placeholder' => 'Your login',
                    'theme_light' => 'Light theme',
                    'theme_dark' => 'Dark theme',
                    'theme_colorblind' => 'Colorblind mode',
                    'apply' => 'Apply',
                ],
                'dialogs' => [
                    'cancel_edit' => 'Cancel editing?',
                    'save_changes' => 'Save changes?',
                    'create_user' => 'Create this user?',
                    'delete_user' => 'Delete this user?',
                    'create_review' => 'Create this review?',
                    'delete_review' => 'Delete this review?',
                ],
                'documents' => [
                    'title' => 'PDF Document Storage',
                    'upload_label' => 'Select a PDF file to upload to the server:',
                    'upload_button' => 'Upload PDF',
                    'table_id' => 'ID',
                    'table_name' => 'File Name',
                    'table_author' => 'Uploaded By',
                    'table_date' => 'Upload Date',
                    'table_action' => 'Action',
                    'download_button' => 'Open / Download PDF',
                    'no_files' => 'No PDF documents uploaded yet.',
                ],
                'users' => [
                    'management' => 'Users management',
                    'table_name' => 'Name',
                    'table_management' => 'Management',
                    'create' => 'Create user',
                    'update' => 'Update user',
                    'create_button' => 'Create',
                    'save_button' => 'Save',
                    'cancel_button' => 'Cancel',
                ],
                'reviews' => [
                    'management' => 'Reviews management',
                    'table_user_id' => 'User ID',
                    'table_name' => 'Name',
                    'table_rating' => 'Rating',
                    'table_review' => 'Review',
                    'table_management' => 'Management',
                    'create' => 'Create review',
                    'update' => 'Update review',
                    'form_user_id' => 'User ID',
                    'form_review_id' => 'Review ID',
                    'form_rating' => 'Rating',
                    'form_text' => 'Review text',
                    'create_button' => 'Create',
                    'save_button' => 'Save',
                    'cancel_button' => 'Cancel',
                ],
                'delivery' => [
                    'title' => 'Delivery | Marketplace',
                    'heading' => 'Delivery terms',
                    'intro' => 'We deliver nationwide through our own couriers and delivery partners.',
                    'methods_heading' => 'Delivery options',
                    'methods' => [
                        [
                            'Door-to-door delivery',
                            'Daily from 09:00 to 21:00. You can try items on before paying.',
                        ],
                        [
                            'Pickup points',
                            'Over 500 locations hold orders for up to 7 calendar days free of charge.',
                        ],
                        ['Parcel lockers', 'Pick up your order any time using the code sent by text.'],
                    ],
                    'rates_heading' => 'Delivery times and fees',
                    'rates' => [
                        'Within the city, delivery takes 1 to 2 business days. Free on orders of ₽2,000 or more.',
                        'For other regions, delivery takes 3 to 7 business days depending on the destination.',
                    ],
                    'returns_heading' => 'Returns',
                    'returns' => 'You can return items in good condition to any pickup point '
                        . 'within 14 days of receiving them.',
                ],
                'contacts' => [
                    'title' => 'Contacts and company details | Marketplace',
                    'heading' => 'Customer support contacts',
                    'phone' => 'Hotline (toll-free within Russia)',
                    'email' => 'Email',
                    'hours' => 'Support hours',
                    'hours_value' => '24/7',
                    'office' => 'Head office',
                    'address' => '10 Primernaya St., Moscow',
                    'details_heading' => 'Company details',
                    'company' => 'Registered name',
                    'company_name' => 'Marketplace Online LLC',
                    'registration' => 'Registration number (OGRN)',
                    'tax' => 'Tax identification and registration codes (INN / KPP)',
                    'bank' => 'Bank',
                    'bank_name' => 'Sberbank PJSC',
                    'account' => 'Current account',
                    'correspondent' => 'Correspondent account',
                    'bank_code' => 'Bank identification code (BIK)',
                ],
            ],
        ];

        return [
            'login' => $login,
            'theme' => $theme,
            'lang' => $lang,
            't' => $i18n[$lang] ?? $i18n['ru'],
        ];
    }

    public function themeClass(string $theme): string
    {
        return match ($theme) {
            'dark' => 'theme-dark',
            'colorblind' => 'theme-colorblind',
            default => '',
        };
    }
}
