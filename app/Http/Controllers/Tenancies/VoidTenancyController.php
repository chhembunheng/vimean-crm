<?php

namespace App\Http\Controllers\Tenancies;

use App\Http\Controllers\Controller;
use App\DataTables\Tenancies\VoidTenancyDataTable;

class VoidTenancyController extends Controller
{
    public function index(VoidTenancyDataTable $dataTable)
    {
        return $dataTable->render('tenancies.void-stay.index');
    }
}
