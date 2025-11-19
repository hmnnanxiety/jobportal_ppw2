<?php

namespace App\Imports;

use App\Models\JobVacancy;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class JobsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new JobVacancy([
            'title'       => $row['title'],
            'description' => $row['description'],
            'company'     => $row['company'],
            'location'    => $row['location'],
            'salary'      => $row['salary'] ?? null,
        ]);
    }
}