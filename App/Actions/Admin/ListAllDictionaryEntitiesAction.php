<?php

namespace Modules\MigraineDiary\App\Actions\Admin;

use Modules\MigraineDiary\App\Services\Admin\EntityService;

readonly class ListAllDictionaryEntitiesAction
{
    public function __construct(
        private EntityService $entities,
    ) {
    }

    public function execute(): array
    {
        return $this->entities->listAll();
    }
}
