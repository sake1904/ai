<?php

return [
    'base_url' => env('FACE_BASE_URL', 'http://127.0.0.1:5000'),
    'recognize_path' => env('FACE_RECOGNIZE_PATH', '/recognize'),
    'start_path' => env('FACE_START_PATH', '/start'),
    'attendance_path' => env('FACE_ATTENDANCE_PATH', '/attendance'),
    'timeout' => (int) env('FACE_TIMEOUT', 10),
    'token' => env('FACE_TOKEN'),
    'attendance_dir' => env('FACE_ATTENDANCE_DIR', storage_path('app/face-attendance')),
    'attendance_date_format' => env('FACE_ATTENDANCE_DATE_FORMAT', 'm_d_y'),
    'auto_create_student' => env('FACE_AUTO_CREATE_STUDENT', true),
];
