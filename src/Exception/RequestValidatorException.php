<?php

/**
 * This file is part of the package netresearch/sdk-api-universal-messenger.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Netresearch\Sdk\UniversalMessenger\Exception;

/**
 * A special instance of the DetailedServiceException which is caused by invalid request data
 * before a web service request was sent.
 *
 * @author  Rico Sonntag <rico.sonntag@lufox.de>
 * @license Lufox https://www.lufox.de/
 * @link    https://www.lufox.de/
 *
 * @api
 */
class RequestValidatorException extends DetailedServiceException
{
}
