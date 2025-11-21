<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QBExport implements FromCollection, WithHeadings, WithStyles
{
    protected $offer_no;

    public function __construct($offer_no)
    {
        $this->offer_no = $offer_no;
    }

    // public function collection()
    // {
    //     return DB::table('qb_questions_fest')
    //         ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fest.id')
    //         ->where('qb_questions_fest.offer_no', '=', $this->offer_no)
    //         ->select(
    //             'qb_questions_fest.question as Question',
    //             'qb_questions_fest.coginitive_level as Cognitive Level',
    //             'qb_answers_fest.opt1 as Option 1',
    //             'qb_answers_fest.opt2 as Option 2',
    //             'qb_answers_fest.opt3 as Option 3',
    //             'qb_answers_fest.opt4 as Option 4',
    //             'qb_answers_fest.opt5 as Option 5',
    //             'qb_questions_fest.importance as Importance',
    //             'qb_questions_fest.q_marks as Marks',
    //             'qb_questions_fest.difficulty_index as Difficulty Index'
    //         )
    //         ->get();
    // }

    public function collection()
    {
        return DB::table('qb_questions_fest')
            ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fest.id')
            ->where('qb_questions_fest.offer_no', '=', $this->offer_no)
            ->select(
                'qb_questions_fest.question as Question',
                'qb_questions_fest.coginitive_level as Cognitive Level',
                'qb_answers_fest.opt1 as Option 1',
                'qb_answers_fest.opt2 as Option 2',
                'qb_answers_fest.opt3 as Option 3',
                'qb_answers_fest.opt4 as Option 4',
                'qb_answers_fest.opt5 as Option 5',
                DB::raw("
                    CASE
                        WHEN qb_answers_fest.opt1_status = 1 THEN 'A'
                        WHEN qb_answers_fest.opt2_status = 1 THEN 'B'
                        WHEN qb_answers_fest.opt3_status = 1 THEN 'C'
                        WHEN qb_answers_fest.opt4_status = 1 THEN 'D'
                        WHEN qb_answers_fest.opt5_status = 1 THEN 'E'
                        ELSE ''
                    END as Answer

                "),
                'qb_questions_fest.importance as Importance',
                'qb_questions_fest.q_marks as Marks',
                'qb_questions_fest.difficulty_index as Difficulty Index'
            )
            ->orderBy('qb_questions_fest.difficulty_index','desc')
            ->get();
    }


    public function headings(): array
    {
        return [
            'Question',
            'Cognitive Level',
            'Option 1',
            'Option 2',
            'Option 3',
            'Option 4',
            'Option 5',
            'Answer',
            'Importance',
            'Marks',
            'Difficulty Index',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Applies bold styling to the first row (headings)
        ];
    }
}
