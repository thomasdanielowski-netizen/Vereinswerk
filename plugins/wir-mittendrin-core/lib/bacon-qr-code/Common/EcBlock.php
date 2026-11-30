<?php
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Bibliothek (BSD-2-Clause), Ausnahmetexte werden nicht ausgegeben (Donations\Qr).
declare(strict_types = 1);

namespace WirMittendrin\Core\Vendor\BaconQrCode\Common;

/**
 * Encapsulates the parameters for one error-correction block in one symbol version.
 *
 * This includes the number of data codewords, and the number of times a block with these parameters is used
 * consecutively in the QR code version's format.
 */
final class EcBlock
{
    public function __construct(private readonly int $count, private readonly int $dataCodewords)
    {
    }

    /**
     * Returns how many times the block is used.
     */
    public function getCount() : int
    {
        return $this->count;
    }

    /**
     * Returns the number of data codewords.
     */
    public function getDataCodewords() : int
    {
        return $this->dataCodewords;
    }
}
