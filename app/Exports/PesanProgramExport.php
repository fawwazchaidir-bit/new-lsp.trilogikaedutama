<?php

namespace App\Exports;

use App\Models\PesanProgram;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class PesanProgramExport extends DefaultValueBinder implements FromCollection, WithCustomValueBinder, WithHeadings
{
    /** Isian formulir publik tidak boleh menjadi rumus saat file dibuka admin. */
    public function bindValue(Cell $cell, $value)
    {
        if (is_string($value) && str_starts_with($value, '=')) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    /**
    * @return \Illuminate\Support\Collection
    */

    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate){
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $startDate = Carbon::parse($this->startDate)->startOfDay();
        $endDate = Carbon::parse($this->endDate)->endOfDay();

        return PesanProgram::with('program')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->get()
        ->map(function ($data) {
            return [
                'nama'=>$data->nama,
                'email'=> $data->email,
                'no_hp'=>$data->no_hp,
                'program'=>$data->program?->title,
                'tempat_lahir'=>$data->tempat_lahir,
                'tgl_lahir'=>$data->tgl_lahir,
                'jenis_kelamin'=>$data->jenis_kelamin,
                'profesi'=>$data->profesi,
                'instansi'=>$data->instansi,
                'pendidikan'=>$data->pendidikan,
                'nama_sekolah'=>$data->nama_sekolah,
                'harga'=>$data->harga,
                'tanggal'=>$data->created_at,
                'status'=>$data->status,
                'alamat_ktp'=>$data->alamat_ktp,
                'alamat_domisili'=>$data->alamat_domisili,
                'created_at'=>$data->created_at
            ];
    });
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'No HP',
            'Program',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Profesi',
            'Instansi',
            'Pendidikan',
            'Nama Sekolah',
            'Harga',
            'Tanggal',
            'Status',
            'Alamat KTP',
            'Alamat Domisili',
            'Created At',
        ];
    }
}
