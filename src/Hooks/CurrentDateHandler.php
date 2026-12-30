<?php

namespace Weirdan\PsalmPluginSkeleton\Hooks;

use Psalm\CodeLocation;
use Psalm\Issue\DeprecatedFunction;
use Psalm\IssueBuffer;
use Psalm\Plugin\EventHandler\AfterEveryFunctionCallAnalysisInterface;
use Psalm\Plugin\EventHandler\Event\AfterEveryFunctionCallAnalysisEvent;

/**
 * Reports date($format), which reads the system clock, and not date($format, $timestamp).
 * A stub cannot tell the two apart.
 */
final class CurrentDateHandler implements AfterEveryFunctionCallAnalysisInterface
{
    #[\Override]
    public static function afterEveryFunctionCallAnalysis(AfterEveryFunctionCallAnalysisEvent $event): void
    {
        $call = $event->getExpr();
        // the id is spelled as in the call, and PHP accepts DATE()
        if (strtolower($event->getFunctionId()) !== 'date' || $call->isFirstClassCallable()) {
            return;
        }

        $arguments = $call->getArgs();
        if (count($arguments) !== 1 || $arguments[0]->unpack) {
            return; // it has a timestamp, or date(...$arguments) may have one
        }

        $source = $event->getStatementsSource();
        IssueBuffer::maybeAdd(
            new DeprecatedFunction(
                'date() without a timestamp reads the system clock',
                new CodeLocation($source, $call),
                'date',
            ),
            $source->getSuppressedIssues(),
        );
    }
}
