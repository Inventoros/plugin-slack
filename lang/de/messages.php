<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Niedriger Bestand',
            'warehouse_low' => 'Niedriger Bestand in einem Lager',
            'variant_low' => 'Niedriger Bestand (Variante)',
            'out' => 'Nicht vorrätig',
            'adjusted' => 'Bestand korrigiert',
        ],
        'order' => [
            'created' => 'Auftrag erstellt',
            'approved' => 'Auftrag genehmigt',
            'shipped' => 'Auftrag versendet',
            'cancelled' => 'Auftrag storniert',
        ],
        'purchase_order' => [
            'sent' => 'Bestellung gesendet',
            'received' => 'Bestellung eingegangen',
        ],
        'approval' => [
            'requested' => 'Genehmigung angefordert',
            'decided' => 'Genehmigung entschieden',
        ],
        'return' => [
            'requested' => 'Retoure angefordert',
        ],
        'shipment' => [
            'delivered' => 'Sendung zugestellt',
        ],
        'import' => [
            'finished' => 'Import abgeschlossen',
        ],
    ],

    'titles' => [
        'low_stock' => 'Niedriger Bestand: :name',
        'out_of_stock' => 'Nicht vorrätig: :name',
        'warehouse_low_stock' => 'Niedriger Bestand in :warehouse: :name',
        'adjusted' => 'Bestand korrigiert: :name :quantity',
        'order_created' => 'Neuer Auftrag :number',
        'order_approved' => 'Auftrag :number genehmigt',
        'order_shipped' => 'Auftrag :number versendet',
        'order_cancelled' => 'Auftrag :number storniert',
        'po_sent' => 'Bestellung :number gesendet',
        'po_received' => 'Bestellung :number eingegangen',
        'approval_requested' => 'Genehmigung erforderlich: :what',
        'approval_approved' => 'Genehmigt: :what',
        'approval_rejected' => 'Abgelehnt: :what',
        'return_requested' => 'Retoure :number angefordert',
        'shipment_delivered' => 'Auftrag :number zugestellt',
        'import_completed' => ':what-Import abgeschlossen',
        'import_failed' => ':what-Import fehlgeschlagen',
    ],

    'summaries' => [
        'on_hand' => ':quantity vorrätig (Minimum :minimum).',
        'warehouse_on_hand' => ':quantity vorrätig in :warehouse.',
        'adjusted' => 'Bestand von :before auf :after geändert.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'Für Auftrag :order. Grund: :reason',
        'shipment' => ':carrier, Sendungsnummer :tracking',
        'import_completed' => ':imported erstellt, :updated aktualisiert.',
        'import_failed' => 'Der Import wurde mit einem Fehler abgebrochen. Öffnen Sie Import/Export, um Details zu sehen.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => 'Vorrätig',
        'minimum' => 'Minimum',
        'category' => 'Kategorie',
        'warehouse' => 'Lager',
        'location' => 'Lagerplatz',
        'adjustment_type' => 'Typ',
        'reason' => 'Grund',
        'value' => 'Wert',
        'by' => 'Von',
        'customer' => 'Kunde',
        'total' => 'Summe',
        'units' => 'Einheiten',
        'status' => 'Status',
        'supplier' => 'Lieferant',
        'expected' => 'Erwartet',
        'requested_by' => 'Angefordert von',
        'decided_by' => 'Entschieden von',
        'notes' => 'Notizen',
        'amount' => 'Betrag',
        'reference' => 'Referenz',
        'order' => 'Auftrag',
        'refund' => 'Erstattung',
        'carrier' => 'Versanddienstleister',
        'tracking' => 'Sendungsverfolgung',
        'imported' => 'Erstellt',
        'updated' => 'Aktualisiert',
        'skipped' => 'Übersprungen',
        'errors' => 'Fehler',
    ],

    'imports' => [
        'products' => 'Produkt',
        'orders' => 'Auftrags',
        'users' => 'Benutzer',
        'other' => 'Daten',
    ],

    'no_customer' => 'Kein Kunde',

    'buttons' => [
        'open' => 'In Inventoros öffnen',
        'approve' => 'Genehmigen',
        'reject' => 'Ablehnen',
        'cancel' => 'Abbrechen',
        'confirm_title' => 'Diese Anfrage genehmigen?',
        'confirm_text' => 'Die Genehmigung erfolgt als Ihr Inventoros-Benutzer mit Ihren Berechtigungen.',
    ],

    'digest' => [
        'title' => '{1} 1 Inventoros-Update|[2,*] :count Inventoros-Updates',
        'summary' => '{1} Zusammenfassung von 1 Ereignis|[2,*] Zusammenfassung von :count Ereignissen',
        'hourly' => 'Stündliche Zusammenfassung',
        'daily' => 'Tägliche Zusammenfassung',
        'more' => 'Und :count weitere im Zustellprotokoll',
    ],

    'test' => [
        'title' => 'Inventoros ist verbunden',
        'body' => 'Benachrichtigungen von :organization erscheinen in diesem Kanal.',
    ],

    'interactive' => [
        'not_linked' => 'Verknüpfen Sie Ihr Slack-Konto mit Ihrem Inventoros-Benutzer, bevor Sie aus Slack genehmigen: :url',
        'decided_approved' => 'Von :name aus Slack genehmigt.',
        'decided_rejected' => 'Von :name aus Slack abgelehnt.',
        'reject_title' => 'Anfrage ablehnen',
        'reason' => 'Warum wird sie abgelehnt?',
        'reason_required' => 'Geben Sie einen Grund ein.',
    ],

    'link' => [
        'dm' => 'Jemand, der in Inventoros als :name (:email) angemeldet ist, hat angefordert, dieses Slack-Konto mit diesem Benutzer zu verknüpfen. Genehmigungen, die Sie aus Slack erteilen, erfolgen dann als dieser Benutzer. Bestätigen Sie nur, wenn Sie das sind.',
        'confirm' => 'Ja, mein Konto verknüpfen',
        'ignore' => 'Nicht Sie? Ignorieren Sie diese Nachricht. Es wird nichts verknüpft, bis Sie bestätigen. Die Anfrage läuft in 30 Minuten ab.',
        'done' => 'Ihr Slack-Konto ist jetzt mit :name in Inventoros verknüpft.',
        'invalid' => 'Diese Verknüpfungsanfrage ist ungültig oder abgelaufen. Beginnen Sie erneut unter Mein Slack-Konto in Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'Der Kanal ist ausgeschaltet.',
    ],

    'flash' => [
        'connection_saved' => 'Slack-Verbindung gespeichert. Das Token wird im Hintergrund geprüft.',
        'connection_deleted' => 'Slack-Verbindung gelöscht.',
        'verify_queued' => 'Das Token wird im Hintergrund geprüft. Laden Sie die Seite gleich neu, um das Ergebnis zu sehen.',
        'channel_saved' => 'Kanal gespeichert.',
        'channel_deleted' => 'Kanal gelöscht.',
        'test_queued' => 'Testnachricht in die Warteschlange gestellt. Das Ergebnis erscheint im Zustellprotokoll.',
        'rule_saved' => 'Regel gespeichert.',
        'rule_deleted' => 'Regel gelöscht.',
        'resend_queued' => 'Zustellung erneut in die Warteschlange gestellt.',
        'resent_many' => '{0} Keine fehlgeschlagenen Zustellungen zum erneuten Senden.|{1} 1 fehlgeschlagene Zustellung erneut in die Warteschlange gestellt.|[2,*] :count fehlgeschlagene Zustellungen erneut in die Warteschlange gestellt.',
        'not_dead' => 'Nur fehlgeschlagene Zustellungen können erneut gesendet werden.',
        'link_sent' => 'Sehen Sie in Slack nach: Wir haben Ihnen eine Direktnachricht gesendet. Bestätigen Sie sie dort, um die Verknüpfung abzuschließen.',
        'link_removed' => 'Verknüpfung des Slack-Kontos aufgehoben.',
    ],

    'validation' => [
        'secret_required' => 'Interaktive Schaltflächen benötigen das Signing Secret der App.',
        'webhook_required' => 'Geben Sie die URL des eingehenden Webhooks ein.',
        'webhook_invalid' => 'Verwenden Sie eine URL eines eingehenden Webhooks von Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'Wählen Sie eine Verbindung mit Bot-Token.',
        'channel_required' => 'Geben Sie die ID oder den Namen des Slack-Kanals ein.',
        'unknown_warehouse' => 'Wählen Sie Lager aus dieser Organisation.',
        'unknown_category' => 'Wählen Sie Kategorien aus dieser Organisation.',
        'not_interactive' => 'Diese Verbindung akzeptiert keine interaktiven Anfragen.',
    ],
];
