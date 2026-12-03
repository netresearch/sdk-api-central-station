<?php

/**
 * This file is part of the package netresearch/sdk-api-central-station.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Netresearch\Sdk\CentralStation\Model\Collection;

use Netresearch\Sdk\CentralStation\Model\Address;

/**
 * An address collection.
 *
 * @author  Rico Sonntag <rico.sonntag@netresearch.de>
 * @license Netresearch https://www.netresearch.de
 * @link    https://www.netresearch.de
 *
 * @template TValue of Address = Address
 *
 * @extends AbstractCollection<int, TValue>
 */
class AddressCollection extends AbstractCollection
{
    /**
     * Returns the first address item matching the given address type.
     *
     * @param string $type
     */
    public function getByType(string $type): ?Address
    {
        foreach ($this as $address) {
            if ($address->type === $type) {
                return $address;
            }
        }

        return null;
    }
}
