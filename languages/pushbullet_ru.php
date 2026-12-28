<?php

$dictionary = array(
	'PUSHBULLET_API_KEY' => 'API-ключ:',
	'PUSHBULLET_RECIPIENTS' => 'ID устройства-получателя:',
	'PUSHBULLET_MIN_LEVEL' => 'Минимальный уровень сообщения:',
	'PUSHBULLET_PREFIX' => 'Префикс сообщения:',
	'PUSHBULLET_LOG_SENDING' => 'Отправка на %s, заголовок: %s, данные: %s',
	'PUSHBULLET_ERROR' => 'Ошибка Pushbullet: %s, %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
