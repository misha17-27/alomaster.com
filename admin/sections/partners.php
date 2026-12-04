<?php
require dirname(__DIR__) . '/crud.php';

crud([
    'section' => 'partners', 'table' => 'partners', 'folder' => 'partners',
    'title' => __('Партнёры'), 'add' => __('Добавить партнёра'), 'edit' => __('Редактировать партнёра'),
    'subtitle' => e(__('Логотипы для карусели «Əməkdaşlar» и отдельной страницы партнёров.')),
    'fields' => [
        ['name', 'text', __('Название компании'), ['required' => true]],
        ['url', 'url', __('Сайт компании'), ['ph' => 'https://…']],
        ['logo', 'image', __('Логотип'), ['required' => true, 'hint' => e(__('PNG/JPG/WEBP, желательно на белом или прозрачном фоне.'))]],
        ['is_active', 'check', __('Показывать на сайте')],
    ],
    'columns' => fn($r) => [
        $r['logo'] ? '<img src="' . e(media_url($r['logo'])) . '" alt="" class="contain">' : '',
        e($r['name']),
        $r['url'] ? e($r['url']) : '—',
    ],
]);
