<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\SkillModel;

class Home extends BaseController
{
    public function index()
    {
        $biodataModel = new BiodataModel();
        $pendidikanModel = new PendidikanModel();
        $pengalamanModel = new PengalamanModel();
        $skillModel = new SkillModel();

        // Ambil satu biodata (karena cuma satu profil)
        $data['biodata'] = $biodataModel->first();

        // Ambil semua data lain
        $data['pendidikan'] = $pendidikanModel->findAll();
        $data['pengalaman'] = $pengalamanModel->findAll();
        $data['skills'] = $skillModel->findAll();

        return view('cv/index', $data);
    }
}
