<?php

declare(strict_types=1);

namespace Yiisoft\Profiler\Tests;

use Yiisoft\Profiler\ProfilerAwareTrait;

/**
 * Need for correct static analysis.
 */
final class PhpStanTraitHelper
{
    use ProfilerAwareTrait;
}
