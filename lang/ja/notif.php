<?php

return [
    'greeting' => 'こんにちは、',
    'open' => 'SekalaGoで開く',
    'footer' => 'メール通知はアカウント設定で管理できます。',
    'by_customer' => 'お客様', 'by_admin' => '管理者', 'by_partner' => 'パートナー',
    'refund_line' => ':amountが返金されました。',
    'type_hotel' => 'ホテル', 'type_vehicle' => '車両',
    'reason_limit' => '役職の上限超過', 'reason_budget' => '月次予算の超過', 'reason_limit_budget' => '役職の上限および月次予算の超過',

    'booking_confirmed' => ['title' => '予約確定：:code', 'body' => ':name（:period）の予約が確定しました。合計 :amount。'],
    'booking_expired' => ['title' => '予約期限切れ：:code', 'body' => ':nameのご予約は、期限を過ぎたため処理されませんでした。ご希望の場合は、あらためて予約してください。'],
    'approval_approved' => ['title' => '予約承認：:code', 'body' => '経理部門が:nameのご予約を承認しました。予約が確定しています。'],
    'approval_rejected' => ['title' => '予約却下：:code', 'body' => '経理部門が:nameのご予約を却下しました。備考：:note'],
    'late_fee_recorded' => ['title' => '延滞料金の記録：:code', 'body' => '車両「:name」が返却期限を過ぎて返却されました。延滞料金 :amount は事業者に直接お支払いいただきます。'],
    'no_show_recorded' => ['title' => '到着未確認：:code', 'body' => 'ホテルは、:nameへのご到着が確認できなかった（ノーショー）と記録しました。誤りと思われる場合は、ホテルまたはSekalaGo管理者にお問い合わせください。'],

    'new_booking' => ['title' => '新規予約：:code', 'body' => ':guest様が:name（:period）を予約しました。パートナー取り分 :amount。'],
    'extension_done' => ['title' => 'レンタル延長：:code', 'body' => ':nameのレンタルが:dateまで延長されました（追加 :amount）。'],
    'payout_created' => ['title' => '支払い作成：:code', 'body' => ':amountの支払いを、管理者が:bank宛てに処理中です。'],
    'payout_paid' => ['title' => '送金完了：:code', 'body' => ':amountの支払いが送金されました。送金証明は「支払い」ページで確認できます。'],
    'product_approved' => ['title' => ':typeが承認されました', 'body' => ':nameが承認され、SekalaGoに掲載されました。'],
    'product_rejected' => ['title' => ':typeが却下されました', 'body' => ':nameは却下されました。理由：:reason'],
    'partner_verified' => ['title' => 'パートナー登録が承認されました', 'body' => 'パートナーアカウントが認証されました。MOUを確認して署名し、販売を開始してください。'],
    'partner_rejected' => ['title' => 'パートナー登録が却下されました', 'body' => '登録は却下されました。理由：:note'],

    'approval_requested' => ['title' => '出張承認依頼：:code', 'body' => ':employeeさんが:name（:period）、:amountを申請しました。理由：:reason。'],
    'company_verified' => ['title' => '企業が承認されました', 'body' => ':companyが承認されました。ログインして従業員の追加と残高のチャージを行ってください。'],
    'company_rejected' => ['title' => '企業登録が却下されました', 'body' => ':companyの登録は却下されました。理由：:note'],

    'partner_registered' => ['title' => '新規パートナー登録', 'body' => ':companyが認証待ちです。'],
    'mou_signed' => ['title' => 'MOU署名完了', 'body' => ':companyが手数料:commission%でMOUに署名しました。'],
    'company_registered' => ['title' => '新規企業登録', 'body' => ':companyが認証待ちです。'],

    'refund_manual' => ['title' => '手動返金が必要です：:code', 'body' => ':amountの返金（方法：:method）は自動処理できません。手動で送金し、「支払い」ページに記録してください。'],
    'payment_orphan' => ['title' => '無効な予約に対する入金', 'body' => '注文:order（:amount）の支払いがありましたが、対応する予約は期限切れまたはキャンセル済みです。お客様に返金してください。'],
    'payment_mismatch' => ['title' => '支払い金額の不一致', 'body' => '注文:orderが請求額と異なる金額で支払われました。Midtransのダッシュボードを確認してください。'],

    'topup_requested' => ['title' => 'チャージ申請：:company', 'body' => ':companyが:amountのチャージを申請しました。送金証明と銀行の取引明細を確認のうえ、承認または却下してください。'],
    'topup_approved' => ['title' => 'チャージ承認：:code', 'body' => '企業の残高が:amount増加しました。'],
    'topup_rejected' => ['title' => 'チャージ却下：:code', 'body' => ':amountのチャージ申請は却下されました。理由：:reason'],

    'fee_line' => 'キャンセル料 :amount が差し引かれました。',
    'partner_share_line' => '手数料のうちパートナー取り分：:amount（お支払いに含まれます）。',
    'booking_cancelled' => ['title' => '予約キャンセル：:code', 'body' => ':nameのご予約は:byによりキャンセルされました。:fee :refund'],
    'booking_cancelled_partner' => ['title' => '予約キャンセル：:code', 'body' => ':guest様の:nameの予約がキャンセルされました（:by）。在庫は解放されました。:share'],

    'payment_expiring' => ['title' => 'お支払いはお早めに：:code', 'body' => ':nameのお支払い期限まで、あと約:minutes分です。予約が失効しないよう、今すぐお手続きください。'],
    'arrival_tomorrow_hotel' => ['title' => '明日チェックイン：:code', 'body' => '明日から:nameにご宿泊です。到着予定時刻：:time。身分証明書の原本とeチケットをお持ちください。'],
    'arrival_tomorrow_car' => ['title' => '明日の車両受け取り：:code', 'body' => ':nameを明日:timeに:placeで受け取ってください。身分証明書の原本（セルフドライブの場合は運転免許証も）とeチケットをお持ちください。'],
    'return_soon' => ['title' => 'まもなく車両返却：:code', 'body' => ':nameの返却期限は:timeです。さらに必要な場合は、期限前に予約ページからレンタルを延長してください。'],
    'return_overdue_customer' => ['title' => '車両の返却遅延：:code', 'body' => ':nameは返却期限（:time）を過ぎています。規約に基づき延滞料金が発生し、事業者に直接お支払いいただきます。今すぐ車両を返却してください。'],
    'return_overdue_partner' => ['title' => '車両が未返却です：:code', 'body' => ':guest様の:nameは返却期限（:time）を過ぎています。借主に連絡し、「貸出中」ページで次の予約を確認してください。'],
    'review_prompt' => ['title' => 'ご利用はいかがでしたか？', 'body' => ':nameのご利用体験をお聞かせください。あなたのレビューは他のお客様の参考になります。'],
    'review_received' => ['title' => '新しいレビュー :rating/5', 'body' => 'お客様が:nameをレビューしました。「レビュー」ページで内容を確認し、返信してください。'],
    'review_replied' => ['title' => 'パートナーがレビューに返信しました', 'body' => ':nameのパートナーがあなたのレビューに返信しました。'],
    'issue_reported' => ['title' => '新しい問題報告：:code', 'body' => '予約:booking（:name）に関する報告が確認待ちです。'],
    'issue_for_partner' => ['title' => 'お客様から問題が報告されました：:code', 'body' => '予約:booking（:name）に関する報告があります。「問題報告」ページを開いて対応してください。'],
    'issue_updated' => ['title' => '報告:codeが更新されました', 'body' => '報告のステータスが「:status」になりました。回答は「自分の報告」ページでご確認ください。'],
];