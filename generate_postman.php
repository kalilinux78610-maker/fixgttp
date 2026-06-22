<?php

$baseUrl = "https://gttp.efsouls.com";
$jwtToken = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL2d0dHAuZWZzb3Vscy5jb20vYXBpL2F1dGgvdmVyaWZ5LW90cCIsImlhdCI6MTc3NjQzMDg5MywiZXhwIjoxNzc2NDM0NDkzLCJuYmYiOjE3NzY0MzA4OTMsImp0aSI6IkZTODhZb1M5cWZiN2JEbEciLCJzdWIiOiIyIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.s2Yzj_Pjnd_KxvjnyRivadld_2hAbFwuE9t2o638fOY";

$routes = [
    ["name" => "admin pending submissions", "method" => "GET", "url" => "/api/admin/submissions/pending?courseId=1", "auth" => true],
    ["name" => "forgot password", "method" => "POST", "url" => "/api/auth/forgot-password", "body" => ["email" => "test@example.com"], "auth" => false],
    ["name" => "login", "method" => "POST", "url" => "/api/auth/login", "body" => ["email" => "test@example.com", "password" => "password"], "auth" => false],
    ["name" => "logout", "method" => "POST", "url" => "/api/auth/logout", "auth" => true],
    ["name" => "auth me", "method" => "GET", "url" => "/api/auth/me", "auth" => true],
    ["name" => "resend otp", "method" => "POST", "url" => "/api/auth/resend-otp", "body" => ["user_id" => "1"], "auth" => false],
    ["name" => "reset password", "method" => "POST", "url" => "/api/auth/reset-password", "body" => ["email" => "test@example.com", "otp" => "123456", "password" => "newpass", "password_confirmation" => "newpass"], "auth" => false],
    ["name" => "verify otp", "method" => "POST", "url" => "/api/auth/verify-otp", "body" => ["user_id" => 1, "otp" => "123456"], "auth" => false],
    ["name" => "classes", "method" => "GET", "url" => "/api/classes", "auth" => true],
    ["name" => "courses index", "method" => "GET", "url" => "/api/courses", "auth" => true],
    ["name" => "courses show", "method" => "GET", "url" => "/api/courses/1", "auth" => true],
    ["name" => "courses enroll", "method" => "POST", "url" => "/api/courses/1/enroll", "auth" => true],
    ["name" => "dashboard", "method" => "GET", "url" => "/api/dashboard", "auth" => true],
    ["name" => "events index", "method" => "GET", "url" => "/api/events", "auth" => true],
    ["name" => "events show", "method" => "GET", "url" => "/api/events/1", "auth" => true],
    ["name" => "faculties index", "method" => "GET", "url" => "/api/faculties", "auth" => true],
    ["name" => "faculties show", "method" => "GET", "url" => "/api/faculties/1", "auth" => true],
    ["name" => "national coordinator dashboard", "method" => "GET", "url" => "/api/national-coordinator/dashboard", "auth" => true],
    ["name" => "notices", "method" => "GET", "url" => "/api/notices", "auth" => true],
    ["name" => "principal dashboard", "method" => "GET", "url" => "/api/principal/dashboard", "auth" => true],
    ["name" => "report approve", "method" => "POST", "url" => "/api/reports/approve/1", "auth" => true],
    ["name" => "report progress index", "method" => "GET", "url" => "/api/reports/progress", "auth" => true],
    ["name" => "report progress show", "method" => "GET", "url" => "/api/reports/progress/1", "auth" => true],
    ["name" => "report reject", "method" => "POST", "url" => "/api/reports/reject/1", "body" => ["feedback" => "Needs revision"], "auth" => true],
    ["name" => "report submit", "method" => "POST", "url" => "/api/reports/submit", "formdata" => [["key" => "course_id", "value" => "1", "type" => "text"], ["key" => "module_id", "value" => "1", "type" => "text"], ["key" => "submodule_id", "value" => "", "type" => "text"], ["key" => "criteria_id", "value" => "1", "type" => "text"], ["key" => "notes", "value" => "My submission", "type" => "text"], ["key" => "file", "type" => "file", "src" => ""]], "auth" => true],
    ["name" => "schedules", "method" => "GET", "url" => "/api/schedules", "auth" => true],
    ["name" => "schools", "method" => "GET", "url" => "/api/schools", "auth" => true],
    ["name" => "student dashboard", "method" => "GET", "url" => "/api/student/dashboard", "auth" => true],
    ["name" => "students index", "method" => "GET", "url" => "/api/students", "auth" => true],
    ["name" => "subjects", "method" => "GET", "url" => "/api/subjects", "auth" => true],
    ["name" => "syllabus", "method" => "GET", "url" => "/api/syllabus", "auth" => true],
    ["name" => "timetable", "method" => "GET", "url" => "/api/timetable", "auth" => true],
    ["name" => "certificatebuilder", "method" => "GET", "url" => "/api/v1/certificatebuilder", "auth" => true],
];

$items = [];
foreach ($routes as $route) {
    $item = [
        "name" => $route['name'],
        "request" => [
            "method" => $route['method'],
            "header" => [],
            "url" => [
                "raw" => $baseUrl . $route['url'],
                "protocol" => "https",
                "host" => ["gttp", "efsouls", "com"],
                "path" => array_values(array_filter(explode('/', parse_url($route['url'], PHP_URL_PATH))))
            ]
        ],
        "response" => []
    ];
    
    if (isset($route['auth']) && $route['auth']) {
        $item['request']['auth'] = [
            "type" => "jwt",
            "jwt" => [
                ["key" => "algorithm", "value" => "HS256", "type" => "string"],
                ["key" => "isSecretBase64Encoded", "value" => false, "type" => "boolean"],
                ["key" => "payload", "value" => "{}", "type" => "string"],
                ["key" => "addTokenTo", "value" => "header", "type" => "string"],
                ["key" => "headerPrefix", "value" => "Bearer", "type" => "string"],
                ["key" => "queryParamKey", "value" => "token", "type" => "string"],
                ["key" => "header", "value" => "{}", "type" => "string"]
            ]
        ];
        $item['request']['header'][] = [
            "key" => "Authorization",
            "value" => "Bearer " . $jwtToken,
            "type" => "text"
        ];
    } else {
        $item['request']['auth'] = ["type" => "noauth"];
    }
    
    if (isset($route['body'])) {
        $item['request']['body'] = [
            "mode" => "raw",
            "raw" => json_encode($route['body'], JSON_PRETTY_PRINT),
            "options" => ["raw" => ["language" => "json"]]
        ];
    } elseif (isset($route['formdata'])) {
        $item['request']['body'] = [
            "mode" => "formdata",
            "formdata" => $route['formdata']
        ];
    }

    if (parse_url($route['url'], PHP_URL_QUERY)) {
        parse_str(parse_url($route['url'], PHP_URL_QUERY), $queries);
        $item['request']['url']['query'] = [];
        foreach ($queries as $k => $v) {
            $item['request']['url']['query'][] = ["key" => $k, "value" => (string)$v];
        }
    }
    
    $items[] = $item;
}

$collection = [
    "info" => [
        "_postman_id" => "a4d3e69e-a5c0-448c-b2c6-7fb25d07744a",
        "name" => "GTTP Complete Project API",
        "schema" => "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
    ],
    "item" => $items
];

file_put_contents("gttp_complete.postman_collection.json", json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "Done!\n";
