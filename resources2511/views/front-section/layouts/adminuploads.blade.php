<?php 
 foreach($adminupload as $upload)
        {
        $date=$upload->expired_date;
        $reminder=$upload->reminder;
        $from = date('Y-m-d', strtotime("-$reminder day", strtotime($date)));
        $to = date($date);
        //$adminupload = Adminupload::whereBetween('expired_date',[$from, $to])->get();
        }
?>