<?php

$dictionary = array(
	'PUSHBULLET_API_KEY' => 'API Key:',
	'PUSHBULLET_RECIPIENTS' => 'Recipient device(s) ID(s):',
	'PUSHBULLET_MIN_LEVEL' => 'Minimum message level:',
	'PUSHBULLET_PREFIX' => 'Message prefix:',
	'PUSHBULLET_LOG_SENDING' => 'Sending to %s title: %s, data: %s',
	'PUSHBULLET_ERROR' => 'Pushbullet error: %s, %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
