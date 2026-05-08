<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskTemplateController extends Controller
{
    public function index()
    {
        return view('workshop_config.task_templates.index');
    }
}
