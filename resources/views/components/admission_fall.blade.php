@php
    $offer_type_fetch = DB::table('ADMISSION_INQUIRY_OFFER_TYPE')->first('offer_type');
           $offer_type = $offer_type_fetch->offer_type;
   //        dd($offer_type);
           preg_match_all('!\d+!', $offer_type, $matches);
       $currentYear = (int)$matches[0][0];

         $assigned_faculties = \Illuminate\Support\Facades\DB::select("select faculty_id, faculty_short_name
                                            from faculties
                                            order by faculty_id");
                $projects = \Illuminate\Support\Facades\DB::table('projects')->select('project_id', 'project_short_name')->get();
                //dd($projects);
                $fac_add = array();
                $project_add = array();
                $fall = 'Fall'.($currentYear-1);
                $spring = 'Spring'.($currentYear);
                foreach ($assigned_faculties as $key=>$faculties) {
                    if ($faculties->faculty_id == 8) {
                        break;
                    }
                    $modifiedString = str_replace('-', '', $offer_type);


        //            dd($end_date,$start_date);
                    $tot = \Illuminate\Support\Facades\DB::table('students_enrollment_report as a')
                        ->select(
                            'a.student_id',
                            'a.student_name',
                            'a.faculty_id',
                            'a.father_name',
                            'a.project',
                            'a.faculty',
                            'a.program',
                            'a.admission_date',
                            'a.class_offer_type',
                            'a.status',
                            \Illuminate\Support\Facades\DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                            \Illuminate\Support\Facades\DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
                        )
                        ->where('a.class_offer_type', $fall)
                        ->orWhere('a.class_offer_type', $spring)

        //                ->whereBetween('a.admission_date', ['2023-06-01','2023-12-31'])
                        ->where('a.faculty_id','=', $faculties->faculty_id)
                        ->where('a.status', '=', 'Active') // Second additional where clause
                        ->get();
        //            dd(count($tot));

                    $fac_add[$key][0] = $faculties->faculty_short_name;
                    $fac_add[$key][1] = $faculties->faculty_id;
                    $fac_add[$key][2] = $tot;
                }

                foreach ($projects as  $key=>$project) {
                    $tot = \Illuminate\Support\Facades\DB::table('students_enrollment_report as a')
                        ->select(
                            'a.student_id',
                            'a.student_name',
                            'a.project_id',
                            'a.father_name',
                            'a.project',
                            'a.faculty',
                            'a.program',
                            'a.admission_date',
                            'a.class_offer_type',
                            'a.status',
                            \Illuminate\Support\Facades\DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                            \Illuminate\Support\Facades\DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
                        )

                        ->where('a.class_offer_type', $spring)
        //                ->where('a.admission_date', '>=', $start_date) // First additional where clause
        //                ->where('a.admission_date', '<=', $end_date) // Second additional where clause
                        ->where('a.project_id','=', $project->project_id)
                        ->where('a.status', '=', 'Active') // Second additional where clause
                        ->get();

                    $project_add[$key][0] = $project->project_short_name;
                    $project_add[$key][1] = $project->project_id;
                    $project_add[$key][2] = $tot;
                }
                //dd($project_add);
@endphp
