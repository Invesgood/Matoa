<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Raised when the AI assistant cannot produce an answer; the message is safe to show to users.
 */
class AssistantUnavailableException extends RuntimeException {}
