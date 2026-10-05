<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Scorte basse',
            'warehouse_low' => 'Scorte basse in un magazzino',
            'variant_low' => 'Scorte basse (variante)',
            'out' => 'Esaurito',
            'adjusted' => 'Scorte rettificate',
        ],
        'order' => [
            'created' => 'Ordine creato',
            'approved' => 'Ordine approvato',
            'shipped' => 'Ordine spedito',
            'cancelled' => 'Ordine annullato',
        ],
        'purchase_order' => [
            'sent' => 'Ordine di acquisto inviato',
            'received' => 'Ordine di acquisto ricevuto',
        ],
        'approval' => [
            'requested' => 'Approvazione richiesta',
            'decided' => 'Approvazione decisa',
        ],
        'return' => [
            'requested' => 'Reso richiesto',
        ],
        'shipment' => [
            'delivered' => 'Spedizione consegnata',
        ],
        'import' => [
            'finished' => 'Importazione completata',
        ],
    ],

    'titles' => [
        'low_stock' => 'Scorte basse: :name',
        'out_of_stock' => 'Esaurito: :name',
        'warehouse_low_stock' => 'Scorte basse in :warehouse: :name',
        'adjusted' => 'Scorte rettificate: :name :quantity',
        'order_created' => 'Nuovo ordine :number',
        'order_approved' => 'Ordine :number approvato',
        'order_shipped' => 'Ordine :number spedito',
        'order_cancelled' => 'Ordine :number annullato',
        'po_sent' => 'Ordine di acquisto :number inviato',
        'po_received' => 'Ordine di acquisto :number ricevuto',
        'approval_requested' => 'Approvazione necessaria: :what',
        'approval_approved' => 'Approvato: :what',
        'approval_rejected' => 'Rifiutato: :what',
        'return_requested' => 'Reso :number richiesto',
        'shipment_delivered' => 'Ordine :number consegnato',
        'import_completed' => 'Importazione :what completata',
        'import_failed' => 'Importazione :what non riuscita',
    ],

    'summaries' => [
        'on_hand' => ':quantity disponibili (minimo :minimum).',
        'warehouse_on_hand' => ':quantity disponibili in :warehouse.',
        'adjusted' => 'La disponibilità è passata da :before a :after.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'Per l\'ordine :order. Motivo: :reason',
        'shipment' => ':carrier, tracking :tracking',
        'import_completed' => ':imported creati, :updated aggiornati.',
        'import_failed' => 'L\'importazione si è interrotta per un errore. Apri Importa/Esporta per vedere cosa è successo.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => 'Disponibili',
        'minimum' => 'Minimo',
        'category' => 'Categoria',
        'warehouse' => 'Magazzino',
        'location' => 'Ubicazione',
        'adjustment_type' => 'Tipo',
        'reason' => 'Motivo',
        'value' => 'Valore',
        'by' => 'Da',
        'customer' => 'Cliente',
        'total' => 'Totale',
        'units' => 'Unità',
        'status' => 'Stato',
        'supplier' => 'Fornitore',
        'expected' => 'Prevista',
        'requested_by' => 'Richiesto da',
        'decided_by' => 'Deciso da',
        'notes' => 'Note',
        'amount' => 'Importo',
        'reference' => 'Riferimento',
        'order' => 'Ordine',
        'refund' => 'Rimborso',
        'carrier' => 'Corriere',
        'tracking' => 'Tracking',
        'imported' => 'Creati',
        'updated' => 'Aggiornati',
        'skipped' => 'Saltati',
        'errors' => 'Errori',
    ],

    'imports' => [
        'products' => 'prodotti',
        'orders' => 'ordini',
        'users' => 'utenti',
        'other' => 'dati',
    ],

    'no_customer' => 'Nessun cliente',

    'buttons' => [
        'open' => 'Apri in Inventoros',
        'approve' => 'Approva',
        'reject' => 'Rifiuta',
        'cancel' => 'Annulla',
        'confirm_title' => 'Approvare questa richiesta?',
        'confirm_text' => 'Verrà approvata come tuo utente Inventoros, con i tuoi permessi.',
    ],

    'digest' => [
        'title' => '{1} 1 aggiornamento Inventoros|[2,*] :count aggiornamenti Inventoros',
        'summary' => '{1} Riepilogo di 1 evento|[2,*] Riepilogo di :count eventi',
        'hourly' => 'Riepilogo orario',
        'daily' => 'Riepilogo giornaliero',
        'more' => 'E altri :count nel registro invii',
    ],

    'test' => [
        'title' => 'Inventoros è collegato',
        'body' => 'Le notifiche di :organization appariranno in questo canale.',
    ],

    'interactive' => [
        'not_linked' => 'Collega il tuo account Slack al tuo utente Inventoros prima di approvare da Slack: :url',
        'decided_approved' => 'Approvato da :name tramite Slack.',
        'decided_rejected' => 'Rifiutato da :name tramite Slack.',
        'reject_title' => 'Rifiuta richiesta',
        'reason' => 'Perché viene rifiutata?',
        'reason_required' => 'Inserisci un motivo.',
    ],

    'link' => [
        'dm' => 'Una persona che ha effettuato l\'accesso a Inventoros come :name (:email) ha chiesto di collegare questo account Slack a quell\'utente. Le approvazioni che darai da Slack verranno quindi effettuate come quell\'utente. Conferma solo se sei tu.',
        'confirm' => 'Sì, collega il mio account',
        'ignore' => 'Non sei tu? Ignora questo messaggio; nulla viene collegato finché non confermi. La richiesta scade tra 30 minuti.',
        'done' => 'Il tuo account Slack è ora collegato a :name in Inventoros.',
        'invalid' => 'Questa richiesta di collegamento non è valida o è scaduta. Ricomincia da Il mio account Slack in Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'Il canale è disattivato.',
    ],

    'flash' => [
        'connection_saved' => 'Connessione Slack salvata. Verifica del token in background.',
        'connection_deleted' => 'Connessione Slack eliminata.',
        'verify_queued' => 'Verifica del token in background. Ricarica tra un momento per vedere il risultato.',
        'channel_saved' => 'Canale salvato.',
        'channel_deleted' => 'Canale eliminato.',
        'test_queued' => 'Messaggio di prova in coda. Il risultato apparirà nel registro invii.',
        'rule_saved' => 'Regola salvata.',
        'rule_deleted' => 'Regola eliminata.',
        'resend_queued' => 'Invio rimesso in coda.',
        'resent_many' => '{0} Nessun invio non riuscito da reinviare.|{1} 1 invio non riuscito rimesso in coda.|[2,*] :count invii non riusciti rimessi in coda.',
        'not_dead' => 'Solo gli invii non riusciti possono essere reinviati.',
        'link_sent' => 'Controlla Slack: ti abbiamo inviato un messaggio diretto. Confermalo lì per completare il collegamento.',
        'link_removed' => 'Account Slack scollegato.',
    ],

    'validation' => [
        'secret_required' => 'I pulsanti interattivi richiedono il signing secret dell\'app.',
        'webhook_required' => 'Inserisci l\'URL del webhook in entrata.',
        'webhook_invalid' => 'Usa un URL di webhook in entrata di Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'Scegli una connessione con token bot.',
        'channel_required' => 'Inserisci l\'ID o il nome del canale Slack.',
        'unknown_warehouse' => 'Scegli magazzini di questa organizzazione.',
        'unknown_category' => 'Scegli categorie di questa organizzazione.',
        'not_interactive' => 'Questa connessione non accetta richieste interattive.',
    ],
];
