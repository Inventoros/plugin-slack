<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Lage voorraad',
            'warehouse_low' => 'Lage voorraad in een magazijn',
            'variant_low' => 'Lage voorraad (variant)',
            'out' => 'Niet op voorraad',
            'adjusted' => 'Voorraad gecorrigeerd',
        ],
        'order' => [
            'created' => 'Order aangemaakt',
            'approved' => 'Order goedgekeurd',
            'shipped' => 'Order verzonden',
            'cancelled' => 'Order geannuleerd',
        ],
        'purchase_order' => [
            'sent' => 'Inkooporder verzonden',
            'received' => 'Inkooporder ontvangen',
        ],
        'approval' => [
            'requested' => 'Goedkeuring aangevraagd',
            'decided' => 'Goedkeuring beoordeeld',
        ],
        'return' => [
            'requested' => 'Retour aangevraagd',
        ],
        'shipment' => [
            'delivered' => 'Zending bezorgd',
        ],
        'import' => [
            'finished' => 'Import voltooid',
        ],
    ],

    'titles' => [
        'low_stock' => 'Lage voorraad: :name',
        'out_of_stock' => 'Niet op voorraad: :name',
        'warehouse_low_stock' => 'Lage voorraad in :warehouse: :name',
        'adjusted' => 'Voorraad gecorrigeerd: :name :quantity',
        'order_created' => 'Nieuwe order :number',
        'order_approved' => 'Order :number goedgekeurd',
        'order_shipped' => 'Order :number verzonden',
        'order_cancelled' => 'Order :number geannuleerd',
        'po_sent' => 'Inkooporder :number verzonden',
        'po_received' => 'Inkooporder :number ontvangen',
        'approval_requested' => 'Goedkeuring nodig: :what',
        'approval_approved' => 'Goedgekeurd: :what',
        'approval_rejected' => 'Afgewezen: :what',
        'return_requested' => 'Retour :number aangevraagd',
        'shipment_delivered' => 'Order :number bezorgd',
        'import_completed' => 'Import van :what voltooid',
        'import_failed' => 'Import van :what mislukt',
    ],

    'summaries' => [
        'on_hand' => ':quantity op voorraad (minimum :minimum).',
        'warehouse_on_hand' => ':quantity op voorraad in :warehouse.',
        'adjusted' => 'Voorraad ging van :before naar :after.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'Voor order :order. Reden: :reason',
        'shipment' => ':carrier, trackingnummer :tracking',
        'import_completed' => ':imported aangemaakt, :updated bijgewerkt.',
        'import_failed' => 'De import is gestopt door een fout. Open Import/Export om te zien wat er is gebeurd.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => 'Op voorraad',
        'minimum' => 'Minimum',
        'category' => 'Categorie',
        'warehouse' => 'Magazijn',
        'location' => 'Locatie',
        'adjustment_type' => 'Type',
        'reason' => 'Reden',
        'value' => 'Waarde',
        'by' => 'Door',
        'customer' => 'Klant',
        'total' => 'Totaal',
        'units' => 'Eenheden',
        'status' => 'Status',
        'supplier' => 'Leverancier',
        'expected' => 'Verwacht',
        'requested_by' => 'Aangevraagd door',
        'decided_by' => 'Beoordeeld door',
        'notes' => 'Notities',
        'amount' => 'Bedrag',
        'reference' => 'Referentie',
        'order' => 'Order',
        'refund' => 'Terugbetaling',
        'carrier' => 'Vervoerder',
        'tracking' => 'Tracking',
        'imported' => 'Aangemaakt',
        'updated' => 'Bijgewerkt',
        'skipped' => 'Overgeslagen',
        'errors' => 'Fouten',
    ],

    'imports' => [
        'products' => 'producten',
        'orders' => 'orders',
        'users' => 'gebruikers',
        'other' => 'gegevens',
    ],

    'no_customer' => 'Geen klant',

    'buttons' => [
        'open' => 'Openen in Inventoros',
        'approve' => 'Goedkeuren',
        'reject' => 'Afwijzen',
        'cancel' => 'Annuleren',
        'confirm_title' => 'Dit verzoek goedkeuren?',
        'confirm_text' => 'Het wordt goedgekeurd als je Inventoros-gebruiker, met jouw rechten.',
    ],

    'digest' => [
        'title' => '{1} 1 Inventoros-update|[2,*] :count Inventoros-updates',
        'summary' => '{1} Samenvatting van 1 gebeurtenis|[2,*] Samenvatting van :count gebeurtenissen',
        'hourly' => 'Samenvatting per uur',
        'daily' => 'Dagelijkse samenvatting',
        'more' => 'En nog :count in het verzendlogboek',
    ],

    'test' => [
        'title' => 'Inventoros is gekoppeld',
        'body' => 'Meldingen van :organization verschijnen in dit kanaal.',
    ],

    'interactive' => [
        'not_linked' => 'Koppel je Slack-account aan je Inventoros-gebruiker voordat je vanuit Slack goedkeurt: :url',
        'decided_approved' => 'Goedgekeurd door :name vanuit Slack.',
        'decided_rejected' => 'Afgewezen door :name vanuit Slack.',
        'reject_title' => 'Verzoek afwijzen',
        'reason' => 'Waarom wordt het afgewezen?',
        'reason_required' => 'Geef een reden op.',
    ],

    'link' => [
        'dm' => 'Iemand die bij Inventoros is aangemeld als :name (:email) heeft gevraagd dit Slack-account aan die gebruiker te koppelen. Goedkeuringen die je vanuit Slack geeft, worden dan als die gebruiker gedaan. Bevestig alleen als jij dit bent.',
        'confirm' => 'Ja, koppel mijn account',
        'ignore' => 'Niet jij? Negeer dit bericht; er wordt niets gekoppeld totdat je bevestigt. Het verzoek verloopt na 30 minuten.',
        'done' => 'Je Slack-account is nu gekoppeld aan :name in Inventoros.',
        'invalid' => 'Dit koppelverzoek is ongeldig of verlopen. Begin opnieuw via Mijn Slack-account in Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'Het kanaal is uitgeschakeld.',
    ],

    'flash' => [
        'connection_saved' => 'Slack-koppeling opgeslagen. Het token wordt op de achtergrond gecontroleerd.',
        'connection_deleted' => 'Slack-koppeling verwijderd.',
        'verify_queued' => 'Het token wordt op de achtergrond gecontroleerd. Laad de pagina zo opnieuw om het resultaat te zien.',
        'channel_saved' => 'Kanaal opgeslagen.',
        'channel_deleted' => 'Kanaal verwijderd.',
        'test_queued' => 'Testbericht in de wachtrij geplaatst. Het resultaat verschijnt in het verzendlogboek.',
        'rule_saved' => 'Regel opgeslagen.',
        'rule_deleted' => 'Regel verwijderd.',
        'resend_queued' => 'Verzending opnieuw in de wachtrij geplaatst.',
        'resent_many' => '{0} Geen mislukte verzendingen om opnieuw te versturen.|{1} 1 mislukte verzending opnieuw in de wachtrij geplaatst.|[2,*] :count mislukte verzendingen opnieuw in de wachtrij geplaatst.',
        'not_dead' => 'Alleen mislukte verzendingen kunnen opnieuw worden verstuurd.',
        'link_sent' => 'Kijk in Slack: we hebben je een direct bericht gestuurd. Bevestig het daar om het koppelen af te ronden.',
        'link_removed' => 'Slack-account ontkoppeld.',
    ],

    'validation' => [
        'secret_required' => 'Voor interactieve knoppen is het signing secret van de app nodig.',
        'webhook_required' => 'Voer de URL van de inkomende webhook in.',
        'webhook_invalid' => 'Gebruik een URL van een inkomende webhook van Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'Kies een koppeling met een bottoken.',
        'channel_required' => 'Voer de ID of naam van het Slack-kanaal in.',
        'unknown_warehouse' => 'Kies magazijnen uit deze organisatie.',
        'unknown_category' => 'Kies categorieën uit deze organisatie.',
        'not_interactive' => 'Deze koppeling accepteert geen interactieve verzoeken.',
    ],
];
