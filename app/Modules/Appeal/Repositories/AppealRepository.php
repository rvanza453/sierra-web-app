<?php

namespace App\Modules\Appeal\Repositories;

use App\Modules\Appeal\Models\RplAppeal;
use Illuminate\Database\Eloquent\Collection;

class AppealRepository
{
    public function listForStudent(int $studentId): Collection
    {
        return RplAppeal::with('course')->where('student_id', $studentId)->latest()->get();
    }

    public function listAll(): Collection
    {
        return RplAppeal::with(['course', 'student'])->latest()->get();
    }

    public function create(array $data): RplAppeal
    {
        return RplAppeal::create($data);
    }
}
