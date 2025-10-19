<?php

/**
 * global config for rental management system
 *
 * more will move to store base on homeowner config in database
 *
**/

return [
    'contract' => [

    ],
    'billing' => [
        'due_date' => env('RENTAL_BILLING_DUE_DATE', 7), // days
    ],
    'invoice' => [

    ],
    'receipt' => [

    ],
];