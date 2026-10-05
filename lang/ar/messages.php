<?php

return [
    'events' => [
        'stock' => [
            'low' => 'مخزون منخفض',
            'warehouse_low' => 'مخزون منخفض في مستودع',
            'variant_low' => 'مخزون منخفض (متغير)',
            'out' => 'نفد المخزون',
            'adjusted' => 'تم تعديل المخزون',
        ],
        'order' => [
            'created' => 'تم إنشاء طلب',
            'approved' => 'تمت الموافقة على الطلب',
            'shipped' => 'تم شحن الطلب',
            'cancelled' => 'تم إلغاء الطلب',
        ],
        'purchase_order' => [
            'sent' => 'تم إرسال أمر الشراء',
            'received' => 'تم استلام أمر الشراء',
        ],
        'approval' => [
            'requested' => 'تم طلب موافقة',
            'decided' => 'تم البت في الموافقة',
        ],
        'return' => [
            'requested' => 'تم طلب إرجاع',
        ],
        'shipment' => [
            'delivered' => 'تم تسليم الشحنة',
        ],
        'import' => [
            'finished' => 'اكتمل الاستيراد',
        ],
    ],

    'titles' => [
        'low_stock' => 'مخزون منخفض: :name',
        'out_of_stock' => 'نفد المخزون: :name',
        'warehouse_low_stock' => 'مخزون منخفض في :warehouse: :name',
        'adjusted' => 'تم تعديل المخزون: :name :quantity',
        'order_created' => 'طلب جديد :number',
        'order_approved' => 'تمت الموافقة على الطلب :number',
        'order_shipped' => 'تم شحن الطلب :number',
        'order_cancelled' => 'تم إلغاء الطلب :number',
        'po_sent' => 'تم إرسال أمر الشراء :number',
        'po_received' => 'تم استلام أمر الشراء :number',
        'approval_requested' => 'مطلوب موافقة: :what',
        'approval_approved' => 'تمت الموافقة: :what',
        'approval_rejected' => 'تم الرفض: :what',
        'return_requested' => 'تم طلب الإرجاع :number',
        'shipment_delivered' => 'تم تسليم الطلب :number',
        'import_completed' => 'اكتمل استيراد :what',
        'import_failed' => 'فشل استيراد :what',
    ],

    'summaries' => [
        'on_hand' => ':quantity متوفرة (الحد الأدنى :minimum).',
        'warehouse_on_hand' => ':quantity متوفرة في :warehouse.',
        'adjusted' => 'تغيرت الكمية المتوفرة من :before إلى :after.',
        'order' => ':customer، :total',
        'purchase_order' => ':supplier، :total',
        'return' => 'للطلب :order. السبب: :reason',
        'shipment' => ':carrier، رقم التتبع :tracking',
        'import_completed' => 'تم إنشاء :imported، وتحديث :updated.',
        'import_failed' => 'توقف الاستيراد بسبب خطأ. افتح الاستيراد/التصدير لمعرفة ما حدث.',
    ],

    'fields' => [
        'sku' => 'رمز SKU',
        'on_hand' => 'المتوفر',
        'minimum' => 'الحد الأدنى',
        'category' => 'الفئة',
        'warehouse' => 'المستودع',
        'location' => 'الموقع',
        'adjustment_type' => 'النوع',
        'reason' => 'السبب',
        'value' => 'القيمة',
        'by' => 'بواسطة',
        'customer' => 'العميل',
        'total' => 'الإجمالي',
        'units' => 'الوحدات',
        'status' => 'الحالة',
        'supplier' => 'المورّد',
        'expected' => 'المتوقع',
        'requested_by' => 'طلبه',
        'decided_by' => 'قرره',
        'notes' => 'ملاحظات',
        'amount' => 'المبلغ',
        'reference' => 'المرجع',
        'order' => 'الطلب',
        'refund' => 'الاسترداد',
        'carrier' => 'شركة الشحن',
        'tracking' => 'التتبع',
        'imported' => 'تم الإنشاء',
        'updated' => 'تم التحديث',
        'skipped' => 'تم التخطي',
        'errors' => 'الأخطاء',
    ],

    'imports' => [
        'products' => 'المنتجات',
        'orders' => 'الطلبات',
        'users' => 'المستخدمين',
        'other' => 'البيانات',
    ],

    'no_customer' => 'بلا عميل',

    'buttons' => [
        'open' => 'فتح في Inventoros',
        'approve' => 'موافقة',
        'reject' => 'رفض',
        'cancel' => 'إلغاء',
        'confirm_title' => 'الموافقة على هذا الطلب؟',
        'confirm_text' => 'ستتم الموافقة باسم مستخدمك في Inventoros وبصلاحياتك.',
    ],

    'digest' => [
        'title' => '{1} تحديث واحد من Inventoros|[2,*] :count تحديثات من Inventoros',
        'summary' => '{1} ملخص لحدث واحد|[2,*] ملخص لـ :count أحداث',
        'hourly' => 'ملخص كل ساعة',
        'daily' => 'ملخص يومي',
        'more' => 'و:count أخرى في سجل التسليم',
    ],

    'test' => [
        'title' => 'تم ربط Inventoros',
        'body' => 'ستظهر إشعارات :organization في هذه القناة.',
    ],

    'interactive' => [
        'not_linked' => 'اربط حسابك في Slack بمستخدمك في Inventoros قبل الموافقة من Slack: :url',
        'decided_approved' => 'وافق عليه :name من Slack.',
        'decided_rejected' => 'رفضه :name من Slack.',
        'reject_title' => 'رفض الطلب',
        'reason' => 'ما سبب الرفض؟',
        'reason_required' => 'أدخل سببًا.',
    ],

    'link' => [
        'dm' => 'طلب شخص سجّل الدخول إلى Inventoros باسم :name (:email) ربط حساب Slack هذا بذلك المستخدم. ستتم الموافقات التي تجريها من Slack باسم ذلك المستخدم. أكّد فقط إذا كان هذا أنت.',
        'confirm' => 'نعم، اربط حسابي',
        'ignore' => 'لست أنت؟ تجاهل هذه الرسالة، فلن يتم ربط أي شيء حتى تؤكد. تنتهي صلاحية الطلب خلال 30 دقيقة.',
        'done' => 'حسابك في Slack مرتبط الآن بـ :name في Inventoros.',
        'invalid' => 'طلب الربط هذا غير صالح أو منتهي الصلاحية. ابدأ من جديد من حسابي في Slack في Inventoros.',
    ],

    'errors' => [
        'channel_disabled' => 'القناة متوقفة.',
    ],

    'flash' => [
        'connection_saved' => 'تم حفظ اتصال Slack. جارٍ فحص الرمز في الخلفية.',
        'connection_deleted' => 'تم حذف اتصال Slack.',
        'verify_queued' => 'جارٍ فحص الرمز في الخلفية. أعد تحميل الصفحة بعد قليل لرؤية النتيجة.',
        'channel_saved' => 'تم حفظ القناة.',
        'channel_deleted' => 'تم حذف القناة.',
        'test_queued' => 'تمت إضافة الرسالة التجريبية إلى قائمة الانتظار. تظهر نتيجتها في سجل التسليم.',
        'rule_saved' => 'تم حفظ القاعدة.',
        'rule_deleted' => 'تم حذف القاعدة.',
        'resend_queued' => 'تمت إعادة التسليم إلى قائمة الانتظار.',
        'resent_many' => '{0} لا توجد عمليات تسليم فاشلة لإعادة إرسالها.|{1} تمت إعادة عملية تسليم فاشلة واحدة إلى قائمة الانتظار.|[2,*] تمت إعادة :count عمليات تسليم فاشلة إلى قائمة الانتظار.',
        'not_dead' => 'يمكن إعادة إرسال عمليات التسليم الفاشلة فقط.',
        'link_sent' => 'تحقق من Slack: أرسلنا إليك رسالة مباشرة. أكّدها هناك لإتمام الربط.',
        'link_removed' => 'تم إلغاء ربط حساب Slack.',
    ],

    'validation' => [
        'secret_required' => 'تتطلب الأزرار التفاعلية سر توقيع التطبيق.',
        'webhook_required' => 'أدخل عنوان URL للويب هوك الوارد.',
        'webhook_invalid' => 'استخدم عنوان URL لويب هوك وارد من Slack (https://hooks.slack.com/services/...).',
        'bot_required' => 'اختر اتصالًا يملك رمز بوت.',
        'channel_required' => 'أدخل معرّف قناة Slack أو اسمها.',
        'unknown_warehouse' => 'اختر مستودعات من هذه المؤسسة.',
        'unknown_category' => 'اختر فئات من هذه المؤسسة.',
        'not_interactive' => 'هذا الاتصال لا يقبل الطلبات التفاعلية.',
    ],
];
