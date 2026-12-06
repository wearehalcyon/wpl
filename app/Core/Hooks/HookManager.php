<?php

namespace App\Core\Hooks;

class HookManager
{
    /** @var array<string, array<int, list<Action>>> */
    protected array $actions = [];

    /** @var array<string, array<int, list<Filter>>> */
    protected array $filters = [];

    /** @var array<string, int> */
    protected array $actionCounts = [];

    /** @var array<string, array{handle: string, src: string, deps: array<int, string>, ver: string|null, media: string}> */
    protected array $styles = [];

    /** @var array<string, array{handle: string, src: string, deps: array<int, string>, ver: string|null, in_footer: bool}> */
    protected array $scripts = [];

    public function addAction(string $tag, callable|array|string $callback, int $priority = 10, int $acceptedArgs = 1): void
    {
        $this->actions[$tag][$priority][] = new Action($tag, $callback, $priority, $acceptedArgs);
    }

    public function doAction(string $tag, mixed ...$args): void
    {
        $this->actionCounts[$tag] = ($this->actionCounts[$tag] ?? 0) + 1;

        if (! isset($this->actions[$tag])) {
            return;
        }

        ksort($this->actions[$tag]);

        foreach ($this->actions[$tag] as $callbacks) {
            foreach ($callbacks as $action) {
                $action->execute($args);
            }
        }
    }

    public function hasAction(string $tag, callable|array|string|null $callback = null): bool|int
    {
        if (! isset($this->actions[$tag])) {
            return false;
        }

        if ($callback === null) {
            foreach ($this->actions[$tag] as $callbacks) {
                if ($callbacks !== []) {
                    return true;
                }
            }

            return false;
        }

        foreach ($this->actions[$tag] as $priority => $callbacks) {
            foreach ($callbacks as $action) {
                if ($action->callback === $callback) {
                    return $priority;
                }
            }
        }

        return false;
    }

    public function removeAction(string $tag, callable|array|string $callback, int $priority = 10): bool
    {
        if (! isset($this->actions[$tag][$priority])) {
            return false;
        }

        $before = count($this->actions[$tag][$priority]);
        $this->actions[$tag][$priority] = array_values(array_filter(
            $this->actions[$tag][$priority],
            fn (Action $action): bool => $action->callback !== $callback
        ));

        return count($this->actions[$tag][$priority]) < $before;
    }

    public function didAction(string $tag): int
    {
        return $this->actionCounts[$tag] ?? 0;
    }

    public function addFilter(string $tag, callable|array|string $callback, int $priority = 10, int $acceptedArgs = 1): void
    {
        $this->filters[$tag][$priority][] = new Filter($tag, $callback, $priority, $acceptedArgs);
    }

    public function applyFilters(string $tag, mixed $value, mixed ...$args): mixed
    {
        if (! isset($this->filters[$tag])) {
            return $value;
        }

        ksort($this->filters[$tag]);

        foreach ($this->filters[$tag] as $callbacks) {
            foreach ($callbacks as $filter) {
                $value = $filter->apply($value, $args);
            }
        }

        return $value;
    }

    public function hasFilter(string $tag, callable|array|string|null $callback = null): bool|int
    {
        if (! isset($this->filters[$tag])) {
            return false;
        }

        if ($callback === null) {
            foreach ($this->filters[$tag] as $callbacks) {
                if ($callbacks !== []) {
                    return true;
                }
            }

            return false;
        }

        foreach ($this->filters[$tag] as $priority => $callbacks) {
            foreach ($callbacks as $filter) {
                if ($filter->callback === $callback) {
                    return $priority;
                }
            }
        }

        return false;
    }

    public function removeFilter(string $tag, callable|array|string $callback, int $priority = 10): bool
    {
        if (! isset($this->filters[$tag][$priority])) {
            return false;
        }

        $before = count($this->filters[$tag][$priority]);
        $this->filters[$tag][$priority] = array_values(array_filter(
            $this->filters[$tag][$priority],
            fn (Filter $filter): bool => $filter->callback !== $callback
        ));

        return count($this->filters[$tag][$priority]) < $before;
    }

    /**
     * @param  array<int, string>  $deps
     */
    public function enqueueStyle(string $handle, string $src, array $deps = [], ?string $ver = null, string $media = 'all'): void
    {
        $this->styles[$handle] = [
            'handle' => $handle,
            'src' => $src,
            'deps' => $deps,
            'ver' => $ver,
            'media' => $media,
        ];
    }

    /**
     * @param  array<int, string>  $deps
     */
    public function enqueueScript(string $handle, string $src, array $deps = [], ?string $ver = null, bool $inFooter = false): void
    {
        $this->scripts[$handle] = [
            'handle' => $handle,
            'src' => $src,
            'deps' => $deps,
            'ver' => $ver,
            'in_footer' => $inFooter,
        ];
    }

    public function renderHeadAssets(): string
    {
        $html = [];

        foreach ($this->styles as $style) {
            $href = $style['src'].($style['ver'] ? '?ver='.urlencode($style['ver']) : '');
            $html[] = sprintf(
                '<link rel="stylesheet" id="%s-css" href="%s" media="%s">',
                e($style['handle']),
                e($href),
                e($style['media'])
            );
        }

        foreach ($this->scripts as $script) {
            if (! $script['in_footer']) {
                $src = $script['src'].($script['ver'] ? '?ver='.urlencode($script['ver']) : '');
                $html[] = sprintf('<script id="%s-js" src="%s"></script>', e($script['handle']), e($src));
            }
        }

        return implode("\n", $html);
    }

    public function renderFooterAssets(): string
    {
        $html = [];

        foreach ($this->scripts as $script) {
            if ($script['in_footer']) {
                $src = $script['src'].($script['ver'] ? '?ver='.urlencode($script['ver']) : '');
                $html[] = sprintf('<script id="%s-js" src="%s"></script>', e($script['handle']), e($src));
            }
        }

        return implode("\n", $html);
    }

    public function reset(): void
    {
        $this->actions = [];
        $this->filters = [];
        $this->actionCounts = [];
        $this->styles = [];
        $this->scripts = [];
    }
}
