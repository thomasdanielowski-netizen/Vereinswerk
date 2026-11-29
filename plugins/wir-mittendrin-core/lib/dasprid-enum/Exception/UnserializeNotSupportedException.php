<?php
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Bibliothek (BSD-2-Clause), Ausnahmetexte werden nicht ausgegeben (Donations\Qr).
declare(strict_types = 1);

namespace WirMittendrin\Core\Vendor\DASPRiD\Enum\Exception;

use Exception;

final class UnserializeNotSupportedException extends Exception implements ExceptionInterface
{
}
