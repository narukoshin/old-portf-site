<?php
    session_start();
    require_once __DIR__ . '/autoload.php';
    config::set(__DIR__ . '/config.json');

    $lang = new language;

    /**
     * Reading database login information and connecting to database
     */
    $db = config::get()->database;
    new database($db->hostname, $db->username, $db->password, $db->database);

    $lang::translate([
        'en' => [
            '{nav.home}'        => 'home',
            '{nav.about}'       => 'about me',
            '{nav.contact}'     => 'contact',
            '{nav.blog}'        => 'blog',
            '{nav.language}'    => 'language',
            '{profile.name}'    => 'Hello. I\'m Naru Koshin...',
            '{profile.job}'     => 'Web developer and software engineer',
            '{about.title}'     => 'About Naru Koshin',
            '{about.content}'   => '
                 Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br>
                Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.<br><br>
                Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
            '{contact_me.title}' => 'Contact me',
            '{contact_me.name}' => 'name',
            '{contact_me.email}' => 'email',
            '{contact_me.message}' => 'message',
            '{contact_me.send}' => 'Send'
        ],
        'ru' => [
            '{nav.home}'        => 'главная',
            '{nav.about}'       => 'про меня',
            '{nav.contact}'     => 'контакты',
            '{nav.blog}'        => 'блог',
            '{nav.language}'    => 'язык',
            '{profile.name}'    => 'Привет. Я Нару Косин...',
            '{profile.job}'     => 'Веб-разработчик и инженер программного обеспечения',
            '{about.title}'     => 'О Нару Косине',
            '{about.content}'   => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.<br>
                Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
            '{contact_me.title}' => 'свяжитесь со мной',
            '{contact_me.name}' => 'имя',
            '{contact_me.email}' => 'почта',
            '{contact_me.message}' => 'сообщение',
            '{contact_me.send}' => 'Отправить'
        ],
        'ja' => [
            '{nav.home}'        => 'ホーム',
            '{nav.about}'       => '私について',
            '{nav.contact}'     => '連絡して',
            '{nav.blog}'        => 'ブログ',
            '{nav.language}'    => '言語',
            '{profile.name}'    => 'こんにちは。なる湖心です。',
            '{profile.job}'     => 'ウェブデベロッパーとソフトウェアエンジニア',
            '{about.title}'     => 'なる湖心について',
            '{about.content}'   => 'サンプルテキストです。ダミーのコンテンツがここに入ります。',
            '{contact_me.title}' => '私に連絡して',
            '{contact_me.name}' => '名前',
            '{contact_me.email}' => 'メール',
            '{contact_me.message}' => 'メッセージ',
            '{contact_me.send}' => '送る'
        ]
    ]);

    require_once __DIR__ . '/../vendor/route/App.php';
    require_once __DIR__ . '/../vendor/route/Request.php';
    require_once __DIR__ . '/../vendor/route/Route.php';
    require_once __DIR__ . '/../vendor/route/function.php';
    require_once __DIR__ . '/route.php';