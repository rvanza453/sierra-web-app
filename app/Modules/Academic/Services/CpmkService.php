<?php

namespace App\Modules\Academic\Services;

use App\Modules\Academic\Models\Cpmk;
use App\Modules\Academic\Repositories\CpmkRepository;
use Illuminate\Database\Eloquent\Collection;

class CpmkService
{
    public function __construct(
        private readonly CpmkRepository $cpmkRepository
    ) {}

    public function listAll(): Collection
    {
        return $this->cpmkRepository->allWithCourse();
    }

    public function store(array $data): Cpmk
    {
        return $this->cpmkRepository->create($data);
    }

    public function update(Cpmk $cpmk, array $data): Cpmk
    {
        return $this->cpmkRepository->update($cpmk, $data);
    }

    public function destroy(Cpmk $cpmk): void
    {
        $this->cpmkRepository->delete($cpmk);
    }
}
