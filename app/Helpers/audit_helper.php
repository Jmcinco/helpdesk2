<?php

/**
 * Audit Trail Helper Functions
 * 
 * This file contains helper functions for audit trail logging
 */

if (!function_exists('get_real_ip_address')) {
    /**
     * Get the real IP address of the user
     * This function checks for proxies, load balancers, and CloudFlare
     *
     * @return string The real IP address
     */
    function get_real_ip_address(): string
    {
        // Check for shared internet/ISP IP
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        // Check for IPs passing through proxies
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // HTTP_X_FORWARDED_FOR can contain multiple IPs (client, proxy1, proxy2, etc.)
            // The first one is the original client IP
            $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ipList[0]);
        }
        // Check for CloudFlare
        elseif (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        }
        // Check for other proxy headers
        elseif (!empty($_SERVER['HTTP_X_REAL_IP'])) {
            $ip = $_SERVER['HTTP_X_REAL_IP'];
        }
        // Default to REMOTE_ADDR
        else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        }

        // Validate IP address
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            // Convert IPv6 localhost to IPv4 for better readability
            if ($ip === '::1') {
                return '127.0.0.1';
            }
            return $ip;
        }

        return '0.0.0.0';
    }
}

if (!function_exists('log_audit')) {
    /**
     * Quick helper function to log audit trail
     *
     * @param int $userId User ID performing the action
     * @param string $actionType Type of action (PAGE_ACCESS, TICKET_CREATE, etc.)
     * @param string $actionDescription Human-readable description of the action
     * @param array $additionalData Additional data (ticket_id, knowledge_id, old_data, new_data, etc.)
     * @return bool|int Insert ID on success, false on failure
     */
    function log_audit(int $userId, string $actionType, string $actionDescription, array $additionalData = [])
    {
        $auditModel = new \App\Models\AuditTrailModel();
        $ipAddress = get_real_ip_address();
        
        return $auditModel->logAudit($userId, $actionType, $actionDescription, $ipAddress, $additionalData);
    }
}

if (!function_exists('get_user_agent')) {
    /**
     * Get the user agent string
     *
     * @return string User agent string
     */
    function get_user_agent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    }
}

if (!function_exists('get_browser_info')) {
    /**
     * Get simplified browser information from user agent
     *
     * @return string Browser name and version
     */
    function get_browser_info(): string
    {
        $userAgent = get_user_agent();
        
        // Detect browser
        if (preg_match('/MSIE/i', $userAgent) && !preg_match('/Opera/i', $userAgent)) {
            $browser = 'Internet Explorer';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Chrome/i', $userAgent) && !preg_match('/Edge/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Safari/i', $userAgent) && !preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Opera/i', $userAgent) || preg_match('/OPR/i', $userAgent)) {
            $browser = 'Opera';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            $browser = 'Edge';
        } else {
            $browser = 'Unknown';
        }
        
        return $browser;
    }
}

