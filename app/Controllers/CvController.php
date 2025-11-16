<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\SkillModel;

class CvController extends BaseController
{
    public function index()
    {
        $data['biodata'] = (new BiodataModel())->first();
        $data['pendidikan'] = (new PendidikanModel())->findAll();
        $data['pengalaman'] = (new PengalamanModel())->findAll();
        $data['skills'] = (new SkillModel())->findAll();

        // Panggil view di folder app/Views/cv/index.php
        return view('cv/index', $data);
    }

    public function about()
    {
        $data['biodata'] = (new BiodataModel())->first();
        return view('cv/about', $data);
    }

    public function edu()
    {
        $data['pendidikan'] = (new PendidikanModel())->findAll();
        return view('cv/edu', $data);
    }

    public function exp()
    {
        $data['pengalaman'] = (new PengalamanModel())->findAll();
        return view('cv/exp', $data);
    }

    public function skills()
    {
        $data['skills'] = (new SkillModel())->findAll();
        return view('cv/skills', $data);
    }
}
