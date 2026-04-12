<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Repositories\CohortRepository;
use Illuminate\Http\Request;

class CohortController extends Controller
{
    protected $cohortRepo;
    public function __construct(CohortRepository $cohortRepo)
    {
        $this->cohortRepo = $cohortRepo;
    }

    public function getAllCohorts()
    {
        $cohorts = $this->cohortRepo->getAllCohorts();
        return response()->json($cohorts);
    }

    public function store(Request $request)
    {
        $cohort = $this->cohortRepo->create($request->all());
        return response()->json($cohort);
    }

    public function update(Request $request, $id)
    {
        $cohort = $this->cohortRepo->update($id, $request->all());
        return response()->json($cohort);
    }

    public function destroy($id)
    {
        return $this->cohortRepo->destroy($id);
    }
}
