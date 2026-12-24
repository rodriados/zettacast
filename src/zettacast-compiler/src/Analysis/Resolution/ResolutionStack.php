<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Tracks active constructors for one entry point.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Resolution;

use ReflectionMethod;
use SplStack;
use Zettacast\Compiler\Analysis\DependencyPath;
use Zettacast\Compiler\Analysis\DependencyStep;
use Zettacast\Compiler\Exception\DependencyException;

/**
 * Keeps the active implementation set in sync with the traversal stack.
 * @internal
 * @since 1.0
 */
final class ResolutionStack
{
    /** @var SplStack<ResolutionFrame> */
    private readonly SplStack $frames;

    /** @var array<class-string, true> */
    private array $active = [];

    /**
     * Starts a fresh traversal.
     * @param ReflectionMethod $method Component entry point.
     * @return void Initializes an empty stack.
     */
    public function __construct(private readonly ReflectionMethod $method)
    {
        $this->frames = new SplStack();
    }

    /**
     * Enters a constructor unless it closes a cycle.
     * @param ResolutionFrame $frame Constructor to visit.
     * @return void Adds the frame to the active path.
     * @throws DependencyException If the implementation is already active.
     */
    public function push(ResolutionFrame $frame): void
    {
        $class = $frame->implementation;

        if (isset($this->active[$class])) {
            throw DependencyException::circularDependency($class, $this->path($frame->incoming));
        }

        $this->frames->push($frame);
        $this->active[$class] = true;
    }

    /**
     * Identifies the constructor currently being resolved.
     * @return ResolutionFrame The innermost active frame.
     */
    public function current(): ResolutionFrame
    {
        return $this->frames->top();
    }

    /**
     * Leaves a constructor so sibling branches can request it again.
     * @return ResolutionFrame The completed frame.
     */
    public function pop(): ResolutionFrame
    {
        $frame = $this->frames->pop();
        unset($this->active[$frame->implementation]);
        return $frame;
    }

    /**
     * Snapshots the active stack without changing the traversal.
     * @param ?DependencyStep $last Current parameter or closing edge.
     * @return DependencyPath Edges ordered from root to consumer.
     */
    public function path(?DependencyStep $last = null): DependencyPath
    {
        $steps = $last === null ? [] : [$last];

        foreach ($this->frames as $frame) {
            if ($frame->incoming !== null) {
                $steps[] = $frame->incoming;
            }
        }

        return new DependencyPath($this->method, array_reverse($steps));
    }
}
