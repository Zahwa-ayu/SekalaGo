<?php

return [
    'greeting' => 'Hola,',
    'open' => 'Abrir en SekalaGo',
    'footer' => 'Puedes gestionar las notificaciones por correo en Configuración de la cuenta.',
    'by_customer' => 'el cliente', 'by_admin' => 'un administrador', 'by_partner' => 'el socio',
    'refund_line' => 'Se reembolsaron :amount.',
    'type_hotel' => 'Hotel', 'type_vehicle' => 'Vehículo',
    'reason_limit' => 'supera el límite de posición', 'reason_budget' => 'supera el presupuesto mensual', 'reason_limit_budget' => 'supera el límite de posición y el presupuesto mensual',

    'booking_confirmed' => ['title' => 'Reserva confirmada: :code', 'body' => ':name (:period) está confirmada. Total :amount.'],
    'booking_expired' => ['title' => 'Reserva vencida: :code', 'body' => 'Tu reserva de :name no se procesó porque venció el plazo. Vuelve a reservar si aún la quieres.'],
    'approval_approved' => ['title' => 'Reserva aprobada: :code', 'body' => 'Finanzas aprobó tu reserva de :name. Ya está confirmada.'],
    'approval_rejected' => ['title' => 'Reserva rechazada: :code', 'body' => 'Finanzas rechazó tu reserva de :name. Nota: :note'],
    'late_fee_recorded' => ['title' => 'Recargo por demora registrado: :code', 'body' => 'El coche :name se devolvió tarde. Un recargo por demora de :amount se paga directamente al proveedor.'],
    'no_show_recorded' => ['title' => 'Llegada no registrada: :code', 'body' => 'El hotel registró que no te presentaste en :name. ¿Crees que es un error? Contacta al hotel o al administrador de SekalaGo.'],

    'new_booking' => ['title' => 'Nueva reserva: :code', 'body' => ':guest reservó :name (:period). Parte del socio :amount.'],
    'extension_done' => ['title' => 'Alquiler extendido: :code', 'body' => 'El alquiler de :name se extendió hasta el :date (adicional :amount).'],
    'payout_created' => ['title' => 'Pago al socio creado: :code', 'body' => 'El administrador está procesando un pago de :amount a :bank.'],
    'payout_paid' => ['title' => 'Fondos transferidos: :code', 'body' => 'El pago de :amount ha sido transferido. El comprobante de transferencia está en la página de Pagos.'],
    'product_approved' => ['title' => ':type aprobado', 'body' => ':name ha sido aprobado y ya está publicado en SekalaGo.'],
    'product_rejected' => ['title' => ':type rechazado', 'body' => ':name fue rechazado. Motivo: :reason'],
    'partner_verified' => ['title' => 'Registro de socio aprobado', 'body' => 'Tu cuenta de socio está verificada. Revisa y firma el MOU para empezar a vender.'],
    'partner_rejected' => ['title' => 'Registro de socio rechazado', 'body' => 'Tu registro fue rechazado. Motivo: :note'],

    'approval_requested' => ['title' => 'Aprobación de viaje: :code', 'body' => ':employee solicitó :name (:period), :amount. Motivo: :reason.'],
    'company_verified' => ['title' => 'Empresa aprobada', 'body' => ':company ha sido aprobada. Inicia sesión para añadir empleados y recargar el saldo.'],
    'company_rejected' => ['title' => 'Registro de empresa rechazado', 'body' => 'El registro de :company fue rechazado. Motivo: :note'],

    'partner_registered' => ['title' => 'Nuevo socio registrado', 'body' => ':company está pendiente de verificación.'],
    'mou_signed' => ['title' => 'MOU firmado', 'body' => ':company firmó el MOU con una comisión del :commission%.'],
    'company_registered' => ['title' => 'Nueva empresa registrada', 'body' => ':company está pendiente de verificación.'],

    'refund_manual' => ['title' => 'Reembolso manual necesario: :code', 'body' => 'El reembolso de :amount (método :method) no puede procesarse automáticamente. Transfiérelo manualmente y regístralo en la página de Pagos.'],
    'payment_orphan' => ['title' => 'Pago recibido para una reserva inactiva', 'body' => 'El pedido :order por :amount fue pagado, pero su reserva venció o fue cancelada. Reembolsa al cliente.'],
    'payment_mismatch' => ['title' => 'Discrepancia en el monto del pago', 'body' => 'El pedido :order se pagó con un monto distinto al de la factura. Revisa el panel de Midtrans.'],

    'topup_requested' => ['title' => 'Solicitud de recarga: :company', 'body' => ':company solicitó una recarga de :amount. Revisa el comprobante de transferencia y el extracto bancario, y luego aprueba o rechaza.'],
    'topup_approved' => ['title' => 'Recarga aprobada: :code', 'body' => 'El saldo de la empresa aumentó en :amount.'],
    'topup_rejected' => ['title' => 'Recarga rechazada: :code', 'body' => 'La solicitud de recarga de :amount fue rechazada. Motivo: :reason'],

    'fee_line' => 'Se retuvo una tarifa de cancelación de :amount.',
    'partner_share_line' => 'Tu parte de la tarifa: :amount (incluida en tus pagos).',
    'booking_cancelled' => ['title' => 'Reserva cancelada: :code', 'body' => 'Tu reserva de :name fue cancelada por :by. :fee :refund'],
    'booking_cancelled_partner' => ['title' => 'Reserva cancelada: :code', 'body' => 'La reserva de :name de :guest fue cancelada (:by). El inventario ha sido liberado. :share'],

    'payment_expiring' => ['title' => 'Paga pronto: :code', 'body' => 'Al plazo de pago de :name le quedan unos :minutes minuto(s). Complétalo ahora para no perder la reserva.'],
    'arrival_tomorrow_hotel' => ['title' => 'Check-in mañana: :code', 'body' => 'Te alojas en :name a partir de mañana. Llegada estimada: :time. Lleva tu documento de identidad original y el e-ticket.'],
    'arrival_tomorrow_car' => ['title' => 'Recogida del coche mañana: :code', 'body' => 'Recoge :name mañana a las :time en :place. Lleva tu documento de identidad original (y el carné de conducir si es sin conductor) y el e-ticket.'],
    'return_soon' => ['title' => 'Devuelve el coche pronto: :code', 'body' => ':name debe devolverse :time. ¿Necesitas más tiempo? Extiende el alquiler desde la página de la reserva antes del plazo.'],
    'return_overdue_customer' => ['title' => 'Coche devuelto con retraso: :code', 'body' => ':name superó su plazo de devolución (:time). Según los términos se aplica un recargo por demora, que se paga directamente al proveedor. Por favor, devuelve el coche ahora.'],
    'return_overdue_partner' => ['title' => 'Coche no devuelto: :code', 'body' => ':name de :guest superó su plazo de devolución (:time). Contacta al arrendatario y revisa la siguiente reserva en Alquileres activos.'],
    'review_prompt' => ['title' => '¿Cómo fue tu experiencia?', 'body' => 'Cuéntanos tu experiencia con :name. Tu reseña ayuda a otros clientes.'],
    'review_received' => ['title' => 'Nueva reseña :rating/5', 'body' => 'Un cliente reseñó :name. Abre la página de Reseñas para leerla y responder.'],
    'review_replied' => ['title' => 'El socio respondió a tu reseña', 'body' => 'El socio de :name respondió a tu reseña.'],
    'issue_reported' => ['title' => 'Nuevo reporte de problema: :code', 'body' => 'Un reporte de la reserva :booking (:name) está pendiente de revisión.'],
    'issue_for_partner' => ['title' => 'Un cliente reportó un problema: :code', 'body' => 'Hay un reporte de la reserva :booking (:name). Abre Reportes de problemas para responder.'],
    'issue_updated' => ['title' => 'Reporte :code actualizado', 'body' => 'El estado de tu reporte ahora es: :status. Abre Mis reportes para ver la respuesta.'],
];