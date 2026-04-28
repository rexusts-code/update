<?php
/**
 * Shield - Web Application Firewall & Anti-DDoS
 * Designed to protect the website from common attacks and DDoS.
 */

if (defined('SHIELD_PROTECTION')) {
    return;
}
define('SHIELD_PROTECTION', true);

class Shield {
    private $storageDir;
    private $logFile;
    private $rateLimit = 100; // max requests
    private $timeWindow = 60; // in seconds
    private $whitelist = ['127.0.0.1', '192.168.88.250'];

    public function __construct() {
        $baseDir = dirname(__DIR__);
        $this->storageDir = $baseDir . '/storage/framework/shield';
        $this->logFile = $baseDir . '/storage/logs/shield.log';

        if (!is_dir($this->storageDir)) {
            @mkdir($this->storageDir, 0755, true);
        }
    }

    public function protect() {
        $ip = $this->getClientIp();

        // 1. Anti-DDoS (Rate Limiting)
        if ($this->isRateLimited($ip)) {
            @file_put_contents($this->storageDir . '/ddos_detected.flag', time());
            if (!in_array($ip, $this->whitelist)) {
                $this->blockDDoS($ip);
            }
        }

        // 2. WAF (Request Inspection)
        if ($this->isAttack()) {
            @file_put_contents($this->storageDir . '/ddos_detected.flag', time());
            if (!in_array($ip, $this->whitelist)) {
                $this->blockAttack($ip);
            }
        }
    }

    private function getClientIp() {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP)) {
                        return $ip;
                    }
                }
            }
        }
        return '0.0.0.0';
    }

    private function isRateLimited($ip) {
        $ipHash = md5($ip);
        $file = $this->storageDir . '/' . $ipHash . '.json';

        $now = time();
        $requests = [];

        if (file_exists($file)) {
            $content = @file_get_contents($file);
            $requests = json_decode($content, true) ?: [];
        }

        // Filter out old requests
        $requests = array_filter($requests, function($timestamp) use ($now) {
            return ($now - $timestamp) < $this->timeWindow;
        });

        $requests[] = $now;

        // Save back
        @file_put_contents($file, json_encode(array_values($requests)));

        return count($requests) > $this->rateLimit;
    }

    private function isAttack() {
        $patterns = [
            // SQL Injection
            'sqli' => '/(union\s+select|select\s+.*\s+from|insert\s+into|update\s+.*\s+set|delete\s+from|drop\s+table|benchmark\s*\(|sleep\s*\(|information_schema|0x[0-9a-f]+)/i',
            // XSS
            'xss' => '/(<script|javascript:|onmouseover|onerror|onload|alert\s*\(|document\.cookie|eval\s*\(|base64_decode)/i',
            // Path Traversal
            'traversal' => '/(\.\.\/|\.\.\\\\)/',
            // Remote Code Execution
            'rce' => '/(exec\s*\(|system\s*\(|passthru\s*\(|shell_exec\s*\(|popen\s*\(|proc_open\s*\(|pcntl_exec\s*\()/i'
        ];

        $inputs = [
            'GET' => $_GET,
            'POST' => $_POST,
            'COOKIE' => $_COOKIE,
            'URI' => $_SERVER['REQUEST_URI'] ?? ''
        ];

        foreach ($inputs as $type => $data) {
            if (is_array($data)) {
                foreach ($data as $key => $value) {
                    if ($this->checkPayload($value, $patterns)) {
                        return true;
                    }
                }
            } else {
                if ($this->checkPayload($data, $patterns)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function checkPayload($value, $patterns) {
        if (is_array($value)) {
            foreach ($value as $v) {
                if ($this->checkPayload($v, $patterns)) {
                    return true;
                }
            }
        } else {
            foreach ($patterns as $name => $pattern) {
                if (preg_match($pattern, (string)$value)) {
                    $this->logEvent("Attack detected ($name) in payload: " . substr($value, 0, 100));
                    return true;
                }
            }
        }
        return false;
    }

    private function blockDDoS($ip) {
        $this->logEvent("DDoS blocked for IP: $ip");
        @file_put_contents($this->storageDir . '/ddos_detected.flag', time());
        header('HTTP/1.1 429 Too Many Requests');
        header('Retry-After: 60');
        $this->renderBlockPage($ip, 'tolong resttart server anda');
        exit;
    }

    private function blockAttack($ip) {
        $this->logEvent("Attack blocked for IP: $ip");
        header('HTTP/1.1 403 Forbidden');
        $this->renderBlockPage($ip, 'Aktivitas mencurigakan terdeteksi.');
        exit;
    }

    private function renderBlockPage($ip, $message) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Security Check - Access Denied</title>
            <style>
                body {
                    background-color: #0f172a;
                    color: #f1f5f9;
                    font-family: 'Inter', system-ui, -apple-system, sans-serif;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 100vh;
                    margin: 0;
                }
                .container {
                    text-align: center;
                    padding: 2.5rem;
                    background-color: #1e293b;
                    border-radius: 1rem;
                    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                    border: 1px solid #ef4444;
                    max-width: 400px;
                    width: 90%;
                }
                .icon {
                    font-size: 3rem;
                    margin-bottom: 1rem;
                }
                h1 {
                    color: #ef4444;
                    font-size: 1.5rem;
                    margin-bottom: 0.5rem;
                    font-weight: 700;
                }
                p {
                    color: #94a3b8;
                    line-height: 1.6;
                    margin-bottom: 1.5rem;
                }
                .ip-box {
                    font-family: monospace;
                    background-color: #0f172a;
                    padding: 0.5rem;
                    border-radius: 0.5rem;
                    color: #38bdf8;
                    font-size: 0.9rem;
                    border: 1px solid #334155;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="icon">🛡️</div>
                <h1>Akses Ditolak</h1>
                <p><?php echo htmlspecialchars($message); ?></p>
                <div class="ip-box">IP Anda: <?php echo htmlspecialchars($ip); ?></div>
            </div>
        </body>
        </html>
        <?php
    }

    private function logEvent($message) {
        $date = date('Y-m-d H:i:s');
        $ip = $this->getClientIp();
        $logMessage = "[$date] [IP: $ip] $message" . PHP_EOL;
        @file_put_contents($this->logFile, $logMessage, FILE_APPEND);
    }
}

$shield = new Shield();
$shield->protect();
