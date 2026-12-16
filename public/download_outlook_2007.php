<?php
// Set timezone to UTC
date_default_timezone_set('UTC');

$eventStart = $request->input('eventStart', gmdate('Y-m-d\TH:i:s\Z'));
$eventEnd = $request->input('eventEnd', gmdate('Y-m-d\TH:i:s\Z', strtotime('+1 hour')));
$service_name = $request->input('eventDescription', 'Discussion about project progress');
$company_name = $request->input('eventCompanyname', 'ABCD');
$filename = $request->input('eventFilename', 'WY-991');
$work_type = $request->input('eventSummary', 'Meeting with Client');

// Create ICS file content
$icsContent = "BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//YourCompany//NONSGML v1.0//EN
BEGIN:VEVENT
UID:" . uniqid() . "
DTSTAMP:" . gmdate('Ymd\THis\Z') . "
DTSTART:$eventStart
DTEND:$eventEnd
SUMMARY:" . addslashes("Appointment: $service_name || $company_name ($filename)") . "
DESCRIPTION:" . addslashes($work_type) . "
LOCATION:
END:VEVENT
END:VCALENDAR";

// Set headers for ICS file download
header("Content-Type: text/calendar; charset=utf-8");
header("Content-Disposition: attachment; filename=appointment.ics");
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");

echo $icsContent;
exit;
?>
