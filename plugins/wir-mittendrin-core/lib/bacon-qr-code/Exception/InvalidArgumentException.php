<?php
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Bibliothek (BSD-2-Clause), Ausnahmetexte werden nicht ausgegeben (Donations\Qr).
declare(strict_types = 1);

namespace WirMittendrin\Core\Vendor\BaconQrCode\Exception;

final class InvalidArgumentException extends \InvalidArgumentException implements ExceptionInterface
{
}
