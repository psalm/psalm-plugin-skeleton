<?php

declare(strict_types=1);

namespace Weirdan\PsalmPluginSkeleton\Issues;

use Psalm\Issue\PluginIssue;

/**
 * Users suppress it with `@psalm-suppress UnknownService`, or in psalm.xml with
 * `<PluginIssue name="UnknownService" errorLevel="suppress"/>`.
 * The short class name is the name of the issue, so give it one that no other plugin will use.
 */
final class UnknownService extends PluginIssue
{
}
