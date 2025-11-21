<?php

namespace App\Http\Controllers\Qbank;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class KyobResultManagementController extends Controller
{
    private $moodleBaseUrl;
    private $token;


    public function __construct()
    {
        // Define global values directly in the controller
        $this->moodleBaseUrl = 'https://kyob.hamdard.edu.pk/webservice/rest/server.php';
        $this->token = '6190fdf7edc19e38726ea42b43e17745';
    }

    public function getKyobTeacherCourses()
    {
        // cURL setup
        $functionName = 'core_enrol_get_users_courses';

        // cURL request parameters
        $params = [
            'wstoken' => $this->token,
            'wsfunction' => $functionName,
            'moodlewsrestformat' => 'json',
            'userid' => Auth::user()->kyob_id ?? 0
        ];

        // cURL configuration
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->moodleBaseUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

        // Disable SSL verification temporarily (as a debugging step)
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // Disable SSL host verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL peer verification

        // Execute the cURL request
        $response = curl_exec($ch);

        // Check if there were any errors during the cURL request
        if (curl_errno($ch)) {
            return view('qbank.kybe.teacher-courses', [
                'error' => 'cURL error: ' . curl_error($ch),
            ]);
        }

        // Close cURL
        curl_close($ch);

        // Decode the JSON response
        $courses = json_decode($response, true);
        // dd($courses );
        // Check if the response contains courses
        if (isset($courses) && !empty($courses)) {
            // Pass data to the view
            return view('qbank.kybe.teacher-courses', compact('courses'));
        } else {
            return view('qbank.kybe.teacher-courses', [
                'error' => 'Unable to fetch courses or no courses found.',
                'details' => $response,
            ]);
        }
    }


    public function getKyobStudentsGradeByCourse(Request $request, $course_id)
    {
        // cURL setup
        $functionName = 'core_enrol_get_enrolled_users';

        // Decode course ID from base64
        $courseId = isset($course_id) ? base64_decode($course_id) : null;
        $offer_no = isset($request->d8d8dd87404e71f86555e5a652cb0b73) ? base64_decode($request->d8d8dd87404e71f86555e5a652cb0b73) : null;
        // $courseId = isset($course_id) ? base64_decode(input($request->NjAxNTA%3D)) : null;
        // dd(  $courseId, $offer_no);
        // cURL request parameters for fetching enrolled users
        $params = [
            'wstoken' => $this->token,
            'wsfunction' => $functionName,
            'moodlewsrestformat' => 'json',
            'courseid' => $courseId
        ];

        // cURL configuration
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->moodleBaseUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

        // Disable SSL verification temporarily (as a debugging step)
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // Disable SSL host verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL peer verification

        // Execute the cURL request
        $response = curl_exec($ch);

        // Check if there were any errors during the cURL request
        if (curl_errno($ch)) {
            return view('qbank.kybe.student_course_grades', [
                'error' => 'cURL error: ' . curl_error($ch),
            ]);
        }

        // Close cURL
        curl_close($ch);

        // Decode the JSON response
        $enrolledUsers = json_decode($response, true);

        // Check if the response contains enrolled users
        if (isset($enrolledUsers) && !empty($enrolledUsers)) {
            // Step 2: Fetch grades for each user in the course
            //     $allUserGrades = [];

            //     foreach ($enrolledUsers as $user) {
            //         $userId = $user['id']; // Get user ID

            //         // Fetch grades for the current user
            //         $gradeParams = [
            //             'wstoken' => $this->token,
            //             'wsfunction' => 'gradereport_overview_get_course_grades',
            //             'moodlewsrestformat' => 'json',
            //             'userid' => $userId // Only user ID is required here
            //         ];

            //         // cURL configuration for fetching grades
            //         $ch = curl_init();
            //         curl_setopt($ch, CURLOPT_URL, $this->moodleBaseUrl);
            //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            //         curl_setopt($ch, CURLOPT_POST, true);
            //         curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($gradeParams));

            //         // Disable SSL verification temporarily
            //         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            //         // Execute the cURL request for grades
            //         $gradeResponse = curl_exec($ch);

            //         // Check for errors in grade request
            //         if (curl_errno($ch)) {
            //             return view('qbank.kybe.student_course_grades', [
            //                 'error' => 'cURL error: ' . curl_error($ch),
            //             ]);
            //         }

            //         // Close cURL for grade request
            //         curl_close($ch);

            //         // Decode the grade response
            //         $userGrades = json_decode($gradeResponse, true);

            //         // Add user grades to the array
            //         $allUserGrades[$userId] = $userGrades;
            //     }


            //     foreach ($allUserGrades as $userId => $data) {
            //         $grades = $data['grades'];

            //         // Filter grades for the given course ID
            //         $filtered = array_filter($grades, function ($grade) use ($courseId) {
            //             return $grade['courseid'] == $courseId;
            //         });

            //         // If filtered grades exist, add them to the result
            //         if (!empty($filtered)) {
            //             $filteredGrades[$userId] = [
            //                 'grades' => array_values($filtered), // Reindex the array
            //             ];
            //         }
            //     }
            //   dd($filteredGrades);

            $filteredGrades = [];

            foreach ($enrolledUsers as $user) {
                $userId = $user['id']; // Get user ID

                // Fetch grades for the current user
                $gradeParams = [
                    'wstoken' => $this->token,
                    'wsfunction' => 'gradereport_overview_get_course_grades',
                    'moodlewsrestformat' => 'json',
                    'userid' => $userId // Only user ID is required here
                ];

                // cURL configuration for fetching grades
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $this->moodleBaseUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($gradeParams));

                // Disable SSL verification temporarily
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

                // Execute the cURL request for grades
                $gradeResponse = curl_exec($ch);

                // Check for errors in grade request
                if (curl_errno($ch)) {
                    return view('qbank.kybe.student_course_grades', [
                        'error' => 'cURL error: ' . curl_error($ch),
                    ]);
                }

                // Close cURL for grade request
                curl_close($ch);

                // Decode the grade response
                $userGrades = json_decode($gradeResponse, true);

                // Filter grades for the given course ID
                $grades = $userGrades['grades'] ?? [];
                $filtered = array_filter($grades, function ($grade) use ($courseId) {
                    return $grade['courseid'] == $courseId;
                });

                // If filtered grades exist, add them along with user information to the result
                if (!empty($filtered)) {
                    $filteredGrades[$userId] = [
                        'user_info' => [
                            'id' => $user['id'],
                            'username' => $user['username'],
                            'firstname' => $user['firstname'],
                            'lastname' => $user['lastname'],
                            'fullname' => $user['fullname'],
                            'enrolledcourses' => $user['enrolledcourses'],
                        ],
                        'grades' => array_values($filtered), // Reindex the array
                    ];
                }
            }

            // Dump the filtered grades
            // dd($filteredGrades);
            // Return the grades associated with each user in the course
            return view('qbank.kybe.student_course_grades', compact('filteredGrades','offer_no'));
        } else {
            return view('qbank.kybe.student_course_grades', [
                'error' => 'Unable to fetch data or no enrolled users found.',
                'details' => $response,
            ]);
        }
    }


//     public function createMoodleUser(Request $request)
//     {


       
//         // API function name
//         $functionName = 'core_user_create_users';

//         $user = [
//             'username' => strval($id),
//             'password' => $request->password, 
//             'firstname' => strval($id),
//             'lastname' => $request->emp_name,
//             'email' => $id . '@hamdard.edu.pk', 
//             'auth' => 'manual', 
//             'idnumber' => strval($id),
//             'lang' => 'en',
//             'timezone' => 'Asia/Karachi',
//             'city' => 'Karachi',
//             'country' => 'PK',
//             'mailformat' => 1,
//         ];
        
// // dd($user);

//         $params = [
//             'wstoken' => $this->token,
//             'wsfunction' => $functionName,
//             'moodlewsrestformat' => 'json',
//             'users' => [$user], // Add the user array inside another array
//         ];

//         // Configure cURL for API request
//         $ch = curl_init();
//         curl_setopt($ch, CURLOPT_URL, $this->moodleBaseUrl);
//         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//         curl_setopt($ch, CURLOPT_POST, true);
//         curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
//         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
//         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

//         // Execute the API call
//         $response = curl_exec($ch);

//         if (curl_errno($ch)) {
//             // Handle cURL errors
//             return response()->json([
//                 'error' => 'cURL error: ' . curl_error($ch),
//             ], 500);
//         }

//         // Close the cURL session
//         curl_close($ch);

//         // Decode the API response
//         $result = json_decode($response, true);

//         // Handle API response
//         if (isset($result['exception'])) {
//             return response()->json([
//                 'error' => $result['exception'],
//                 'message' => $result['message'],
//             ], 500);
//         }

//         if (isset($result[0]['id'])) {
//             return response()->json([
//                 'success' => true,
//                 'message' => 'User created successfully in Moodle.',
//                 'moodle_user_id' => $result[0]['id'],
//             ]);
//         }

//         return response()->json([
//             'error' => 'Unexpected error occurred.',
//             'details' => $result,
//         ], 500);
//     }
}
