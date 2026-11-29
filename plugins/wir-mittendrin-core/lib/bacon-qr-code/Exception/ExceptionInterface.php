<?php
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Bibliothek (BSD-2-Clause), Ausnahmetexte werden nicht ausgegeben (Donations\Qr).
declare(strict_types = 1);

namespace WirMittendrin\Core\Vendor\BaconQrCode\Exception;

use Throwable;

interface ExceptionInterface extends Throwable
{
}
