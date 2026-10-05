<?php

return [
    'events' => [
        'stock' => [
            'low' => 'Low stock',
            'warehouse_low' => 'Low stock in a warehouse',
            'variant_low' => 'Low stock (variant)',
            'out' => 'Out of stock',
            'adjusted' => 'Stock adjusted',
        ],
        'order' => [
            'created' => 'Order created',
            'approved' => 'Order approved',
            'shipped' => 'Order shipped',
            'cancelled' => 'Order cancelled',
        ],
        'purchase_order' => [
            'sent' => 'Purchase order sent',
            'received' => 'Purchase order received',
        ],
        'approval' => [
            'requested' => 'Approval requested',
            'decided' => 'Approval decided',
        ],
        'return' => [
            'requested' => 'Return requested',
        ],
        'shipment' => [
            'delivered' => 'Shipment delivered',
        ],
        'import' => [
            'finished' => 'Import finished',
        ],
    ],

    'titles' => [
        'low_stock' => 'Low stock: :name',
        'out_of_stock' => 'Out of stock: :name',
        'warehouse_low_stock' => 'Low stock in :warehouse: :name',
        'adjusted' => 'Stock adjusted: :name :quantity',
        'order_created' => 'New order :number',
        'order_approved' => 'Order :number approved',
        'order_shipped' => 'Order :number shipped',
        'order_cancelled' => 'Order :number cancelled',
        'po_sent' => 'Purchase order :number sent',
        'po_received' => 'Purchase order :number received',
        'approval_requested' => 'Approval needed: :what',
        'approval_approved' => 'Approved: :what',
        'approval_rejected' => 'Rejected: :what',
        'return_requested' => 'Return :number requested',
        'shipment_delivered' => 'Order :number delivered',
        'import_completed' => ':what import finished',
        'import_failed' => ':what import failed',
    ],

    'summaries' => [
        'on_hand' => ':quantity on hand (minimum :minimum).',
        'warehouse_on_hand' => ':quantity on hand in :warehouse.',
        'adjusted' => 'On hand went from :before to :after.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => 'For order :order. Reason: :reason',
        'shipment' => ':carrier, tracking :tracking',
        'import_completed' => ':imported created, :updated updated.',
        'import_failed' => 'The import stopped with an error. Open Import/Export to see what happened.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => 'On hand',
        'minimum' => 'Minimum',
        'category' => 'Category',
        'warehouse' => 'Warehouse',
        'location' => 'Location',
        'adjustment_type' => 'Type',
        'reason' => 'Reason',
        'value' => 'Value',
        'by' => 'By',
        'customer' => 'Customer',
        'total' => 'Total',
        'units' => 'Units',
        'status' => 'Status',
        'supplier' => 'Supplier',
        'expected' => 'Expected',
        'requested_by' => 'Requested by',
        'decided_by' => 'Decided by',
        'notes' => 'Notes',
        'amount' => 'Amount',
        'reference' => 'Reference',
        'order' => 'Order',
        'refund' => 'Refund',
        'carrier' => 'Carrier',
        'tracking' => 'Tracking',
        'imported' => 'Created',
        'updated' => 'Updated',
        'skipped' => 'Skipped',
        'errors' => 'Errors',
    ],

    'imports' => [
        'products' => 'Product',
        'orders' => 'Order',
        'users' => 'User',
        'other' => 'Data',
    ],

    'no_customer' => 'No customer',

    'buttons' => [
        'open' => 'Open in Inventoros',
        'approve' => 'Approve',
        'reject' => 'Reject',
        'cancel' => 'Cancel',
        'confirm_title' => 'Approve this request?',
        'confirm_text' => 'It is approved as your Inventoros user, with your permissions.',
    ],

    'digest' => [
        'title' => '{1} 1 Inventoros update|[2,*] :count Inventoros updates',
        'summary' => '{1} Digest of 1 event|[2,*] Digest of :count events',
        'hourly' => 'Hourly digest',
        'daily' => 'Daily digest',
        'more' => 'And :count more in the delivery log',
    ],

    'test' => [
        'title' => 'Inventoros is connected',
        'body' => 'Notifications from :organization will appear in this channel.',
    ],

    'interactive' => [
        'not_linked' => 'Link your Slack account to your Inventoros user before approving from Slack: :url',
        'decided_approved' => 'Approved by :name from Slack.',
        'decided_rejected' => 'Rejected by :name from Slack.',
        'reject_title' => 'Reject request',
        'reason' => 'Why is it rejected?',
        'reason_required' => 'Enter a reason.',
    ],

    'link' => [
        'dm' => 'Someone signed in to Inventoros as :name (:email) asked to link this Slack account to that user. Approvals you make from Slack will then be made as that user. Confirm only if this is you.',
        'confirm' => 'Yes, link my account',
        'ignore' => 'Not you? Ignore this message; nothing is linked until you confirm. The request expires in 30 minutes.',
        'done' => 'Your Slack account is now linked to :name in Inventoros.',
        'invalid' => 'This link request is invalid or has expired. Start again from My Slack account in Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'The channel is turned off.',
    ],

    'flash' => [
        'connection_saved' => 'Slack connection saved. Checking the token in the background.',
        'connection_deleted' => 'Slack connection deleted.',
        'verify_queued' => 'Checking the token in the background. Reload in a moment to see the result.',
        'channel_saved' => 'Channel saved.',
        'channel_deleted' => 'Channel deleted.',
        'test_queued' => 'Test message queued. Its result appears in the delivery log.',
        'rule_saved' => 'Rule saved.',
        'rule_deleted' => 'Rule deleted.',
        'resend_queued' => 'Delivery queued again.',
        'resent_many' => '{0} No failed deliveries to resend.|{1} 1 failed delivery queued again.|[2,*] :count failed deliveries queued again.',
        'not_dead' => 'Only failed deliveries can be resent.',
        'link_sent' => 'Check Slack: we sent you a direct message. Confirm it there to finish linking.',
        'link_removed' => 'Slack account unlinked.',
    ],

    'validation' => [
        'secret_required' => 'Interactive buttons need the app signing secret.',
        'webhook_required' => 'Enter the incoming webhook URL.',
        'webhook_invalid' => 'Use an incoming webhook URL from Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'Choose a connection with a bot token.',
        'channel_required' => 'Enter the Slack channel ID or name.',
        'unknown_warehouse' => 'Choose warehouses from this organization.',
        'unknown_category' => 'Choose categories from this organization.',
        'not_interactive' => 'This connection does not accept interactive requests.',
    ],
];
