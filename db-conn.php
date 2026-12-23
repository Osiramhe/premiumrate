<?php
    // Set DB_HOST, DB_USER, DB_PASSWORD, DB_NAME (and DB_PORT if needed) as environment variables on the server.
    // The defaults are for local development only. Never put real credentials in this file.
    $env = function ($key, $default) {
        $value = getenv($key);
        return $value === false ? $default : $value;
    };
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @mysqli_connect($env("DB_HOST", "localhost"), $env("DB_USER", "root"), $env("DB_PASSWORD", ""), $env("DB_NAME", "premiumrate"), (int) $env("DB_PORT", "3306"));
    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        http_response_code(503);
        die("Service temporarily unavailable. Please try again later.");
    }

?>
