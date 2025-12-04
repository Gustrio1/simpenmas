<?php

namespace App\Http\Controllers;

use App\Models\penelitianModel;
use Illuminate\Http\Request;

class PenelitianController extends Controller
{
    protected $penelitian;

    public function __construct(penelitianModel $penelitian)
    {
        $this->penelitian = $penelitian;
    }

    public function index($step)
    {
        return view('pages.users.penelitian.penelitian-view', [
            'step' => $step
        ]);
    }
}
