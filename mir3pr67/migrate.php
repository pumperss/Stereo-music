<?php
require_once 'config/database.php';

// Этот скрипт нужно запустить один раз для миграции
// Откройте в браузере: http://localhost/stereo-music/migrate.php

echo "<pre>";

// Читаем старых пользователей из localStorage (нужно передать через JS)
// Временно создаем API для получения данных
?>
<script>
// Запустите этот код в консоли браузера на странице index.html
async function migrateUsers() {
    const users = JSON.parse(localStorage.getItem('stereo_music_users') || '[]');
    
    for (const user of users) {
        const response = await fetch('api/register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                username: user.username,
                email: user.email,
                password: atob(user.password) // Расшифровываем пароль
            })
        });
        const result = await response.json();
        console.log(`Миграция ${user.username}:`, result.success ? 'OK' : 'ERROR');
    }
}
// Вызовите функцию в консоли
</script>