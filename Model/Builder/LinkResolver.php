<?php

/**
 * @author Mygento Team
 * @copyright 2026 Mygento (https://www.mygento.com)
 * @package Mygento_Slider
 */

declare(strict_types=1);

namespace Mygento\Slider\Model\Builder;

class LinkResolver
{
    /**
     * @param array<int, array{
     *     entity_type?: string|null,
     *     entity_identifier?: int|string|null,
     *     link?: int|string|null,
     * }> $items
     * @param array<string, array<string, array{
     *     entity_identifier: int|string,
     *     url?: string|null,
     * }>> $resolved
     *
     * @return array<int, array{
     *     entity_type?: string|null,
     *     entity_identifier?: int|string|null,
     *     link?: string|null,
     * }>
     */
    public function addLinks(array $items, array $resolved): array
    {
        foreach ($items as &$item) {
            $this->addLink($item, $resolved);
        }
        unset($item);

        return $items;
    }

    /**
     * @param array{
     *     entity_type?: string|null,
     *     entity_identifier?: int|string|null,
     *     link?: int|string|null,
     * } $item
     *
     * @param array<string, array<string, array{
     *     entity_identifier: int|string,
     *     url?: string|null,
     * }>> $resolved
     */
    private function addLink(array &$item, array $resolved): void
    {
        $type = $item['entity_type'] ?? null;
        $identifier = $item['entity_identifier'] ?? null;

        if (!$type || !$identifier) {
            return;
        }

        if (!isset($resolved[$type])) {
            $item['link'] = $item['entity_identifier'];

            return;
        }

        // Never expose an entity identifier as a URL.
        $item['link'] = null;

        $resolvedEntity = $resolved[$type][$identifier] ?? null;

        if (!$resolvedEntity) {
            $item['entity_identifier'] = null;

            return;
        }

        $item['entity_identifier'] = $resolvedEntity['entity_identifier'];

        $url = $resolvedEntity['url'] ?? null;

        if ($url === null || $url === '') {
            return;
        }

        $item['link'] = '/' . ltrim($url, '/');
    }
}
