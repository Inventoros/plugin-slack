<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Низкий запас',
            'warehouse_low' => 'Низкий запас на складе',
            'variant_low' => 'Низкий запас (вариант)',
            'out' => 'Нет в наличии',
            'adjusted' => 'Запасы скорректированы',
        ],
        'order' => [
            'created' => 'Заказ создан',
            'approved' => 'Заказ одобрен',
            'shipped' => 'Заказ отправлен',
            'cancelled' => 'Заказ отменён',
        ],
        'purchase_order' => [
            'sent' => 'Заказ поставщику отправлен',
            'received' => 'Заказ поставщику получен',
        ],
        'approval' => [
            'requested' => 'Запрошено одобрение',
            'decided' => 'Решение по одобрению принято',
        ],
        'return' => [
            'requested' => 'Запрошен возврат',
        ],
        'shipment' => [
            'delivered' => 'Отправление доставлено',
        ],
        'import' => [
            'finished' => 'Импорт завершён',
        ],
    ],

    'titles' => [
        'low_stock' => 'Низкий запас: :name',
        'out_of_stock' => 'Нет в наличии: :name',
        'warehouse_low_stock' => 'Низкий запас на складе :warehouse: :name',
        'adjusted' => 'Запасы скорректированы: :name :quantity',
        'order_created' => 'Новый заказ :number',
        'order_approved' => 'Заказ :number одобрен',
        'order_shipped' => 'Заказ :number отправлен',
        'order_cancelled' => 'Заказ :number отменён',
        'po_sent' => 'Заказ поставщику :number отправлен',
        'po_received' => 'Заказ поставщику :number получен',
        'approval_requested' => 'Требуется одобрение: :what',
        'approval_approved' => 'Одобрено: :what',
        'approval_rejected' => 'Отклонено: :what',
        'return_requested' => 'Запрошен возврат :number',
        'shipment_delivered' => 'Заказ :number доставлен',
        'import_completed' => 'Импорт :what завершён',
        'import_failed' => 'Импорт :what не удался',
    ],

    'summaries' => [
        'on_hand' => 'В наличии: :quantity (минимум :minimum).',
        'warehouse_on_hand' => 'В наличии на складе :warehouse: :quantity.',
        'adjusted' => 'Остаток изменился с :before на :after.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'По заказу :order. Причина: :reason',
        'shipment' => ':carrier, трек-номер :tracking',
        'import_completed' => 'Создано: :imported, обновлено: :updated.',
        'import_failed' => 'Импорт остановлен из-за ошибки. Откройте «Импорт/экспорт», чтобы узнать подробности.',
    ],

    'fields' => [
        'sku' => 'Артикул',
        'on_hand' => 'В наличии',
        'minimum' => 'Минимум',
        'category' => 'Категория',
        'warehouse' => 'Склад',
        'location' => 'Место хранения',
        'adjustment_type' => 'Тип',
        'reason' => 'Причина',
        'value' => 'Стоимость',
        'by' => 'Кем',
        'customer' => 'Клиент',
        'total' => 'Итого',
        'units' => 'Единицы',
        'status' => 'Статус',
        'supplier' => 'Поставщик',
        'expected' => 'Ожидается',
        'requested_by' => 'Запросил',
        'decided_by' => 'Решение принял',
        'notes' => 'Примечания',
        'amount' => 'Сумма',
        'reference' => 'Ссылка',
        'order' => 'Заказ',
        'refund' => 'Возврат средств',
        'carrier' => 'Перевозчик',
        'tracking' => 'Отслеживание',
        'imported' => 'Создано',
        'updated' => 'Обновлено',
        'skipped' => 'Пропущено',
        'errors' => 'Ошибки',
    ],

    'imports' => [
        'products' => 'товаров',
        'orders' => 'заказов',
        'users' => 'пользователей',
        'other' => 'данных',
    ],

    'no_customer' => 'Без клиента',

    'buttons' => [
        'open' => 'Открыть в Inventoros',
        'approve' => 'Одобрить',
        'reject' => 'Отклонить',
        'cancel' => 'Отмена',
        'confirm_title' => 'Одобрить этот запрос?',
        'confirm_text' => 'Запрос будет одобрен от имени вашего пользователя Inventoros с вашими правами.',
    ],

    'digest' => [
        'title' => '{1} 1 обновление Inventoros|[2,*] Обновлений Inventoros: :count',
        'summary' => '{1} Сводка: 1 событие|[2,*] Сводка, событий: :count',
        'hourly' => 'Ежечасная сводка',
        'daily' => 'Ежедневная сводка',
        'more' => 'И ещё :count в журнале доставки',
    ],

    'test' => [
        'title' => 'Inventoros подключён',
        'body' => 'Уведомления от :organization будут появляться в этом канале.',
    ],

    'interactive' => [
        'not_linked' => 'Привяжите свой аккаунт Slack к пользователю Inventoros, прежде чем одобрять из Slack: :url',
        'decided_approved' => 'Одобрено пользователем :name из Slack.',
        'decided_rejected' => 'Отклонено пользователем :name из Slack.',
        'reject_title' => 'Отклонить запрос',
        'reason' => 'Почему запрос отклонён?',
        'reason_required' => 'Укажите причину.',
    ],

    'link' => [
        'dm' => 'Пользователь, вошедший в Inventoros как :name (:email), запросил привязку этого аккаунта Slack к своему пользователю. После этого одобрения из Slack будут выполняться от имени этого пользователя. Подтверждайте, только если это вы.',
        'confirm' => 'Да, привязать мой аккаунт',
        'ignore' => 'Это не вы? Просто проигнорируйте это сообщение: ничего не будет привязано без вашего подтверждения. Запрос истекает через 30 минут.',
        'done' => 'Ваш аккаунт Slack теперь привязан к :name в Inventoros.',
        'invalid' => 'Этот запрос на привязку недействителен или истёк. Начните заново в разделе «Мой аккаунт Slack» в Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'Канал выключен.',
    ],

    'flash' => [
        'connection_saved' => 'Подключение Slack сохранено. Токен проверяется в фоновом режиме.',
        'connection_deleted' => 'Подключение Slack удалено.',
        'verify_queued' => 'Токен проверяется в фоновом режиме. Обновите страницу через минуту, чтобы увидеть результат.',
        'channel_saved' => 'Канал сохранён.',
        'channel_deleted' => 'Канал удалён.',
        'test_queued' => 'Тестовое сообщение поставлено в очередь. Результат появится в журнале доставки.',
        'rule_saved' => 'Правило сохранено.',
        'rule_deleted' => 'Правило удалено.',
        'resend_queued' => 'Доставка снова поставлена в очередь.',
        'resent_many' => '{0} Нет неудачных доставок для повторной отправки.|{1} 1 неудачная доставка снова поставлена в очередь.|[2,*] Неудачных доставок снова поставлено в очередь: :count.',
        'not_dead' => 'Повторно отправить можно только неудачные доставки.',
        'link_sent' => 'Проверьте Slack: мы отправили вам личное сообщение. Подтвердите его там, чтобы завершить привязку.',
        'link_removed' => 'Аккаунт Slack отвязан.',
    ],

    'validation' => [
        'secret_required' => 'Для интерактивных кнопок нужен секрет подписи приложения.',
        'webhook_required' => 'Укажите URL входящего вебхука.',
        'webhook_invalid' => 'Используйте URL входящего вебхука из Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'Выберите подключение с токеном бота.',
        'channel_required' => 'Укажите ID или название канала Slack.',
        'unknown_warehouse' => 'Выберите склады из этой организации.',
        'unknown_category' => 'Выберите категории из этой организации.',
        'not_interactive' => 'Это подключение не принимает интерактивные запросы.',
    ],
];
