<?php

return [
    'greeting' => '안녕하세요,',
    'open' => 'SekalaGo에서 열기',
    'footer' => '이메일 알림은 계정 설정에서 관리할 수 있습니다.',
    'by_customer' => '고객', 'by_admin' => '관리자', 'by_partner' => '파트너',
    'refund_line' => ':amount 환불이 완료되었습니다.',
    'type_hotel' => '호텔', 'type_vehicle' => '차량',
    'reason_limit' => '직급 한도 초과', 'reason_budget' => '월 예산 초과', 'reason_limit_budget' => '직급 한도 및 월 예산 초과',

    'booking_confirmed' => ['title' => '예약 확정: :code', 'body' => ':name (:period) 예약이 확정되었습니다. 총액 :amount.'],
    'booking_expired' => ['title' => '예약 만료: :code', 'body' => ':name 예약이 기한 초과로 처리되지 않았습니다. 계속 원하시면 다시 예약해 주세요.'],
    'approval_approved' => ['title' => '예약 승인: :code', 'body' => '재무팀이 :name 예약을 승인했습니다. 이제 예약이 확정되었습니다.'],
    'approval_rejected' => ['title' => '예약 거절: :code', 'body' => '재무팀이 :name 예약을 거절했습니다. 메모: :note'],
    'late_fee_recorded' => ['title' => '연체료 기록: :code', 'body' => '차량 :name 반납이 지연되었습니다. 연체료(:amount)는 업체에 직접 지불합니다.'],
    'no_show_recorded' => ['title' => '도착 미확인: :code', 'body' => '호텔에서 :name 투숙에 도착하지 않은 것(노쇼)으로 기록했습니다. 착오라고 생각되시면 호텔 또는 SekalaGo 관리자에게 문의하세요.'],

    'new_booking' => ['title' => '새 예약: :code', 'body' => ':guest 님이 :name (:period) 예약을 했습니다. 파트너 정산액 :amount.'],
    'extension_done' => ['title' => '대여 연장: :code', 'body' => ':name 대여가 :date까지 연장되었습니다 (추가 :amount).'],
    'payout_created' => ['title' => '정산 생성: :code', 'body' => '관리자가 :bank 계좌로 :amount 정산을 처리 중입니다.'],
    'payout_paid' => ['title' => '이체 완료: :code', 'body' => ':amount 정산금이 이체되었습니다. 이체 증빙은 정산 페이지에서 확인할 수 있습니다.'],
    'product_approved' => ['title' => ':type 승인', 'body' => ':name 등록이 승인되어 SekalaGo에 게시되었습니다.'],
    'product_rejected' => ['title' => ':type 거절', 'body' => ':name 등록이 거절되었습니다. 사유: :reason'],
    'partner_verified' => ['title' => '파트너 가입 승인', 'body' => '파트너 계정이 인증되었습니다. MOU를 검토하고 서명하여 판매를 시작하세요.'],
    'partner_rejected' => ['title' => '파트너 가입 거절', 'body' => '가입이 거절되었습니다. 사유: :note'],

    'approval_requested' => ['title' => '출장 승인 요청: :code', 'body' => ':employee 님이 :name (:period), :amount 예약을 요청했습니다. 사유: :reason.'],
    'company_verified' => ['title' => '회사 승인', 'body' => ':company 승인이 완료되었습니다. 로그인하여 직원을 추가하고 잔액을 충전하세요.'],
    'company_rejected' => ['title' => '회사 가입 거절', 'body' => ':company 가입이 거절되었습니다. 사유: :note'],

    'partner_registered' => ['title' => '신규 파트너 가입', 'body' => ':company 파트너가 인증 대기 중입니다.'],
    'mou_signed' => ['title' => 'MOU 서명 완료', 'body' => ':company 파트너가 수수료 :commission%로 MOU에 서명했습니다.'],
    'company_registered' => ['title' => '신규 회사 가입', 'body' => ':company 회사가 인증 대기 중입니다.'],

    'refund_manual' => ['title' => '수동 환불 필요: :code', 'body' => ':amount 환불(방법: :method)은 자동으로 처리할 수 없습니다. 수동으로 이체한 후 결제 페이지에 기록하세요.'],
    'payment_orphan' => ['title' => '비활성 예약에 대한 결제 수신', 'body' => '주문 :order(:amount) 결제가 완료되었지만 해당 예약이 만료되었거나 취소되었습니다. 고객에게 환불하세요.'],
    'payment_mismatch' => ['title' => '결제 금액 불일치', 'body' => '주문 :order 결제 금액이 청구 금액과 다릅니다. Midtrans 대시보드를 확인하세요.'],

    'topup_requested' => ['title' => '충전 요청: :company', 'body' => ':company 회사가 :amount 충전을 요청했습니다. 이체 증빙과 은행 거래 내역을 확인한 후 승인 또는 거절하세요.'],
    'topup_approved' => ['title' => '충전 승인: :code', 'body' => '회사 잔액이 :amount 증가했습니다.'],
    'topup_rejected' => ['title' => '충전 거절: :code', 'body' => ':amount 충전 요청이 거절되었습니다. 사유: :reason'],

    'fee_line' => ':amount 취소 수수료가 차감되었습니다.',
    'partner_share_line' => '수수료 중 파트너 몫: :amount (정산에 포함됩니다).',
    'booking_cancelled' => ['title' => '예약 취소: :code', 'body' => ':name 예약이 :by에 의해 취소되었습니다. :fee :refund'],
    'booking_cancelled_partner' => ['title' => '예약 취소: :code', 'body' => ':guest 님의 :name 예약이 취소되었습니다 (:by). 재고가 반환되었습니다. :share'],

    'payment_expiring' => ['title' => '결제 임박: :code', 'body' => ':name 결제 시간이 약 :minutes분 남았습니다. 예약이 취소되지 않도록 지금 결제를 완료하세요.'],
    'arrival_tomorrow_hotel' => ['title' => '내일 체크인: :code', 'body' => '내일부터 :name에 투숙합니다. 예상 도착 시간: :time. 신분증 원본과 e-티켓을 지참하세요.'],
    'arrival_tomorrow_car' => ['title' => '내일 차량 인수: :code', 'body' => ':name 차량을 내일 :time에 :place에서 인수하세요. 신분증 원본(셀프 드라이브의 경우 운전면허증도)과 e-티켓을 지참하세요.'],
    'return_soon' => ['title' => '곧 차량 반납: :code', 'body' => ':name 반납 기한은 :time입니다. 더 오래 필요하시면 기한 전에 예약 페이지에서 대여를 연장하세요.'],
    'return_overdue_customer' => ['title' => '차량 반납 지연: :code', 'body' => ':name 반납 기한(:time)이 지났습니다. 약관에 따라 연체료가 부과되며 업체에 직접 지불합니다. 지금 바로 차량을 반납해 주세요.'],
    'return_overdue_partner' => ['title' => '차량 미반납: :code', 'body' => ':guest 님의 :name 반납 기한(:time)이 지났습니다. 임차인에게 연락하고 진행 중인 대여 메뉴에서 다음 예약을 확인하세요.'],
    'review_prompt' => ['title' => '이용 경험은 어떠셨나요?', 'body' => ':name 이용 경험을 들려주세요. 고객님의 리뷰는 다른 고객에게 도움이 됩니다.'],
    'review_received' => ['title' => '새 리뷰 :rating/5', 'body' => '고객이 :name 리뷰를 남겼습니다. 리뷰 페이지에서 확인하고 답글을 남기세요.'],
    'review_replied' => ['title' => '파트너가 리뷰에 답글을 남겼습니다', 'body' => ':name 파트너가 고객님의 리뷰에 답글을 남겼습니다.'],
    'issue_reported' => ['title' => '새 문제 신고: :code', 'body' => '예약 :booking (:name) 관련 신고가 검토 대기 중입니다.'],
    'issue_for_partner' => ['title' => '고객이 문제를 신고했습니다: :code', 'body' => '예약 :booking (:name) 관련 신고가 있습니다. 문제 신고 페이지에서 답변하세요.'],
    'issue_updated' => ['title' => '신고 :code 업데이트', 'body' => '신고 상태가 :status입니다. 답변은 내 신고 페이지에서 확인하세요.'],
];