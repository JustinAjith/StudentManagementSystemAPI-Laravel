<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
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
        return ApiResponse::success($cohorts, 'Cohorts fetched successfully.');
    }

    public function store(Request $request)
    {
        $cohort = $this->cohortRepo->create($request->all());
        return ApiResponse::success($cohort, 'Cohort created successfully.');
    }

    public function update(Request $request, $id)
    {
        $cohort = $this->cohortRepo->update($id, $request->all());
        return ApiResponse::success($cohort, 'Cohort updated successfully.');
    }

    public function destroy($id)
    {
        $cohort = $this->cohortRepo->destroy($id);
        return ApiResponse::success($cohort, 'Cohort deleted successfully.');
    }
}
