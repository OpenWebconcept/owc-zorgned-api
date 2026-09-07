<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Handlers;

class Stack
{
    /** @var array<string, HandlerInterface> */
    protected array $handlers = [];

    public static function create(): self
    {
        $stack = new self();
        $stack->push(new UnauthorizedHandler(), 'unauthorized');
        $stack->push(new ForbiddenHandler(), 'forbidden');
        $stack->push(new ResourceNotFoundHandler(), 'notfound');
        $stack->push(new BadRequestHandler(), 'badrequest');
        $stack->push(new ServerErrorHandler(), 'servererror');

        return $stack;
    }

    /** @return array<string, HandlerInterface> */
    public function get(): array
    {
        return $this->handlers;
    }

    public function push(HandlerInterface $handler, string $name): self
    {
        $this->handlers[$name] = $handler;

        return $this;
    }
}
