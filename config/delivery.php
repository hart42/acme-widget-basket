<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Delivery Thresholds
    |--------------------------------------------------------------------------
    |
    | Define shipping cost rules based on order subtotal (in cents).
    | The calculator will evaluate these rules from top to bottom.
    |
    */

    'rules' => [
        [
            'threshold' => 9000, // $90.00
            'cost' => 0,         // Free shipping
        ],
        [
            'threshold' => 5000, // $50.00
            'cost' => 295,       // $2.95
        ],
        [
            'threshold' => 0,    // Under $50.00
            'cost' => 495,       // $4.95
        ],
    ],
];
