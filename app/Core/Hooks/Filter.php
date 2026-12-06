<?php

namespace App\Core\Hooks;

final readonly class Filter
{
    /**
     * @param  callable|array<int, mixed>|string  $callback
     */
    public function __construct(
        public string $tag,
        public mixed $callback,
        public int $priority = 10,
        public int $acceptedArgs = 1,
    ) {}

    /**
     * @param  array<int, mixed>  $args
     */
    public function apply(mixed $value, array $args): mixed
    {
        if ($this->acceptedArgs <= 0) {
            $parameters = [];
        } elseif ($this->acceptedArgs === 1) {
            $parameters = [$value];
        } else {
            $parameters = array_merge([$value], array_slice($args, 0, $this->acceptedArgs - 1));
        }

        return call_user_func_array($this->callback, $parameters);
    }
}
