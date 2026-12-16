<!DOCTYPE html>
<html>
<head>
  <title>HTML Table Generator</title> 
  <style>
    .demTable {
      border:1px solid #b3adad;
      border-collapse:collapse;
      padding:5px;
    }
    .demTable th {
      border:1px solid #b3adad;
      padding:5px;
      background: #f3f2d8;
      color: #313030;
    }
    .demTable td {
      border:1px solid #b3adad;
      text-align:center;
      padding:5px;
      background: #ffffff;
      color: #313030;
     
    }
  </style>
</head>
<body>
  <div class="row">
    <div class="col-md-12">
      <center><img src="https://financialservicecenter.net/public/images/fsc_logo.png" alt="logo Finance Business" height="80"></center>
    </div>
    <div class="col-md-12">
      <center><h3>County -- <b>{{$county->county}}</b> state -- <b>({{$county->state}})</b> Sales and Use Tax Rate History</h3></center>
    </div>
  </div>
  <table class="demTable">
    <thead>
      <tr>
         <th>Effective Date</th>
        <th>Code</th>
        <th>Jurisdiction </th>
        <th>State Sales Tax Rate </th>
        <th>County Sales Tax Rate </th>
        <th>Total Rate </th>
       
      </tr>
    </thead>
    <tbody>
      <?php foreach($countyrecord as $row){?>
      <tr>
        <td style="width: 25% ;text-align: left"><?php  echo date('F', mktime(0, 0, 0, $row->county_tax_month, 10))?> 01, <?php echo date('Y', strtotime($row->county_tax_year));?></td>  
        <td> {{$county->countycode}}</td>
        <td style="width: 30%">{{$county->county}}</td>
        <td>{{$row->county_tax_personal_rate}}</td>
        <td>{{$row->county_salce_tax_rate}}</td>
        <td> <?php
       $prrate= str_replace("%","",$row->county_tax_personal_rate);
         $taxrate= str_replace("%","",$row->county_salce_tax_rate);
         $total_rate = $prrate + $taxrate;
         ?>
           <?= number_format($total_rate,2)  .' %'?>
         </td>
       
        
      </tr>
      <?}?>
  
    </tbody>
  </table>
</body>
</html>