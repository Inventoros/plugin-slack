<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Stock faible',
            'warehouse_low' => 'Stock faible dans un entrepôt',
            'variant_low' => 'Stock faible (variante)',
            'out' => 'Rupture de stock',
            'adjusted' => 'Stock ajusté',
        ],
        'order' => [
            'created' => 'Commande créée',
            'approved' => 'Commande approuvée',
            'shipped' => 'Commande expédiée',
            'cancelled' => 'Commande annulée',
        ],
        'purchase_order' => [
            'sent' => 'Bon de commande envoyé',
            'received' => 'Bon de commande reçu',
        ],
        'approval' => [
            'requested' => 'Approbation demandée',
            'decided' => 'Approbation tranchée',
        ],
        'return' => [
            'requested' => 'Retour demandé',
        ],
        'shipment' => [
            'delivered' => 'Envoi livré',
        ],
        'import' => [
            'finished' => 'Importation terminée',
        ],
    ],

    'titles' => [
        'low_stock' => 'Stock faible : :name',
        'out_of_stock' => 'Rupture de stock : :name',
        'warehouse_low_stock' => 'Stock faible dans :warehouse : :name',
        'adjusted' => 'Stock ajusté : :name :quantity',
        'order_created' => 'Nouvelle commande :number',
        'order_approved' => 'Commande :number approuvée',
        'order_shipped' => 'Commande :number expédiée',
        'order_cancelled' => 'Commande :number annulée',
        'po_sent' => 'Bon de commande :number envoyé',
        'po_received' => 'Bon de commande :number reçu',
        'approval_requested' => 'Approbation requise : :what',
        'approval_approved' => 'Approuvé : :what',
        'approval_rejected' => 'Refusé : :what',
        'return_requested' => 'Retour :number demandé',
        'shipment_delivered' => 'Commande :number livrée',
        'import_completed' => 'Importation :what terminée',
        'import_failed' => 'Échec de l\'importation :what',
    ],

    'summaries' => [
        'on_hand' => ':quantity en stock (minimum :minimum).',
        'warehouse_on_hand' => ':quantity en stock dans :warehouse.',
        'adjusted' => 'Le stock est passé de :before à :after.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'Pour la commande :order. Motif : :reason',
        'shipment' => ':carrier, suivi :tracking',
        'import_completed' => ':imported créés, :updated mis à jour.',
        'import_failed' => 'L\'importation s\'est arrêtée sur une erreur. Ouvrez Import/Export pour voir ce qui s\'est passé.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => 'En stock',
        'minimum' => 'Minimum',
        'category' => 'Catégorie',
        'warehouse' => 'Entrepôt',
        'location' => 'Emplacement',
        'adjustment_type' => 'Type',
        'reason' => 'Motif',
        'value' => 'Valeur',
        'by' => 'Par',
        'customer' => 'Client',
        'total' => 'Total',
        'units' => 'Unités',
        'status' => 'Statut',
        'supplier' => 'Fournisseur',
        'expected' => 'Prévu',
        'requested_by' => 'Demandé par',
        'decided_by' => 'Décidé par',
        'notes' => 'Notes',
        'amount' => 'Montant',
        'reference' => 'Référence',
        'order' => 'Commande',
        'refund' => 'Remboursement',
        'carrier' => 'Transporteur',
        'tracking' => 'Suivi',
        'imported' => 'Créés',
        'updated' => 'Mis à jour',
        'skipped' => 'Ignorés',
        'errors' => 'Erreurs',
    ],

    'imports' => [
        'products' => 'des produits',
        'orders' => 'des commandes',
        'users' => 'des utilisateurs',
        'other' => 'des données',
    ],

    'no_customer' => 'Aucun client',

    'buttons' => [
        'open' => 'Ouvrir dans Inventoros',
        'approve' => 'Approuver',
        'reject' => 'Refuser',
        'cancel' => 'Annuler',
        'confirm_title' => 'Approuver cette demande ?',
        'confirm_text' => 'Elle sera approuvée en tant que votre utilisateur Inventoros, avec vos permissions.',
    ],

    'digest' => [
        'title' => '{1} 1 mise à jour Inventoros|[2,*] :count mises à jour Inventoros',
        'summary' => '{1} Résumé de 1 événement|[2,*] Résumé de :count événements',
        'hourly' => 'Résumé horaire',
        'daily' => 'Résumé quotidien',
        'more' => 'Et :count de plus dans le journal d\'envoi',
    ],

    'test' => [
        'title' => 'Inventoros est connecté',
        'body' => 'Les notifications de :organization apparaîtront dans ce canal.',
    ],

    'interactive' => [
        'not_linked' => 'Associez votre compte Slack à votre utilisateur Inventoros avant d\'approuver depuis Slack : :url',
        'decided_approved' => 'Approuvé par :name depuis Slack.',
        'decided_rejected' => 'Refusé par :name depuis Slack.',
        'reject_title' => 'Refuser la demande',
        'reason' => 'Pourquoi est-elle refusée ?',
        'reason_required' => 'Saisissez un motif.',
    ],

    'link' => [
        'dm' => 'Une personne connectée à Inventoros en tant que :name (:email) a demandé à associer ce compte Slack à cet utilisateur. Les approbations que vous donnerez depuis Slack seront alors faites en tant que cet utilisateur. Ne confirmez que s\'il s\'agit bien de vous.',
        'confirm' => 'Oui, associer mon compte',
        'ignore' => 'Ce n\'est pas vous ? Ignorez ce message ; rien n\'est associé tant que vous ne confirmez pas. La demande expire dans 30 minutes.',
        'done' => 'Votre compte Slack est désormais associé à :name dans Inventoros.',
        'invalid' => 'Cette demande d\'association est invalide ou a expiré. Recommencez depuis Mon compte Slack dans Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'Le canal est désactivé.',
    ],

    'flash' => [
        'connection_saved' => 'Connexion Slack enregistrée. Vérification du jeton en arrière-plan.',
        'connection_deleted' => 'Connexion Slack supprimée.',
        'verify_queued' => 'Vérification du jeton en arrière-plan. Rechargez la page dans un instant pour voir le résultat.',
        'channel_saved' => 'Canal enregistré.',
        'channel_deleted' => 'Canal supprimé.',
        'test_queued' => 'Message de test mis en file d\'attente. Son résultat apparaîtra dans le journal d\'envoi.',
        'rule_saved' => 'Règle enregistrée.',
        'rule_deleted' => 'Règle supprimée.',
        'resend_queued' => 'Envoi remis en file d\'attente.',
        'resent_many' => '{0} Aucun envoi en échec à renvoyer.|{1} 1 envoi en échec remis en file d\'attente.|[2,*] :count envois en échec remis en file d\'attente.',
        'not_dead' => 'Seuls les envois en échec peuvent être renvoyés.',
        'link_sent' => 'Consultez Slack : nous vous avons envoyé un message direct. Confirmez-le pour terminer l\'association.',
        'link_removed' => 'Compte Slack dissocié.',
    ],

    'validation' => [
        'secret_required' => 'Les boutons interactifs nécessitent le secret de signature de l\'application.',
        'webhook_required' => 'Saisissez l\'URL du webhook entrant.',
        'webhook_invalid' => 'Utilisez une URL de webhook entrant Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'Choisissez une connexion avec un jeton de bot.',
        'channel_required' => 'Saisissez l\'ID ou le nom du canal Slack.',
        'unknown_warehouse' => 'Choisissez des entrepôts de cette organisation.',
        'unknown_category' => 'Choisissez des catégories de cette organisation.',
        'not_interactive' => 'Cette connexion n\'accepte pas les requêtes interactives.',
    ],
];
