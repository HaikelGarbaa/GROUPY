<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/Db.php';
require_once __DIR__ . '/../app/Repositories/PreventeRepo.php';
require_once __DIR__ . '/../app/Repositories/InvoiceRepo.php';
require_once __DIR__ . '/../app/Repositories/NotificationRepo.php';
require_once __DIR__ . '/../app/Repositories/AuditRepo.php';
require_once __DIR__ . '/../app/Services/ClosingService.php';

close_due_preventes();
