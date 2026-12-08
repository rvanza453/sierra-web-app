<?php

namespace App\Modules\Academic\Repositories;

use App\Modules\Academic\Models\Faculty;
use Illuminate\Database\Eloquent\Collection;

class FacultyRepository
{
    public function allWithUniversity(): Collection
    {
        return Faculty::with('university')->orderBy('name')->get();
    }

    public function create(array $data): Faculty
    {
        return Faculty::create($data);
    }

    public function update(Faculty $faculty, array $data): Faculty
    {
        $faculty->update($data);

        return $faculty;
    }

    public function delete(Faculty $faculty): void
    {
        $faculty->delete();
    }
}
