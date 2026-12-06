<?php

namespace App\Core\Hooks;

final readonly class Action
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
    public function execute(array $args): void
    {
        $parameters = $this->acceptedArgs <= 0
            ? []
            : array_slice($args, 0, $this->acceptedArgs);

        call_user_func_array($this->callback, $parameters);
    }
}
