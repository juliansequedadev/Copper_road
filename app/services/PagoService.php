<?php

class PagoService {

    public function procesar($monto, $token){
        // Aquí iría Stripe / Wompi / MercadoPago
        // Simulación de respuesta exitosa

        return [
            'status' => 'success',
            'transaccion_id' => uniqid('PAY_'),
            'monto' => $monto
        ];
    }
}
