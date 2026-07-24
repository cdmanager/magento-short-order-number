<?php

namespace Chefsdeal\ShortOrderNumber\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    const XML_PATH_ENABLED = 'sales/short_order_number/enabled';

    const XML_PATH_OFFSET = 'sales/short_order_number/offset';

    private $scopeConfig;

    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    public function isEnabled($storeId = null)
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function getOffset($storeId = null)
    {
        return (int) $this->scopeConfig->getValue(
            self::XML_PATH_OFFSET,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
