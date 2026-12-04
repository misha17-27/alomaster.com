<?php
require dirname(__DIR__) . '/crud.php';

crud([
    'section' => 'slides', 'table' => 'slides', 'folder' => 'slides',
    'title' => __('Слайдер'), 'add' => __('Добавить слайд'), 'edit' => __('Редактировать слайд'),
    'subtitle' => e(__('Слайды на главной странице. Скрытые слайды не показываются на сайте.')),
    'fields' => [
        ['eyebrow', 'ml', __('Надзаголовок'), ['ph' => 'Kompüter və noutbuk təmiri']],
        ['title', 'ml_area', __('Заголовок'), ['required' => true, 'rows' => 2, 'hint' => e(__('<1>текст</1> — выделенная цветом часть, <br> — перенос строки.'))]],
        ['text', 'ml_area', __('Текст'), ['rows' => 3]],
        ['btn1_text', 'ml', __('Кнопка 1 — текст')],
        ['btn2_text', 'ml', __('Кнопка 2 — текст')],
        ['image', 'image', __('Изображение'), ['required' => true, 'hint' => e(__('Рекомендуемый размер 1600×1000 px.'))]],
        ['btn1_url', 'url', __('Кнопка 1 — ссылка'), ['side' => true, 'ph' => 'qiymet-sorgusu.php', 'hint' => e(__('«whatsapp» — ссылка на WhatsApp.'))]],
        ['btn2_url', 'url', __('Кнопка 2 — ссылка'), ['side' => true, 'ph' => 'xidmetler.php']],
        ['is_active', 'check', __('Показывать на сайте')],
    ],
    'columns' => fn($r) => [
        $r['image'] ? '<img src="' . e(media_url($r['image'])) . '" alt="">' : '',
        rich($r['title_az']),
        e($r['eyebrow_az']) . ' · ' . e(excerpt($r['text_az'], 90)),
    ],
]);
