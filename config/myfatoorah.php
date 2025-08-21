<?php

return [
    /**
     * API Token Key (string)
     * Accepted value:
     * Live Token: https://myfatoorah.readme.io/docs/live-token
     * Test Token: https://myfatoorah.readme.io/docs/test-token
     */
    'api_key' => 'p4J3ILwgtKh6DYxOQiQseVjkormNNgRdG6K6l2g0coLJ3vjF9b0fhj1a-bvqTjDILVN1jBhuoVlIqIVzaQqpiOXS3aSpqSrBPiMsxEkGoinJwbLJh4tpvBAils8b01A2eeYSt1IiCRxqQWygQlYDqzjAS_yRAlPcu-l7V9aJmdXFAuAH3EPzTB7AvRT-4JTyrP6YbPIMh2jGWGw9iUuTSUVCU0_ojN2PIkxQsIK0X5aVdsVYsufzYZy3vAde_JV_okkx_FsDvgFc1GzFuIUvUDIuhRWxhQL-I21Izq0wTvMKopX7vEqhx10lRya_thEg2PmcQjHXWr7xI4nm8Lzr992Zoa7WxaLlqwkHQjBzJwkioacVh77kLK5fqVxNf30-HiwcJiAC7UsjQgUw7iY-JPvGp-RImwkpX95lSSx6rMw6cJKDduWhPOoHV1tvWuQxpQpW19_RBjL4wOK-JSXW3YJFGl2mFaLiZlM-BOoHph2t1iQSqHSXQO9aQilCoaD_kVxDv2mNdMdN2To98JXCW1wj66vxbiM2U4JyphteQDwY-kENnH5w8H2ZzIGliUhrTsUQ1N6KfGg9Y0Y9tpJOXZkE_OxdzKqgRxLxpItatoJ_CP7oZhQRNzwwBptpZUOd4xHK3mDBrMHypzL5c3paFDQKhSvvnYht90cEof-x4hWg02mD6mF9VYunOOcHKayZsqvv8g',
    /**
     * Test Mode (boolean)
     * Accepted value: true for the test mode or false for the live mode
     */
    'test_mode' => false,
    /**
     * Country ISO Code (string)
     * Accepted value: KWT, SAU, ARE, QAT, BHR, OMN, JOD, or EGY.
     */
    'country_iso' => 'ARE',
    /**
     * Save card (boolean)
     * Accepted value: true if you want to enable save card options.
     * You should contact your account manager to enable this feature in your MyFatoorah account as well.
     */
    'save_card' => true,
    /**
     * Webhook secret key (string)
     * Enable webhook on your MyFatoorah account setting then paste the secret key here.
     * The webhook link is: https://{example.com}/myfatoorah/webhook
     */
    'webhook_secret_key' => '',
    /**
     * Register Apple Pay (boolean)
     * Set it to true to show the Apple Pay on the checkout page.
     * First, verify your domain with Apple Pay before you set it to true.
     * You can either follow the steps here: https://docs.myfatoorah.com/docs/apple-pay#verify-your-domain-with-apple-pay or contact the MyFatoorah support team (tech@myfatoorah.com).
    */
    'register_apple_pay' => true,

    'merchant_id' => '15160',
];