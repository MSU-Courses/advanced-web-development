<?php

// Установить cookie "theme" со значением "dark" на 30 дней:
setcookie("theme", "dark", time() + 60*60*24*30);

// Проверить, установлен ли cookie и вывести его:
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

if ($theme === 'dark') {
   echo "У вас включена темная тема";
} else {
   echo "У вас включена светлая тема";
}
