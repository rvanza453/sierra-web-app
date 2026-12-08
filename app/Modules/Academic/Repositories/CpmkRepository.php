<?php

namespace App\Modules\Academic\Repositories;

use App\Modules\Academic\Models\Cpmk;
use Illuminate\Database\Eloquent\Collection;

class CpmkRepository
{
    public function allWithCourse(): Collection
    {
        return Cpmk::with('course')->orderBy('code')->get();
    }

    public function create(array $data): Cpmk
    {
        return Cpmk::create($data);
    }

    public function update(Cpmk $cpmk, array $data): Cpmk
    {
        $cpmk->update($data);

        return $cpmk;
    }

    public function delete(Cpmk $cpmk): void
    {
        $cpmk->delete();
    }
}
