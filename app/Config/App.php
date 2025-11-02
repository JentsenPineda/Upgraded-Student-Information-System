<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Base Site URL
     * --------------------------------------------------------------------------
     */
    public string $baseURL = 'http://localhost/student_system_ci/public/';

    public array $allowedHostnames = [];

    /**
     * --------------------------------------------------------------------------
     * Index File
     * --------------------------------------------------------------------------
     */
    public string $indexPage = 'index.php';

    /**
     * --------------------------------------------------------------------------
     * URI PROTOCOL
     * --------------------------------------------------------------------------
     */
    public string $uriProtocol = 'REQUEST_URI';

    public string $permittedURIChars = 'a-z 0-9~%.:_\-';

    /**
     * --------------------------------------------------------------------------
     * Default Locale
     * --------------------------------------------------------------------------
     */
    public string $defaultLocale = 'en';
    public bool $negotiateLocale = false;
    public array $supportedLocales = ['en'];

    /**
     * --------------------------------------------------------------------------
     * Application Timezone
     * --------------------------------------------------------------------------
     */
    public string $appTimezone = 'Asia/Manila';

    /**
     * --------------------------------------------------------------------------
     * Default Character Set
     * --------------------------------------------------------------------------
     */
    public string $charset = 'UTF-8';

    /**
     * --------------------------------------------------------------------------
     * Force HTTPS
     * --------------------------------------------------------------------------
     */
    public bool $forceGlobalSecureRequests = false;

    public array $proxyIPs = [];

    /**
     * --------------------------------------------------------------------------
     * SESSION CONFIGURATION (🔥 important)
     * --------------------------------------------------------------------------
     */
    public string $sessionDriver = 'CodeIgniter\Session\Handlers\FileHandler';

    // Store session files inside writable/session/
    public string $sessionSavePath = WRITEPATH . 'session';

    // Session cookie name
    public string $sessionCookieName = 'ci_session';

    // Cookie lifetime (0 = until browser close)
    public int $sessionExpiration = 7200;

    // Regenerate session ID automatically
    public bool $sessionRegenerateDestroy = false;

    // Match IP and User Agent for extra security
    public bool $sessionMatchIP = false;
    public bool $sessionMatchUserAgent = true;

    /**
     * --------------------------------------------------------------------------
     * Content Security Policy
     * --------------------------------------------------------------------------
     */
    public bool $CSPEnabled = false;
}
