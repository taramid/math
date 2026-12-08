<?php

declare(strict_types=1);

namespace App\Activity\Exception;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\WithHttpStatus;

#[WithHttpStatus(Response::HTTP_CONFLICT)]
final class ChallengeAlreadyResolvedException extends \DomainException {}
