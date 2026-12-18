<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatCountdownTimer\Observer;

use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Element\AbstractBlock;

/**
 * Places the product page timer at the admin-configured position on Hyvä.
 *
 * The Hyvä product page has no Luma containers for the base module's three positions, so the timer
 * blocks (declared in hyva_catalog_product_view.xml) are added to the output of the matching Hyvä blocks.
 * Only the block for the configured position renders anything (base Timer::hasActiveTimer()).
 */
class AddProductPageTimers implements ObserverInterface
{
    /**
     * Hyvä block name => [timer block name, where]
     */
    private const TARGETS = [
        'product.info.price' => ['mage2expert.hyvacompat.countdowntimer.below_price', 'append'],
        'addtocart.shortcut.buttons' => ['mage2expert.hyvacompat.countdowntimer.below_cart', 'below'],
        'product.media' => ['mage2expert.hyvacompat.countdowntimer.above_gallery', 'prepend'],
    ];

    /**
     * @inheritdoc
     */
    public function execute(Observer $observer): void
    {
        /** @var AbstractBlock $block */
        $block = $observer->getData('block');
        $target = self::TARGETS[(string) $block->getNameInLayout()] ?? null;
        if ($target === null) {
            return;
        }

        $layout = $block->getLayout();
        $timer = $layout ? $layout->getBlock($target[0]) : false;
        if (!$timer) {
            return;
        }

        $timerHtml = trim((string) $timer->toHtml());
        if ($timerHtml === '') {
            return;
        }

        /** @var DataObject $transport */
        $transport = $observer->getData('transport');
        $html = (string) $transport->getData('html');
        switch ($target[1]) {
            case 'prepend':
                // One wrapper, so the timer and the gallery stay one cell of the Hyvä product page grid
                $html = '<div class="m2e-countdown-media"><div class="m2e-countdown-above-gallery">'
                    . $timerHtml . '</div>' . $html . '</div>';
                break;
            case 'below':
                // Hyvä prints the shortcut buttons in their own row under Add to Cart (justify-end)
                $html .= '<div class="basis-full flex justify-end">' . $timerHtml . '</div>';
                break;
            default:
                $html .= $timerHtml;
        }
        $transport->setData('html', $html);
    }
}
