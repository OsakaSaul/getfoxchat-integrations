<?php
declare(strict_types=1);

namespace GetFoxChat\Chat\ViewModel;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

class Chat implements ArgumentInterface
{
    private const PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';

    public function __construct(private ScopeConfigInterface $scopeConfig)
    {
    }

    public function getSiteId(): string
    {
        $id = (string) $this->scopeConfig->getValue('getfoxchat/general/site_id', ScopeInterface::SCOPE_STORE);
        return preg_match(self::PATTERN, $id) === 1 ? strtolower($id) : '';
    }
}
