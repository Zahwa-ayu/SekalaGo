<?php

return [
    'greeting' => 'Helo,',
    'open' => 'Buka dalam SekalaGo',
    'footer' => 'Anda boleh mengurus pemberitahuan e-mel dalam Tetapan Akaun.',
    'by_customer' => 'pelanggan', 'by_admin' => 'pentadbir', 'by_partner' => 'rakan kongsi',
    'refund_line' => ':amount telah dibayar balik.',
    'type_hotel' => 'Hotel', 'type_vehicle' => 'Kenderaan',
    'reason_limit' => 'melebihi had jawatan', 'reason_budget' => 'melebihi bajet bulanan', 'reason_limit_budget' => 'melebihi had jawatan dan bajet bulanan',

    'booking_confirmed' => ['title' => 'Tempahan disahkan: :code', 'body' => ':name (:period) telah disahkan. Jumlah :amount.'],
    'booking_expired' => ['title' => 'Tempahan tamat tempoh: :code', 'body' => 'Tempahan anda untuk :name tidak diproses kerana tarikh akhir telah berlalu. Sila tempah semula jika anda masih mahu.'],
    'approval_approved' => ['title' => 'Tempahan diluluskan: :code', 'body' => 'Bahagian Kewangan telah meluluskan tempahan anda untuk :name. Tempahan kini disahkan.'],
    'approval_rejected' => ['title' => 'Tempahan ditolak: :code', 'body' => 'Bahagian Kewangan telah menolak tempahan anda untuk :name. Nota: :note'],
    'late_fee_recorded' => ['title' => 'Caj lewat direkodkan: :code', 'body' => 'Kereta :name dipulangkan lewat. Caj lewat sebanyak :amount dibayar terus kepada vendor.'],
    'no_show_recorded' => ['title' => 'Ketibaan tidak direkodkan: :code', 'body' => 'Hotel merekodkan bahawa anda tidak hadir untuk :name. Rasa ini satu kesilapan? Hubungi hotel atau pentadbir SekalaGo.'],

    'new_booking' => ['title' => 'Tempahan baharu: :code', 'body' => ':guest menempah :name (:period). Bahagian rakan kongsi :amount.'],
    'extension_done' => ['title' => 'Sewaan dilanjutkan: :code', 'body' => 'Sewaan :name telah dilanjutkan hingga :date (tambahan :amount).'],
    'payout_created' => ['title' => 'Bayaran keluar dicipta: :code', 'body' => 'Bayaran keluar sebanyak :amount ke :bank sedang diproses oleh pentadbir.'],
    'payout_paid' => ['title' => 'Dana telah dipindahkan: :code', 'body' => 'Bayaran keluar sebanyak :amount telah dipindahkan. Bukti pemindahan ada di halaman Bayaran Keluar.'],
    'product_approved' => ['title' => ':type diluluskan', 'body' => ':name telah diluluskan dan kini disenaraikan di SekalaGo.'],
    'product_rejected' => ['title' => ':type ditolak', 'body' => ':name telah ditolak. Sebab: :reason'],
    'partner_verified' => ['title' => 'Pendaftaran rakan kongsi diluluskan', 'body' => 'Akaun rakan kongsi anda telah disahkan. Semak dan tandatangani MOU untuk mula menjual.'],
    'partner_rejected' => ['title' => 'Pendaftaran rakan kongsi ditolak', 'body' => 'Pendaftaran anda telah ditolak. Sebab: :note'],

    'approval_requested' => ['title' => 'Kelulusan perjalanan: :code', 'body' => ':employee memohon :name (:period), :amount. Sebab: :reason.'],
    'company_verified' => ['title' => 'Syarikat diluluskan', 'body' => ':company telah diluluskan. Log masuk untuk menambah pekerja dan menambah nilai baki.'],
    'company_rejected' => ['title' => 'Pendaftaran syarikat ditolak', 'body' => 'Pendaftaran :company telah ditolak. Sebab: :note'],

    'partner_registered' => ['title' => 'Rakan kongsi baharu berdaftar', 'body' => ':company sedang menunggu pengesahan.'],
    'mou_signed' => ['title' => 'MOU ditandatangani', 'body' => ':company menandatangani MOU dengan komisen :commission%.'],
    'company_registered' => ['title' => 'Syarikat baharu berdaftar', 'body' => ':company sedang menunggu pengesahan.'],

    'refund_manual' => ['title' => 'Bayaran balik manual diperlukan: :code', 'body' => 'Bayaran balik :amount (kaedah :method) tidak dapat diproses secara automatik. Pindahkan secara manual, kemudian rekodkan di halaman Pembayaran.'],
    'payment_orphan' => ['title' => 'Pembayaran diterima untuk tempahan tidak aktif', 'body' => 'Pesanan :order sebanyak :amount telah dibayar, tetapi tempahannya telah tamat tempoh atau dibatalkan. Bayar balik kepada pelanggan.'],
    'payment_mismatch' => ['title' => 'Jumlah pembayaran tidak sepadan', 'body' => 'Pesanan :order dibayar dengan jumlah yang berbeza daripada bil. Semak papan pemuka Midtrans.'],

    'topup_requested' => ['title' => 'Permohonan tambah nilai: :company', 'body' => ':company memohon tambah nilai sebanyak :amount. Semak bukti pemindahan dan penyata bank, kemudian luluskan atau tolak.'],
    'topup_approved' => ['title' => 'Tambah nilai diluluskan: :code', 'body' => 'Baki syarikat bertambah sebanyak :amount.'],
    'topup_rejected' => ['title' => 'Tambah nilai ditolak: :code', 'body' => 'Permohonan tambah nilai sebanyak :amount telah ditolak. Sebab: :reason'],

    'fee_line' => 'Yuran pembatalan sebanyak :amount telah ditahan.',
    'partner_share_line' => 'Bahagian anda daripada yuran: :amount (termasuk dalam bayaran keluar anda).',
    'booking_cancelled' => ['title' => 'Tempahan dibatalkan: :code', 'body' => 'Tempahan anda untuk :name telah dibatalkan oleh :by. :fee :refund'],
    'booking_cancelled_partner' => ['title' => 'Tempahan dibatalkan: :code', 'body' => 'Tempahan untuk :name oleh :guest telah dibatalkan (:by). Stok telah dilepaskan. :share'],

    'payment_expiring' => ['title' => 'Bayar segera: :code', 'body' => 'Masa pembayaran untuk :name tinggal kira-kira :minutes minit. Selesaikan sekarang supaya tempahan tidak hilang.'],
    'arrival_tomorrow_hotel' => ['title' => 'Daftar masuk esok: :code', 'body' => 'Anda menginap di :name bermula esok. Anggaran ketibaan: :time. Bawa kad pengenalan asal dan e-tiket.'],
    'arrival_tomorrow_car' => ['title' => 'Pengambilan kereta esok: :code', 'body' => 'Ambil :name esok pada :time di :place. Bawa kad pengenalan asal (dan lesen memandu untuk pandu sendiri) serta e-tiket.'],
    'return_soon' => ['title' => 'Pulangkan kereta tidak lama lagi: :code', 'body' => ':name perlu dipulangkan :time. Perlukan masa lebih lama? Lanjutkan sewaan daripada halaman tempahan sebelum tarikh akhir.'],
    'return_overdue_customer' => ['title' => 'Kereta dipulangkan lewat: :code', 'body' => ':name telah melepasi tarikh akhir pemulangan (:time). Caj lewat dikenakan mengikut terma dan dibayar terus kepada vendor. Sila pulangkan kereta sekarang.'],
    'return_overdue_partner' => ['title' => 'Kereta belum dipulangkan: :code', 'body' => ':name untuk :guest telah melepasi tarikh akhir pemulangan (:time). Hubungi penyewa dan semak tempahan seterusnya di bawah Sewaan Aktif.'],
    'review_prompt' => ['title' => 'Bagaimana pengalaman anda?', 'body' => 'Ceritakan pengalaman anda bersama :name. Ulasan anda membantu pelanggan lain.'],
    'review_received' => ['title' => 'Ulasan baharu :rating/5', 'body' => 'Seorang pelanggan telah mengulas :name. Buka halaman Ulasan untuk membaca dan membalas.'],
    'review_replied' => ['title' => 'Rakan kongsi membalas ulasan anda', 'body' => 'Rakan kongsi :name telah membalas ulasan anda.'],
    'issue_reported' => ['title' => 'Laporan masalah baharu: :code', 'body' => 'Laporan untuk tempahan :booking (:name) menunggu semakan.'],
    'issue_for_partner' => ['title' => 'Pelanggan melaporkan masalah: :code', 'body' => 'Terdapat laporan untuk tempahan :booking (:name). Buka Laporan Masalah untuk membalas.'],
    'issue_updated' => ['title' => 'Laporan :code dikemas kini', 'body' => 'Status laporan anda kini: :status. Buka Laporan saya untuk melihat jawapan.'],
];