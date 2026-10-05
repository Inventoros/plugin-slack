<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Niski stan',
            'warehouse_low' => 'Niski stan w magazynie',
            'variant_low' => 'Niski stan (wariant)',
            'out' => 'Brak na stanie',
            'adjusted' => 'Skorygowano stan',
        ],
        'order' => [
            'created' => 'Utworzono zamówienie',
            'approved' => 'Zatwierdzono zamówienie',
            'shipped' => 'Wysłano zamówienie',
            'cancelled' => 'Anulowano zamówienie',
        ],
        'purchase_order' => [
            'sent' => 'Wysłano zamówienie zakupu',
            'received' => 'Przyjęto zamówienie zakupu',
        ],
        'approval' => [
            'requested' => 'Poproszono o zatwierdzenie',
            'decided' => 'Podjęto decyzję o zatwierdzeniu',
        ],
        'return' => [
            'requested' => 'Zgłoszono zwrot',
        ],
        'shipment' => [
            'delivered' => 'Dostarczono przesyłkę',
        ],
        'import' => [
            'finished' => 'Zakończono import',
        ],
    ],

    'titles' => [
        'low_stock' => 'Niski stan: :name',
        'out_of_stock' => 'Brak na stanie: :name',
        'warehouse_low_stock' => 'Niski stan w :warehouse: :name',
        'adjusted' => 'Skorygowano stan: :name :quantity',
        'order_created' => 'Nowe zamówienie :number',
        'order_approved' => 'Zatwierdzono zamówienie :number',
        'order_shipped' => 'Wysłano zamówienie :number',
        'order_cancelled' => 'Anulowano zamówienie :number',
        'po_sent' => 'Wysłano zamówienie zakupu :number',
        'po_received' => 'Przyjęto zamówienie zakupu :number',
        'approval_requested' => 'Wymagane zatwierdzenie: :what',
        'approval_approved' => 'Zatwierdzono: :what',
        'approval_rejected' => 'Odrzucono: :what',
        'return_requested' => 'Zgłoszono zwrot :number',
        'shipment_delivered' => 'Dostarczono zamówienie :number',
        'import_completed' => 'Zakończono import :what',
        'import_failed' => 'Import :what nie powiódł się',
    ],

    'summaries' => [
        'on_hand' => 'Na stanie: :quantity (minimum :minimum).',
        'warehouse_on_hand' => 'Na stanie w :warehouse: :quantity.',
        'adjusted' => 'Stan zmienił się z :before na :after.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'Dla zamówienia :order. Powód: :reason',
        'shipment' => ':carrier, numer przesyłki :tracking',
        'import_completed' => 'Utworzono: :imported, zaktualizowano: :updated.',
        'import_failed' => 'Import został przerwany z powodu błędu. Otwórz Import/Eksport, aby sprawdzić, co się stało.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => 'Na stanie',
        'minimum' => 'Minimum',
        'category' => 'Kategoria',
        'warehouse' => 'Magazyn',
        'location' => 'Lokalizacja',
        'adjustment_type' => 'Typ',
        'reason' => 'Powód',
        'value' => 'Wartość',
        'by' => 'Przez',
        'customer' => 'Klient',
        'total' => 'Suma',
        'units' => 'Jednostki',
        'status' => 'Status',
        'supplier' => 'Dostawca',
        'expected' => 'Oczekiwano',
        'requested_by' => 'Zgłaszający',
        'decided_by' => 'Decyzja',
        'notes' => 'Uwagi',
        'amount' => 'Kwota',
        'reference' => 'Numer referencyjny',
        'order' => 'Zamówienie',
        'refund' => 'Zwrot środków',
        'carrier' => 'Przewoźnik',
        'tracking' => 'Śledzenie',
        'imported' => 'Utworzono',
        'updated' => 'Zaktualizowano',
        'skipped' => 'Pominięto',
        'errors' => 'Błędy',
    ],

    'imports' => [
        'products' => 'produktów',
        'orders' => 'zamówień',
        'users' => 'użytkowników',
        'other' => 'danych',
    ],

    'no_customer' => 'Brak klienta',

    'buttons' => [
        'open' => 'Otwórz w Inventoros',
        'approve' => 'Zatwierdź',
        'reject' => 'Odrzuć',
        'cancel' => 'Anuluj',
        'confirm_title' => 'Zatwierdzić tę prośbę?',
        'confirm_text' => 'Zostanie zatwierdzona jako Twój użytkownik Inventoros, z Twoimi uprawnieniami.',
    ],

    'digest' => [
        'title' => '{1} 1 aktualizacja Inventoros|[2,*] Aktualizacje Inventoros: :count',
        'summary' => '{1} Podsumowanie 1 zdarzenia|[2,*] Podsumowanie zdarzeń: :count',
        'hourly' => 'Podsumowanie co godzinę',
        'daily' => 'Podsumowanie dzienne',
        'more' => 'Pozostałe w dzienniku wysyłek: :count',
    ],

    'test' => [
        'title' => 'Inventoros jest połączony',
        'body' => 'Powiadomienia z :organization będą pojawiać się w tym kanale.',
    ],

    'interactive' => [
        'not_linked' => 'Przed zatwierdzaniem w Slacku powiąż konto Slack ze swoim użytkownikiem Inventoros: :url',
        'decided_approved' => 'Zatwierdzone przez :name w Slacku.',
        'decided_rejected' => 'Odrzucone przez :name w Slacku.',
        'reject_title' => 'Odrzuć prośbę',
        'reason' => 'Dlaczego odrzucasz?',
        'reason_required' => 'Podaj powód.',
    ],

    'link' => [
        'dm' => 'Osoba zalogowana w Inventoros jako :name (:email) poprosiła o powiązanie tego konta Slack z tym użytkownikiem. Zatwierdzenia wykonywane w Slacku będą wtedy dokonywane jako ten użytkownik. Potwierdź tylko, jeśli to Ty.',
        'confirm' => 'Tak, powiąż moje konto',
        'ignore' => 'To nie Ty? Zignoruj tę wiadomość; nic nie zostanie powiązane bez Twojego potwierdzenia. Prośba wygasa po 30 minutach.',
        'done' => 'Twoje konto Slack jest teraz powiązane z :name w Inventoros.',
        'invalid' => 'Ta prośba o powiązanie jest nieprawidłowa lub wygasła. Zacznij od nowa w sekcji Moje konto Slack w Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'Kanał jest wyłączony.',
    ],

    'flash' => [
        'connection_saved' => 'Zapisano połączenie ze Slackiem. Token jest sprawdzany w tle.',
        'connection_deleted' => 'Usunięto połączenie ze Slackiem.',
        'verify_queued' => 'Token jest sprawdzany w tle. Za chwilę odśwież stronę, aby zobaczyć wynik.',
        'channel_saved' => 'Zapisano kanał.',
        'channel_deleted' => 'Usunięto kanał.',
        'test_queued' => 'Wiadomość testowa w kolejce. Wynik pojawi się w dzienniku wysyłek.',
        'rule_saved' => 'Zapisano regułę.',
        'rule_deleted' => 'Usunięto regułę.',
        'resend_queued' => 'Wysyłka ponownie w kolejce.',
        'resent_many' => '{0} Brak nieudanych wysyłek do ponowienia.|{1} 1 nieudana wysyłka ponownie w kolejce.|[2,*] Nieudane wysyłki ponownie w kolejce: :count.',
        'not_dead' => 'Ponownie można wysłać tylko nieudane wysyłki.',
        'link_sent' => 'Sprawdź Slacka: wysłaliśmy Ci wiadomość bezpośrednią. Potwierdź ją tam, aby dokończyć powiązanie.',
        'link_removed' => 'Odłączono konto Slack.',
    ],

    'validation' => [
        'secret_required' => 'Przyciski interaktywne wymagają sekretu podpisywania aplikacji.',
        'webhook_required' => 'Wpisz URL przychodzącego webhooka.',
        'webhook_invalid' => 'Użyj URL przychodzącego webhooka ze Slacka (https://hooks.slack.com/services/...).',
        'bot_required' => 'Wybierz połączenie z tokenem bota.',
        'channel_required' => 'Wpisz ID lub nazwę kanału Slack.',
        'unknown_warehouse' => 'Wybierz magazyny z tej organizacji.',
        'unknown_category' => 'Wybierz kategorie z tej organizacji.',
        'not_interactive' => 'To połączenie nie przyjmuje żądań interaktywnych.',
    ],
];
