<?php
require dirname(__DIR__) . '/crud.php';

crud([
    'section' => 'services', 'table' => 'services', 'folder' => 'services',
    'title' => __('Услуги'), 'add' => __('Добавить услугу'), 'edit' => __('Редактировать услугу'),
    'subtitle' => e(__('На главной показываются только названия, на странице «Услуги» — названия и описания.')),
    'fields' => [
        ['title', 'ml', __('Название'), ['required' => true]],
        ['intro', 'ml_area', __('Короткое описание'), ['rows' => 3]],
        ['body', 'ml_area', __('Подробности (пункты)'), ['rows' => 8, 'hint' => e(__('Одна строка — один пункт списка. Формат: «Заголовок: текст».'))]],
        ['icon', 'icon', __('Иконка')],
        ['slug', 'slug', __('Адрес (slug)'), ['side' => true, 'from' => 'title_az', 'hint' => e(__('Часть ссылки: xidmetler#slug. Пусто — создастся из названия.'))]],
        ['show_home', 'check', __('Показывать на главной')],
        ['is_active', 'check', __('Показывать на сайте')],
    ],
    'defaults' => ['icon' => 's-diag', 'show_home' => 1, 'is_active' => 1],
    'columns' => fn($r) => [
        '<span class="sort-icon">' . icon($r['icon'] ?: 's-diag') . '</span>',
        e($r['title_az']),
        e($r['title_' . (admin_lang() === 'az' ? 'ru' : admin_lang())] ?: $r['title_az']) . ' · ' . e($r['slug']) . ($r['show_home'] ? '' : ' · ' . e(__('не на главной'))),
    ],
]);
