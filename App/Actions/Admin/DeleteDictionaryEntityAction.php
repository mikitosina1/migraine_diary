<?php

namespace Modules\MigraineDiary\App\Actions\Admin;

use Modules\MigraineDiary\App\Services\Admin\EntityService;

readonly class DeleteDictionaryEntityAction
{
    public function __construct(
        private EntityService $entities,
    ) {}

    public function execute(string $type, int $id): void
    {
        $this->entities->deleteEntity($type, $id);
    }
}
