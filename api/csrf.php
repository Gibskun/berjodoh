<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use App\Support\Csrf;
use App\Support\JsonResponse;

JsonResponse::send(200, ['ok' => true, 'csrf_token' => Csrf::token()]);
