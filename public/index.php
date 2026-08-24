<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'b2b-supplychain-procure-hub-laravel-procurement-erp-v2026-b60',
    'category' => 'Multi-Vendor B2B Supply Chain & Automated Procurement Portal',
    'tech' => 'PHP 8.3 / Laravel 11 & Blade Enterprise Procurement ERP',
    'source' => 'Codeberg Web Systems (codeberg.org/laravel-blade-core/procurement-erp)',
    'status' => 'OPERATIONAL',
    'timestamp' => time()
]);
