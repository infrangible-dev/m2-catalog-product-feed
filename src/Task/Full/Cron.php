<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductFeed\Task\Full;

use Infrangible\CatalogProductFeed\Task\Full;
use Infrangible\CatalogProductFeed\Traits\FullTask;
use Infrangible\Task\Cron\Base;

/**
 * The cron job of the full export.
 */
class Cron extends Base
{
    use FullTask;

    /**
     * Returns the class of the task.
     *
     * @return string
     */
    protected function getClassName(): string
    {
        return Full::class;
    }
}
