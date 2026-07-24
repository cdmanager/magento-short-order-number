<?php

namespace Chefsdeal\ShortOrderNumber\Plugin;

use Chefsdeal\ShortOrderNumber\Model\Config;
use Chefsdeal\ShortOrderNumber\Model\ShortSequenceFactory;
use Magento\Framework\DB\Sequence\SequenceInterface;
use Magento\Sales\Model\Order;
use Magento\SalesSequence\Model\Manager;

class ShortenOrderSequence
{
    private $shortSequenceFactory;

    private $config;

    public function __construct(ShortSequenceFactory $shortSequenceFactory, Config $config)
    {
        $this->shortSequenceFactory = $shortSequenceFactory;
        $this->config = $config;
    }

    public function afterGetSequence(Manager $subject, SequenceInterface $result, $entityType, $storeId)
    {
        if ($entityType !== Order::ENTITY || !$this->config->isEnabled($storeId)) {
            return $result;
        }

        return $this->shortSequenceFactory->create([
            'sequence' => $result,
            'storeId' => $storeId,
        ]);
    }
}
