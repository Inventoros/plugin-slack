<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Estoque baixo',
            'warehouse_low' => 'Estoque baixo em um depósito',
            'variant_low' => 'Estoque baixo (variante)',
            'out' => 'Sem estoque',
            'adjusted' => 'Estoque ajustado',
        ],
        'order' => [
            'created' => 'Pedido criado',
            'approved' => 'Pedido aprovado',
            'shipped' => 'Pedido enviado',
            'cancelled' => 'Pedido cancelado',
        ],
        'purchase_order' => [
            'sent' => 'Pedido de compra enviado',
            'received' => 'Pedido de compra recebido',
        ],
        'approval' => [
            'requested' => 'Aprovação solicitada',
            'decided' => 'Aprovação decidida',
        ],
        'return' => [
            'requested' => 'Devolução solicitada',
        ],
        'shipment' => [
            'delivered' => 'Remessa entregue',
        ],
        'import' => [
            'finished' => 'Importação concluída',
        ],
    ],

    'titles' => [
        'low_stock' => 'Estoque baixo: :name',
        'out_of_stock' => 'Sem estoque: :name',
        'warehouse_low_stock' => 'Estoque baixo em :warehouse: :name',
        'adjusted' => 'Estoque ajustado: :name :quantity',
        'order_created' => 'Novo pedido :number',
        'order_approved' => 'Pedido :number aprovado',
        'order_shipped' => 'Pedido :number enviado',
        'order_cancelled' => 'Pedido :number cancelado',
        'po_sent' => 'Pedido de compra :number enviado',
        'po_received' => 'Pedido de compra :number recebido',
        'approval_requested' => 'Aprovação necessária: :what',
        'approval_approved' => 'Aprovado: :what',
        'approval_rejected' => 'Rejeitado: :what',
        'return_requested' => 'Devolução :number solicitada',
        'shipment_delivered' => 'Pedido :number entregue',
        'import_completed' => 'Importação de :what concluída',
        'import_failed' => 'Falha na importação de :what',
    ],

    'summaries' => [
        'on_hand' => ':quantity em estoque (mínimo :minimum).',
        'warehouse_on_hand' => ':quantity em estoque em :warehouse.',
        'adjusted' => 'O estoque passou de :before para :after.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'Do pedido :order. Motivo: :reason',
        'shipment' => ':carrier, rastreio :tracking',
        'import_completed' => ':imported criados, :updated atualizados.',
        'import_failed' => 'A importação parou com um erro. Abra Importar/Exportar para ver o que aconteceu.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => 'Em estoque',
        'minimum' => 'Mínimo',
        'category' => 'Categoria',
        'warehouse' => 'Depósito',
        'location' => 'Localização',
        'adjustment_type' => 'Tipo',
        'reason' => 'Motivo',
        'value' => 'Valor',
        'by' => 'Por',
        'customer' => 'Cliente',
        'total' => 'Total',
        'units' => 'Unidades',
        'status' => 'Status',
        'supplier' => 'Fornecedor',
        'expected' => 'Previsto',
        'requested_by' => 'Solicitado por',
        'decided_by' => 'Decidido por',
        'notes' => 'Observações',
        'amount' => 'Valor',
        'reference' => 'Referência',
        'order' => 'Pedido',
        'refund' => 'Reembolso',
        'carrier' => 'Transportadora',
        'tracking' => 'Rastreio',
        'imported' => 'Criados',
        'updated' => 'Atualizados',
        'skipped' => 'Ignorados',
        'errors' => 'Erros',
    ],

    'imports' => [
        'products' => 'produtos',
        'orders' => 'pedidos',
        'users' => 'usuários',
        'other' => 'dados',
    ],

    'no_customer' => 'Sem cliente',

    'buttons' => [
        'open' => 'Abrir no Inventoros',
        'approve' => 'Aprovar',
        'reject' => 'Rejeitar',
        'cancel' => 'Cancelar',
        'confirm_title' => 'Aprovar esta solicitação?',
        'confirm_text' => 'Ela será aprovada como seu usuário do Inventoros, com suas permissões.',
    ],

    'digest' => [
        'title' => '{1} 1 atualização do Inventoros|[2,*] :count atualizações do Inventoros',
        'summary' => '{1} Resumo de 1 evento|[2,*] Resumo de :count eventos',
        'hourly' => 'Resumo por hora',
        'daily' => 'Resumo diário',
        'more' => 'E mais :count no registro de envios',
    ],

    'test' => [
        'title' => 'O Inventoros está conectado',
        'body' => 'As notificações de :organization aparecerão neste canal.',
    ],

    'interactive' => [
        'not_linked' => 'Vincule sua conta do Slack ao seu usuário do Inventoros antes de aprovar pelo Slack: :url',
        'decided_approved' => 'Aprovado por :name pelo Slack.',
        'decided_rejected' => 'Rejeitado por :name pelo Slack.',
        'reject_title' => 'Rejeitar solicitação',
        'reason' => 'Por que está sendo rejeitada?',
        'reason_required' => 'Informe um motivo.',
    ],

    'link' => [
        'dm' => 'Alguém conectado ao Inventoros como :name (:email) pediu para vincular esta conta do Slack a esse usuário. As aprovações que você fizer pelo Slack serão feitas como esse usuário. Confirme somente se for você.',
        'confirm' => 'Sim, vincular minha conta',
        'ignore' => 'Não foi você? Ignore esta mensagem; nada é vinculado até você confirmar. A solicitação expira em 30 minutos.',
        'done' => 'Sua conta do Slack agora está vinculada a :name no Inventoros.',
        'invalid' => 'Esta solicitação de vínculo é inválida ou expirou. Comece novamente em Minha conta do Slack no Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'O canal está desativado.',
    ],

    'flash' => [
        'connection_saved' => 'Conexão com o Slack salva. Verificando o token em segundo plano.',
        'connection_deleted' => 'Conexão com o Slack excluída.',
        'verify_queued' => 'Verificando o token em segundo plano. Recarregue em instantes para ver o resultado.',
        'channel_saved' => 'Canal salvo.',
        'channel_deleted' => 'Canal excluído.',
        'test_queued' => 'Mensagem de teste na fila. O resultado aparece no registro de envios.',
        'rule_saved' => 'Regra salva.',
        'rule_deleted' => 'Regra excluída.',
        'resend_queued' => 'Envio colocado na fila novamente.',
        'resent_many' => '{0} Nenhum envio com falha para reenviar.|{1} 1 envio com falha colocado na fila novamente.|[2,*] :count envios com falha colocados na fila novamente.',
        'not_dead' => 'Somente envios com falha podem ser reenviados.',
        'link_sent' => 'Confira o Slack: enviamos uma mensagem direta para você. Confirme lá para concluir o vínculo.',
        'link_removed' => 'Conta do Slack desvinculada.',
    ],

    'validation' => [
        'secret_required' => 'Os botões interativos precisam do signing secret do app.',
        'webhook_required' => 'Informe a URL do webhook de entrada.',
        'webhook_invalid' => 'Use uma URL de webhook de entrada do Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'Escolha uma conexão com token de bot.',
        'channel_required' => 'Informe o ID ou o nome do canal do Slack.',
        'unknown_warehouse' => 'Escolha depósitos desta organização.',
        'unknown_category' => 'Escolha categorias desta organização.',
        'not_interactive' => 'Esta conexão não aceita solicitações interativas.',
    ],
];
