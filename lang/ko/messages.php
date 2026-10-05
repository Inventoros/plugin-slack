<?php

return [
    'events' => [
        'stock' => [
            'low' => '재고 부족',
            'warehouse_low' => '창고 재고 부족',
            'variant_low' => '재고 부족(옵션)',
            'out' => '품절',
            'adjusted' => '재고 조정됨',
        ],
        'order' => [
            'created' => '주문 생성됨',
            'approved' => '주문 승인됨',
            'shipped' => '주문 발송됨',
            'cancelled' => '주문 취소됨',
        ],
        'purchase_order' => [
            'sent' => '구매 주문서 발송됨',
            'received' => '구매 주문서 입고됨',
        ],
        'approval' => [
            'requested' => '승인 요청됨',
            'decided' => '승인 결정됨',
        ],
        'return' => [
            'requested' => '반품 요청됨',
        ],
        'shipment' => [
            'delivered' => '배송 완료',
        ],
        'import' => [
            'finished' => '가져오기 완료',
        ],
    ],

    'titles' => [
        'low_stock' => '재고 부족: :name',
        'out_of_stock' => '품절: :name',
        'warehouse_low_stock' => ':warehouse 재고 부족: :name',
        'adjusted' => '재고 조정됨: :name :quantity',
        'order_created' => '새 주문 :number',
        'order_approved' => '주문 :number 승인됨',
        'order_shipped' => '주문 :number 발송됨',
        'order_cancelled' => '주문 :number 취소됨',
        'po_sent' => '구매 주문서 :number 발송됨',
        'po_received' => '구매 주문서 :number 입고됨',
        'approval_requested' => '승인 필요: :what',
        'approval_approved' => '승인됨: :what',
        'approval_rejected' => '거부됨: :what',
        'return_requested' => '반품 :number 요청됨',
        'shipment_delivered' => '주문 :number 배송 완료',
        'import_completed' => ':what 가져오기 완료',
        'import_failed' => ':what 가져오기 실패',
    ],

    'summaries' => [
        'on_hand' => '보유 수량 :quantity(최소 :minimum).',
        'warehouse_on_hand' => ':warehouse 보유 수량 :quantity.',
        'adjusted' => '보유 수량이 :before에서 :after(으)로 변경되었습니다.',
        'order' => ':customer, :total',
        'purchase_order' => ':supplier, :total',
        'return' => '주문 :order. 사유: :reason',
        'shipment' => ':carrier, 운송장 :tracking',
        'import_completed' => ':imported개 생성, :updated개 업데이트됨.',
        'import_failed' => '오류로 인해 가져오기가 중단되었습니다. 가져오기/내보내기에서 자세한 내용을 확인하세요.',
    ],

    'fields' => [
        'sku' => 'SKU',
        'on_hand' => '보유 수량',
        'minimum' => '최소',
        'category' => '카테고리',
        'warehouse' => '창고',
        'location' => '위치',
        'adjustment_type' => '유형',
        'reason' => '사유',
        'value' => '금액',
        'by' => '처리자',
        'customer' => '고객',
        'total' => '합계',
        'units' => '수량',
        'status' => '상태',
        'supplier' => '공급업체',
        'expected' => '입고 예정',
        'requested_by' => '요청자',
        'decided_by' => '결정자',
        'notes' => '메모',
        'amount' => '금액',
        'reference' => '참조',
        'order' => '주문',
        'refund' => '환불',
        'carrier' => '배송업체',
        'tracking' => '운송장',
        'imported' => '생성됨',
        'updated' => '업데이트됨',
        'skipped' => '건너뜀',
        'errors' => '오류',
    ],

    'imports' => [
        'products' => '제품',
        'orders' => '주문',
        'users' => '사용자',
        'other' => '데이터',
    ],

    'no_customer' => '고객 없음',

    'buttons' => [
        'open' => 'Inventoros에서 열기',
        'approve' => '승인',
        'reject' => '거부',
        'cancel' => '취소',
        'confirm_title' => '이 요청을 승인할까요?',
        'confirm_text' => '본인의 Inventoros 사용자로, 본인의 권한으로 승인됩니다.',
    ],

    'digest' => [
        'title' => '{1} Inventoros 업데이트 1개|[2,*] Inventoros 업데이트 :count개',
        'summary' => '{1} 이벤트 1개 요약|[2,*] 이벤트 :count개 요약',
        'hourly' => '매시간 요약',
        'daily' => '일일 요약',
        'more' => '외 :count개는 전송 기록에 있습니다',
    ],

    'test' => [
        'title' => 'Inventoros가 연결되었습니다',
        'body' => ':organization의 알림이 이 채널에 표시됩니다.',
    ],

    'interactive' => [
        'not_linked' => 'Slack에서 승인하기 전에 Slack 계정을 Inventoros 사용자에 연결하세요: :url',
        'decided_approved' => ':name 님이 Slack에서 승인했습니다.',
        'decided_rejected' => ':name 님이 Slack에서 거부했습니다.',
        'reject_title' => '요청 거부',
        'reason' => '거부 사유는 무엇인가요?',
        'reason_required' => '사유를 입력하세요.',
    ],

    'link' => [
        'dm' => 'Inventoros에 :name(:email)(으)로 로그인한 사용자가 이 Slack 계정을 해당 사용자에 연결하도록 요청했습니다. 연결 후 Slack에서 하는 승인은 해당 사용자로 처리됩니다. 본인인 경우에만 확인하세요.',
        'confirm' => '예, 내 계정을 연결합니다',
        'ignore' => '본인이 아닌가요? 이 메시지를 무시하세요. 확인하기 전까지는 아무것도 연결되지 않습니다. 요청은 30분 후에 만료됩니다.',
        'done' => 'Slack 계정이 이제 Inventoros의 :name에 연결되었습니다.',
        'invalid' => '이 연결 요청은 유효하지 않거나 만료되었습니다. Inventoros의 내 Slack 계정에서 다시 시작하세요.',
    ],

    'errors' => [
        'channel_disabled' => '채널이 꺼져 있습니다.',
    ],

    'flash' => [
        'connection_saved' => 'Slack 연결을 저장했습니다. 백그라운드에서 토큰을 확인하고 있습니다.',
        'connection_deleted' => 'Slack 연결을 삭제했습니다.',
        'verify_queued' => '백그라운드에서 토큰을 확인하고 있습니다. 잠시 후 새로 고침하여 결과를 확인하세요.',
        'channel_saved' => '채널을 저장했습니다.',
        'channel_deleted' => '채널을 삭제했습니다.',
        'test_queued' => '테스트 메시지가 대기열에 추가되었습니다. 결과는 전송 기록에 표시됩니다.',
        'rule_saved' => '규칙을 저장했습니다.',
        'rule_deleted' => '규칙을 삭제했습니다.',
        'resend_queued' => '전송이 다시 대기열에 추가되었습니다.',
        'resent_many' => '{0} 다시 보낼 실패한 전송이 없습니다.|{1} 실패한 전송 1개가 다시 대기열에 추가되었습니다.|[2,*] 실패한 전송 :count개가 다시 대기열에 추가되었습니다.',
        'not_dead' => '실패한 전송만 다시 보낼 수 있습니다.',
        'link_sent' => 'Slack을 확인하세요. 다이렉트 메시지를 보냈습니다. 그곳에서 확인하면 연결이 완료됩니다.',
        'link_removed' => 'Slack 계정 연결을 해제했습니다.',
    ],

    'validation' => [
        'secret_required' => '대화형 버튼에는 앱 서명 시크릿이 필요합니다.',
        'webhook_required' => '수신 웹훅 URL을 입력하세요.',
        'webhook_invalid' => 'Slack의 수신 웹훅 URL(https://hooks.slack.com/services/...)을 사용하세요.',
        'bot_required' => '봇 토큰이 있는 연결을 선택하세요.',
        'channel_required' => 'Slack 채널 ID 또는 이름을 입력하세요.',
        'unknown_warehouse' => '이 조직의 창고를 선택하세요.',
        'unknown_category' => '이 조직의 카테고리를 선택하세요.',
        'not_interactive' => '이 연결은 대화형 요청을 허용하지 않습니다.',
    ],
];
