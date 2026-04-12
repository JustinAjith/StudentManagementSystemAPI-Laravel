<?php

namespace App\Repositories;

use App\Models\Cohort;

class CohortRepository
{
    protected $cohort;
    public function __construct(Cohort $cohort)
    {
        $this->cohort = $cohort ?? new Cohort();
    }

    public function getAllCohorts()
    {
        return $this->cohort->orderBy("id", "desc")->get();
    }
    
    public function getById($id)
    {
        return $this->cohort->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->cohort->create($data);
    }

    public function update(int $id, array $data)
    {
        $cohort = $this->getById($id);
        $cohort->update($data);
        return $cohort;
    }

    public function destroy(int $id)
    {
        $cohort = $this->getById($id);
        return $cohort->delete();
    }
}