<?php

namespace Modules\MigraineDiary\App\Actions\Admin;

use Illuminate\Database\Eloquent\Model;
use Modules\MigraineDiary\App\Services\Admin\EntityService;

readonly class PatchDictionaryEntityAction
{
    public function __construct(
        private EntityService $entities,
    ) {}

    public function execute(string $type, int $id, array $data): Model
    {
        return $this->entities->patchEntity($type, $id, $data);
    }
}
