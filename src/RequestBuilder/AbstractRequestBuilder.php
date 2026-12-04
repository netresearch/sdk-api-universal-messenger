<?php

/**
 * This file is part of the package netresearch/sdk-api-universal-messenger.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Netresearch\Sdk\UniversalMessenger\RequestBuilder;

/**
 * An abstract request builder providing common methods for all request builders.
 *
 * @author  Rico Sonntag <rico.sonntag@lufox.de>
 * @license Lufox https://www.lufox.de/
 * @link    https://www.lufox.de/
 */
abstract class AbstractRequestBuilder implements RequestBuilderInterface
{
    /**
     * The collected data used to build the request.
     *
     * @var array<string, mixed>
     */
    protected array $data = [];
}
