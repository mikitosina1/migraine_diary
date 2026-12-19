<?php

namespace Modules\MigraineDiary\App\Actions\User;

use Modules\MigraineDiary\App\Models\Attack;
use Modules\MigraineDiary\App\Repositories\AttackRepository;

/**
 * Application action that removes an attack record from storage.
 */
readonly class DeleteAttackAction
{
    public function __construct(
        private AttackRepository $attacks,
    ) {}

    /**
     * @param  Attack  $attack  Attack model to delete permanently.
     */
    public function execute(Attack $attack): void
    {
        $this->attacks->delete($attack);
    }
}
