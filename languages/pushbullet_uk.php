<?php

$dictionary = array(
	'PUSHBULLET_API_KEY' => 'API-ключ:',
	'PUSHBULLET_RECIPIENTS' => 'ID пристрою-одержувача:',
	'PUSHBULLET_MIN_LEVEL' => 'Мінімальний рівень повідомлення:',
	'PUSHBULLET_PREFIX' => 'Префікс повідомлення:',
	'PUSHBULLET_LOG_SENDING' => 'Надсилання на %s, заголовок: %s, дані: %s',
	'PUSHBULLET_ERROR' => 'Помилка Pushbullet: %s, %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
