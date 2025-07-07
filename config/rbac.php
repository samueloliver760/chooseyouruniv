    <?php

    return [
        'on' => true,

        'R-001' => [
            'home',
            'master_data',
            'recommendation',
            'consult_schedule',
            'consult_note',
            'configuration',

            /*Configuration */
            'user.index',
            'user.create',
            'user.edit',
            'user.destroy',
            'role.index',
            'role.create',
            'role.edit',
            'role.destroy',

            /*Master data - User */
            'student.index',
            'student.create',
            'student.edit',
            'student.destroy',
            'teacher.index',
            'teacher.create',
            'teacher.edit',
            'teacher.destroy',

            /* Master data - Location */
            'province.index',
            'province.create',
            'province.edit',
            'province.destroy',
            'city.index',
            'city.create',
            'city.edit',
            'city.destroy',

            /* Master data - University */
            'university.index',
            'university.create',
            'university.edit',
            'university.destroy',
            'major.index',
            'major.create',
            'major.edit',
            'major.destroy',
            'univ_major.index',
            'univ_major.create',
            'univ_major.edit',
            'univ_major.destroy',
            'scholarship.index',
            'scholarship.create',
            'scholarship.edit',
            'scholarship.destroy',
            'univ_scholarship.index',
            'univ_scholarship.create',
            'univ_scholarship.edit',
            'univ_scholarship.destroy',
            'admission_path.index',
            'admission_path.create',
            'admission_path.edit',
            'admission_path.destroy',
            'univ_admission_path.index',
            'univ_admission_path.create',
            'univ_admission_path.edit',
            'univ_admission_path.destroy',

            /* Fitur 1 */
            'calculation_rs.index',
            
            'result_report.index',
            'calculation_rs.topsis_calc',
            'result_recommendation.index',
            'calculation_rs.topsiscalc',
            'log_awal.index',
            'log_haversine.index',
            'log_topsis.index',
            'student_preference.index',


            /* Fitur 2 */
            'schedule_availability.index',
            'schedule_availability.create',
            'schedule_availability.edit',
            'schedule_availability.destroy',
            'consult_schedule.index',
            'consult_schedule.show',
            'consult_schedule.scheduled',

            /* Fitur 3 */
            'consult_note.index',
            'consult_note.create',
            'consult_note.edit',
            'consult_note.delete',
        ],

        'R-002' => [
            'home',
            'recommendation',
            'schedule',
            'consult_schedule',
            'consult_note',

            /* Fitur 1 */
            'calculation_rs.index',
            'result_report.index',
            'result_recommendation.index',

            /*Fitur 2 */
            'consult_schedule.index',
            'consult_schedule.show',
            'consult_schedule.scheduled',

            /*Fitur 3 */
            'consult_note.index',
            'consult_note.view',



        ],

        'R-003' => [
            'home',
            'master_data',
            'recommendation',
            'consult_note',
            'consult_schedule',
            'configuration',

            /*Configuration */
            'user.index',
            'user.create',
            'user.edit',
            
            /*Master data - User */
            'student.index',
            'student.create',
            'student.edit',
            'teacher.index',
            'teacher.edit',
            'teacher.create',

            /* Master data - Location */
            'province.index',
            'city.index',

            /* Master data - University */
            'university.index',
            'major.index',
            'univ_major.index',
            'univ_scholarship.index',
            'scholarship.index',
            'admission_path.index',
            'univ_admission_path.index',

            /* Fitur 1 */
            'result_report.index',
            'calculation_rs.topsis_calc',
            'result_recommendation.index',
            'calculation_rs.topsiscalc',
            'student_preference.index',

            /* Fitur 2 */
            'schedule_availability.index',
            'schedule_availability.create',
            'schedule_availability.edit',
            'schedule_availability.destroy',
            'consult_schedule.index',
            'consult_schedule.show',
            'consult_schedule.scheduled',

            /*Fitur 3 */
            'consult_note.index',
            'consult_note.create',
            'consult_note.edit',
            'consult_note.destroy',
        ],
    ]
?>