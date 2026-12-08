<?php

namespace App\Modules\Academic\Repositories;

use App\Modules\Academic\Models\University;
use Illuminate\Database\Eloquent\Collection;

class UniversityRepository
{
    public function allOrdered(): Collection
    {
        return University::orderBy('name')->get();
    }

    public function create(array $data): University
    {
        return University::create($data);
    }

    public function update(University $university, array $data): University
    {
        $university->update($data);

        return $university;
    }

    public function delete(University $university): void
    {
        $university->delete();
    }
}
