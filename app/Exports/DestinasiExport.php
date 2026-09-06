<?php

namespace App\Exports;

use App\Models\DestinasiWisata;
use Maatwebsite\Excel\Concerns\FromCollection;

class DestinasiExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return DestinasiWisata::all();
    }
}
