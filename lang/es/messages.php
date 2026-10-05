<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Stock bajo',
            'warehouse_low' => 'Stock bajo en un almacén',
            'variant_low' => 'Stock bajo (variante)',
            'out' => 'Sin stock',
            'adjusted' => 'Stock ajustado',
        ],
        'order' => [
            'created' => 'Pedido creado',
            'approved' => 'Pedido aprobado',
            'shipped' => 'Pedido enviado',
            'cancelled' => 'Pedido cancelado',
        ],
        'purchase_order' => [
            'sent' => 'Orden de compra enviada',
            'received' => 'Orden de compra recibida',
        ],
        'approval' => [
            'requested' => 'Aprobación solicitada',
            'decided' => 'Aprobación resuelta',
        ],
        'return' => [
            'requested' => 'Devolución solicitada',
        ],
        'shipment' => [
            'delivered' => 'Envío entregado',
        ],
        'import' => [
            'finished' => 'Importación finalizada',
        ],
    ],

    'titles' => [
        'low_stock' => 'Stock bajo: :name',
        'out_of_stock' => 'Sin stock: :name',
        'warehouse_low_stock' => 'Stock bajo en :warehouse: :name',
        'adjusted' => 'Stock ajustado: :name :quantity',
        'order_created' => 'Nuevo pedido :number',
        'order_approved' => 'Pedido :number aprobado',
        'order_shipped' => 'Pedido :number enviado',
        'order_cancelled' => 'Pedido :number cancelado',
        'po_sent' => 'Orden de compra :number enviada',
        'po_received' => 'Orden de compra :number recibida',
        'approval_requested' => 'Aprobación necesaria: :what',
        'approval_approved' => 'Aprobado: :what',
        'approval_rejected' => 'Rechazado: :what',
        'return_requested' => 'Devolución :number solicitada',
        'shipment_delivered' => 'Pedido :number entregado',
        'import_completed' => 'Importación de :what finalizada',
        'import_failed' => 'Importación de :what fallida',
    ],

    'summaries' => [
        'on_hand' => ':quantity en existencia (mínimo :minimum).',
        'warehouse_on_hand' => ':quantity en existencia en :warehouse.',
        'adjusted' => 'Las existencias pasaron de :before a :after.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'Para el pedido :order. Motivo: :reason',
        'shipment' => ':carrier, seguimiento :tracking',
        'import_completed' => ':imported creados, :updated actualizados.',
        'import_failed' => 'La importación se detuvo por un error. Abra Importar/Exportar para ver qué ocurrió.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => 'En existencia',
        'minimum' => 'Mínimo',
        'category' => 'Categoría',
        'warehouse' => 'Almacén',
        'location' => 'Ubicación',
        'adjustment_type' => 'Tipo',
        'reason' => 'Motivo',
        'value' => 'Valor',
        'by' => 'Por',
        'customer' => 'Cliente',
        'total' => 'Total',
        'units' => 'Unidades',
        'status' => 'Estado',
        'supplier' => 'Proveedor',
        'expected' => 'Prevista',
        'requested_by' => 'Solicitado por',
        'decided_by' => 'Resuelto por',
        'notes' => 'Notas',
        'amount' => 'Importe',
        'reference' => 'Referencia',
        'order' => 'Pedido',
        'refund' => 'Reembolso',
        'carrier' => 'Transportista',
        'tracking' => 'Seguimiento',
        'imported' => 'Creados',
        'updated' => 'Actualizados',
        'skipped' => 'Omitidos',
        'errors' => 'Errores',
    ],

    'imports' => [
        'products' => 'productos',
        'orders' => 'pedidos',
        'users' => 'usuarios',
        'other' => 'datos',
    ],

    'no_customer' => 'Sin cliente',

    'buttons' => [
        'open' => 'Abrir en Inventoros',
        'approve' => 'Aprobar',
        'reject' => 'Rechazar',
        'cancel' => 'Cancelar',
        'confirm_title' => '¿Aprobar esta solicitud?',
        'confirm_text' => 'Se aprueba como su usuario de Inventoros, con sus permisos.',
    ],

    'digest' => [
        'title' => '{1} 1 actualización de Inventoros|[2,*] :count actualizaciones de Inventoros',
        'summary' => '{1} Resumen de 1 evento|[2,*] Resumen de :count eventos',
        'hourly' => 'Resumen cada hora',
        'daily' => 'Resumen diario',
        'more' => 'Y :count más en el registro de envíos',
    ],

    'test' => [
        'title' => 'Inventoros está conectado',
        'body' => 'Las notificaciones de :organization aparecerán en este canal.',
    ],

    'interactive' => [
        'not_linked' => 'Vincule su cuenta de Slack a su usuario de Inventoros antes de aprobar desde Slack: :url',
        'decided_approved' => 'Aprobado por :name desde Slack.',
        'decided_rejected' => 'Rechazado por :name desde Slack.',
        'reject_title' => 'Rechazar solicitud',
        'reason' => '¿Por qué se rechaza?',
        'reason_required' => 'Introduzca un motivo.',
    ],

    'link' => [
        'dm' => 'Alguien que ha iniciado sesión en Inventoros como :name (:email) ha pedido vincular esta cuenta de Slack a ese usuario. Las aprobaciones que haga desde Slack se realizarán entonces como ese usuario. Confirme solo si es usted.',
        'confirm' => 'Sí, vincular mi cuenta',
        'ignore' => '¿No es usted? Ignore este mensaje; no se vincula nada hasta que lo confirme. La solicitud caduca en 30 minutos.',
        'done' => 'Su cuenta de Slack ya está vinculada a :name en Inventoros.',
        'invalid' => 'Esta solicitud de vinculación no es válida o ha caducado. Vuelva a empezar desde Mi cuenta de Slack en Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'El canal está desactivado.',
    ],

    'flash' => [
        'connection_saved' => 'Conexión de Slack guardada. Comprobando el token en segundo plano.',
        'connection_deleted' => 'Conexión de Slack eliminada.',
        'verify_queued' => 'Comprobando el token en segundo plano. Recargue en un momento para ver el resultado.',
        'channel_saved' => 'Canal guardado.',
        'channel_deleted' => 'Canal eliminado.',
        'test_queued' => 'Mensaje de prueba en cola. Su resultado aparecerá en el registro de envíos.',
        'rule_saved' => 'Regla guardada.',
        'rule_deleted' => 'Regla eliminada.',
        'resend_queued' => 'Envío puesto de nuevo en cola.',
        'resent_many' => '{0} No hay envíos fallidos para reenviar.|{1} 1 envío fallido puesto de nuevo en cola.|[2,*] :count envíos fallidos puestos de nuevo en cola.',
        'not_dead' => 'Solo se pueden reenviar los envíos fallidos.',
        'link_sent' => 'Revise Slack: le hemos enviado un mensaje directo. Confírmelo allí para terminar la vinculación.',
        'link_removed' => 'Cuenta de Slack desvinculada.',
    ],

    'validation' => [
        'secret_required' => 'Los botones interactivos necesitan el secreto de firma de la app.',
        'webhook_required' => 'Introduzca la URL del webhook entrante.',
        'webhook_invalid' => 'Use una URL de webhook entrante de Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'Elija una conexión con token de bot.',
        'channel_required' => 'Introduzca el ID o el nombre del canal de Slack.',
        'unknown_warehouse' => 'Elija almacenes de esta organización.',
        'unknown_category' => 'Elija categorías de esta organización.',
        'not_interactive' => 'Esta conexión no acepta solicitudes interactivas.',
    ],
];
