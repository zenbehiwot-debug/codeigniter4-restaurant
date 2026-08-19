<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;
use App\Filters\Auth;

class Filters extends BaseConfig
{
    public $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'auth'          => Auth::class,
    ];

    public $globals = [
        'before' => [
            // 'honeypot',
            'csrf', // This runs the security check on all pages
            'invalidchars',
            'secureheaders',
        ],
        'after' => [
            'toolbar',
        ],
    ];

    public $methods = [];
    public $filters = [];

    // ============================================
    // THE FIX: EXCLUDE THE ADD TO CART URL FROM CSRF
    // ============================================
    public function __construct()
    {
        // Tell CodeIgniter to skip the CSRF check ONLY for this specific URL
        $this->globals['before']['csrf']['except'] = [
            'client/add-to-cart', // This is your AJAX endpoint
        ];
    }
}