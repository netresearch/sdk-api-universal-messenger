<?php

/**
 * This file is part of the package netresearch/sdk-api-universal-messenger.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Netresearch\Sdk\UniversalMessenger\Exception;

use Http\Client\Exception\HttpException;

/**
 * A detailed HTTP authentication exception.
 *
 * @author  Rico Sonntag <rico.sonntag@lufox.de>
 * @license Lufox https://www.lufox.de/
 * @link    https://www.lufox.de/
 */
class AuthenticationErrorException extends HttpException
{
}
