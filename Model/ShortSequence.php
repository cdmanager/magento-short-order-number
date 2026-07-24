<?php

namespace Chefsdeal\ShortOrderNumber\Model;

use Magento\Framework\DB\Sequence\SequenceInterface;

class ShortSequence implements SequenceInterface
{
    const LONG_NUMBER_MIN = 100000000;

    private $sequence;

    private $config;

    private $storeId;

    public function __construct(SequenceInterface $sequence, Config $config, $storeId = null)
    {
        $this->sequence = $sequence;
        $this->config = $config;
        $this->storeId = $storeId;
    }

    public function getNextValue()
    {
        return $this->shorten($this->sequence->getNextValue());
    }

    public function getCurrentValue()
    {
        return $this->shorten($this->sequence->getCurrentValue());
    }

    private function shorten($value)
    {
        if ($value === null || !ctype_digit((string) $value)) {
            return $value;
        }

        $sequenceValue = (int) $value;

        if ($sequenceValue < self::LONG_NUMBER_MIN) {
            return $value;
        }

        $offset = $this->config->getOffset($this->storeId);

        if ($offset <= 0 || $offset >= $sequenceValue) {
            return $value;
        }

        return (string) ($sequenceValue - $offset);
    }
}
